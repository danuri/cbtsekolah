<?php

namespace App\Services;

use App\Models\QuestionBankModel;
use App\Models\QuestionModel;
use App\Models\StimulusModel;

class ExamCacheService
{
    /**
     * Recalculate bank totals and compile a static JSON file for high-concurrency student exams.
     * Answer keys are strictly stripped from the student cache file.
     */
    public static function syncAndBuildCache(int $bankId, ?string $forceStatus = null): array
    {
        $bankModel     = new QuestionBankModel();
        $questionModel = new QuestionModel();
        $stimulusModel = new StimulusModel();

        $bank = $bankModel->find($bankId);
        if (! $bank) {
            return ['status' => false, 'message' => 'Bank soal tidak ditemukan.'];
        }

        $questions = $questionModel->where('bank_id', $bankId)->orderBy('order_no', 'ASC')->orderBy('id', 'ASC')->findAll();
        $stimuli   = $stimulusModel->where('bank_id', $bankId)->findAll();

        $stimuliMap = [];
        foreach ($stimuli as $st) {
            $stimuliMap[(int) $st['id']] = [
                'id'           => (int) $st['id'],
                'title'        => $st['title'],
                'content_html' => $st['content_html'],
                'media_path'   => $st['media_path'],
            ];
        }

        $totalWeight    = 0.0;
        $hasEssay       = 0;
        $cachedItems    = [];

        foreach ($questions as $idx => $q) {
            $weight       = (float) $q['weight'];
            $totalWeight += $weight;
            if ($q['question_type'] === 'essay') {
                $hasEssay = 1;
            }

            $stimulusId = ! empty($q['stimulus_id']) ? (int) $q['stimulus_id'] : null;
            $options    = ! empty($q['options_json']) ? json_decode($q['options_json'], true) : null;

            $cachedItems[] = [
                'id'            => (int) $q['id'],
                'order_no'      => $idx + 1,
                'question_type' => $q['question_type'],
                'question_text' => $q['question_text'],
                'media_path'    => $q['media_path'],
                'options'       => $options,
                'weight'        => $weight,
                'stimulus'      => ($stimulusId && isset($stimuliMap[$stimulusId])) ? $stimuliMap[$stimulusId] : null,
            ];
        }

        $cacheVersion = (string) time();
        $updateData   = [
            'total_questions' => count($questions),
            'total_weight'    => $totalWeight,
            'has_essay'       => $hasEssay,
            'cache_version'   => $cacheVersion,
        ];
        if ($forceStatus !== null) {
            $updateData['status'] = $forceStatus;
        }

        $bankModel->update($bankId, $updateData);

        $cacheDir = WRITEPATH . 'cache' . DIRECTORY_SEPARATOR . 'exams';
        if (! is_dir($cacheDir)) {
            mkdir($cacheDir, 0775, true);
        }

        $payload = [
            'bank_id'         => $bankId,
            'title'           => $bank['title'],
            'cache_version'   => $cacheVersion,
            'total_questions' => count($cachedItems),
            'questions'       => $cachedItems,
        ];

        $filePath = $cacheDir . DIRECTORY_SEPARATOR . 'bank_' . $bankId . '.json';
        file_put_contents($filePath, json_encode($payload, JSON_UNESCAPED_UNICODE));

        return [
            'status'          => true,
            'total_questions' => count($cachedItems),
            'total_weight'    => $totalWeight,
            'file_path'       => $filePath,
        ];
    }

    /**
     * Load static JSON payload directly from disk without hitting the questions table.
     */
    public static function getCachedBankPayload(int $bankId): array
    {
        $filePath = WRITEPATH . 'cache' . DIRECTORY_SEPARATOR . 'exams' . DIRECTORY_SEPARATOR . 'bank_' . $bankId . '.json';
        if (! is_file($filePath)) {
            self::syncAndBuildCache($bankId);
        }
        if (is_file($filePath)) {
            $data = json_decode((string) file_get_contents($filePath), true);
            if (is_array($data)) {
                return $data;
            }
        }
        return ['bank_id' => $bankId, 'questions' => []];
    }
}
