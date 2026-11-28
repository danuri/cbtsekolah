<?php

namespace App\Services;

use App\Models\ExamScheduleModel;
use App\Models\ExamSessionModel;
use App\Models\QuestionBankModel;
use App\Models\QuestionModel;

class GradingService
{
    /**
     * Grade an exam session automatically for all objective types and combine with any manual essay scores.
     */
    public static function gradeSession(int $sessionId, ?array $customEssayScores = null): array
    {
        $sessionModel  = new ExamSessionModel();
        $scheduleModel = new ExamScheduleModel();
        $bankModel     = new QuestionBankModel();
        $questionModel = new QuestionModel();

        $session = $sessionModel->find($sessionId);
        if (! $session) {
            return ['status' => false, 'message' => 'Sesi ujian tidak ditemukan.'];
        }

        $schedule = $scheduleModel->find($session['schedule_id']);
        $bank     = $schedule ? $bankModel->find($schedule['bank_id']) : null;
        if (! $bank) {
            return ['status' => false, 'message' => 'Bank soal tidak ditemukan.'];
        }

        $questions   = $questionModel->where('bank_id', $bank['id'])->findAll();
        $answers     = ! empty($session['answers_json']) ? json_decode($session['answers_json'], true) : [];
        $essayScores = $customEssayScores ?? (! empty($session['essay_scores_json']) ? json_decode($session['essay_scores_json'], true) : []);

        if (! is_array($answers)) {
            $answers = [];
        }
        if (! is_array($essayScores)) {
            $essayScores = [];
        }

        $objectivePoints = 0.0;
        $essayPoints     = 0.0;
        $totalWeight     = 0.0;
        $hasEssay        = false;
        $allEssaysGraded = true;

        foreach ($questions as $q) {
            $qId          = (string) $q['id'];
            $weight       = (float) $q['weight'];
            $totalWeight += $weight;
            $type         = $q['question_type'];
            $key          = ! empty($q['answer_key_json']) ? json_decode($q['answer_key_json'], true) : null;

            $studentEntry = $answers[$qId] ?? null;
            $val          = is_array($studentEntry) && array_key_exists('val', $studentEntry) ? $studentEntry['val'] : $studentEntry;

            if ($type === 'essay') {
                $hasEssay = true;
                if (isset($essayScores[$qId]) && $essayScores[$qId] !== '' && $essayScores[$qId] !== null) {
                    $pts          = max(0.0, min($weight, (float) $essayScores[$qId]));
                    $essayPoints += $pts;
                } else {
                    $allEssaysGraded = false;
                }
                continue;
            }

            $objectivePoints += self::scoreObjectiveQuestion($type, $key, $val, $weight);
        }

        $finalScore = $totalWeight > 0
            ? round((($objectivePoints + $essayPoints) / $totalWeight) * 100, 2)
            : 0.0;

        $gradingStatus = ($hasEssay && ! $allEssaysGraded) ? 'pending_essay' : 'final';

        $updateData = [
            'essay_scores_json' => json_encode($essayScores, JSON_UNESCAPED_UNICODE),
            'objective_score'   => round($objectivePoints, 2),
            'essay_score'       => round($essayPoints, 2),
            'final_score'       => $finalScore,
            'grading_status'    => $gradingStatus,
        ];

        $sessionModel->update($sessionId, $updateData);

        return array_merge(['status' => true], $updateData);
    }

    /**
     * Compute proportional or exact points for all 5 objective question types.
     */
    public static function scoreObjectiveQuestion(string $type, $key, $val, float $weight): float
    {
        if ($val === null || $val === '' || $val === [] || $key === null) {
            return 0.0;
        }

        switch ($type) {
            case 'single_choice':
                return ((string) $val === (string) $key) ? $weight : 0.0;

            case 'multiple_choice':
                if (! is_array($key) || ! is_array($val) || empty($key)) {
                    return 0.0;
                }
                $keySet       = array_map('strval', $key);
                $valSet       = array_unique(array_map('strval', $val));
                $totalCorrect = count($keySet);
                $hits         = 0;
                $wrong        = 0;
                foreach ($valSet as $choice) {
                    if (in_array($choice, $keySet, true)) {
                        $hits++;
                    } else {
                        $wrong++;
                    }
                }
                $netRatio = max(0.0, ($hits - $wrong) / $totalCorrect);
                return round($netRatio * $weight, 4);

            case 'true_false':
            case 'matching':
                if (! is_array($key) || ! is_array($val) || empty($key)) {
                    return 0.0;
                }
                $totalItems = count($key);
                $correctCnt = 0;
                foreach ($key as $itemId => $expectedVal) {
                    if (isset($val[$itemId]) && (string) $val[$itemId] === (string) $expectedVal) {
                        $correctCnt++;
                    }
                }
                return round(($correctCnt / $totalItems) * $weight, 4);

            case 'short_answer':
                $studentText = mb_strtolower(trim((string) $val), 'UTF-8');
                if ($studentText === '') {
                    return 0.0;
                }
                $acceptedList = is_array($key) ? $key : [$key];
                foreach ($acceptedList as $accepted) {
                    if ($studentText === mb_strtolower(trim((string) $accepted), 'UTF-8')) {
                        return $weight;
                    }
                }
                return 0.0;

            default:
                return 0.0;
        }
    }
}
