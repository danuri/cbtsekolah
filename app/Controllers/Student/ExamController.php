<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\ExamScheduleModel;
use App\Models\ExamSessionModel;
use App\Models\UserModel;
use App\Services\ExamCacheService;
use App\Services\GradingService;

class ExamController extends BaseController
{
    public function startExam()
    {
        $studentId  = (int) session()->get('user_id');
        $scheduleId = (int) $this->request->getPost('schedule_id');
        $inputToken = strtoupper(trim((string) $this->request->getPost('token')));

        $scheduleModel = new ExamScheduleModel();
        $sessionModel  = new ExamSessionModel();
        $userModel     = new UserModel();

        $schedule = $scheduleModel->find($scheduleId);
        if (! $schedule || ! $schedule['is_active']) {
            return redirect()->to('/student/dashboard')->with('error', 'Jadwal ujian tidak ditemukan atau tidak aktif.');
        }

        $now = time();
        if ($now < strtotime($schedule['start_time']) || $now > strtotime($schedule['end_time'])) {
            return redirect()->to('/student/dashboard')->with('error', 'Waktu ujian belum dimulai atau sudah berakhir.');
        }

        $student       = $userModel->find($studentId);
        $targetClasses = json_decode($schedule['target_classes_json'] ?? '[]', true) ?: [];
        $targetRooms   = json_decode($schedule['target_rooms_json'] ?? '[]', true) ?: [];

        if (! empty($targetClasses) && ! in_array((int) $student['class_id'], $targetClasses, true)) {
            return redirect()->to('/student/dashboard')->with('error', 'Kelas Anda tidak terdaftar pada jadwal ujian ini.');
        }
        if (! empty($targetRooms) && ! in_array((int) $student['room_id'], $targetRooms, true)) {
            return redirect()->to('/student/dashboard')->with('error', 'Lokasi ruang ujian Anda tidak sesuai dengan jadwal ini.');
        }

        if (strtoupper($schedule['token']) !== $inputToken) {
            return redirect()->to('/student/dashboard')->with('error', 'Token ujian tidak sesuai! Silakan tanyakan Token yang benar kepada Pengawas Ruangan.');
        }

        $existing = $sessionModel->where('schedule_id', $scheduleId)->where('student_id', $studentId)->first();
        if ($existing) {
            if ($existing['status'] === 'completed') {
                return redirect()->to('/student/exam/result/' . $existing['id']);
            }
            if ($existing['status'] === 'locked') {
                return redirect()->to('/student/dashboard')->with('error', 'Ujian Anda terkunci karena pelanggaran keluar tab/fullscreen. Hubungi Pengawas Ruangan untuk membuka kunci.');
            }
            return redirect()->to('/student/exam/play/' . $existing['id']);
        }

        // Load static JSON cache once to generate deterministic or randomized question order for this student
        $payload     = ExamCacheService::getCachedBankPayload((int) $schedule['bank_id']);
        $questionIds = array_column($payload['questions'] ?? [], 'id');
        if (! empty($schedule['randomize_questions'])) {
            shuffle($questionIds);
        }

        $sessionId = (int) $sessionModel->insert([
            'schedule_id'         => $scheduleId,
            'student_id'          => $studentId,
            'room_id'             => $student['room_id'],
            'started_at'          => date('Y-m-d H:i:s'),
            'last_sync_at'        => date('Y-m-d H:i:s'),
            'status'              => 'ongoing',
            'violation_count'     => 0,
            'question_order_json' => json_encode($questionIds),
            'answers_json'        => json_encode(new \stdClass()),
        ], true);

        return redirect()->to('/student/exam/play/' . $sessionId);
    }

    public function play(int $sessionId)
    {
        $studentId     = (int) session()->get('user_id');
        $sessionModel  = new ExamSessionModel();
        $scheduleModel = new ExamScheduleModel();

        $session = $sessionModel->where('id', $sessionId)->where('student_id', $studentId)->first();
        if (! $session) {
            return redirect()->to('/student/dashboard')->with('error', 'Sesi ujian tidak ditemukan.');
        }

        if ($session['status'] === 'completed') {
            return redirect()->to('/student/exam/result/' . $sessionId);
        }
        if ($session['status'] === 'locked') {
            return redirect()->to('/student/dashboard')->with('error', 'Ujian Anda terkunci karena melampaui batas pindah tab/keluar layar penuh. Mintalah Pengawas Ruangan membuka kunci.');
        }

        $schedule = $scheduleModel
            ->select('exam_schedules.*, question_banks.title as bank_title, subjects.name as subject_name')
            ->join('question_banks', 'question_banks.id = exam_schedules.bank_id')
            ->join('subjects', 'subjects.id = question_banks.subject_id', 'left')
            ->find($session['schedule_id']);

        $startedTs       = strtotime($session['started_at']);
        $durationSeconds = ((int) $schedule['duration_minutes']) * 60;
        $scheduleEndTs   = strtotime($schedule['end_time']);
        $deadlineTs      = min($startedTs + $durationSeconds, $scheduleEndTs);
        $remainingSec    = max(0, $deadlineTs - time());

        if ($remainingSec <= 0) {
            $sessionModel->update($sessionId, [
                'status'      => 'completed',
                'finished_at' => date('Y-m-d H:i:s'),
            ]);
            GradingService::gradeSession($sessionId);
            return redirect()->to('/student/exam/result/' . $sessionId)->with('success', 'Waktu ujian telah habis dan jawaban Anda otomatis diselesaikan.');
        }

        return view('student/exam_player', [
            'title'         => $schedule['exam_name'],
            'session'       => $session,
            'schedule'      => $schedule,
            'remaining_sec' => $remainingSec,
        ]);
    }

    /**
     * Ultra-fast static JSON question delivery endpoint (Zero database query on questions table).
     */
    public function getCachedQuestions(int $sessionId)
    {
        $studentId     = (int) session()->get('user_id');
        $sessionModel  = new ExamSessionModel();
        $scheduleModel = new ExamScheduleModel();

        $session = $sessionModel->select('id, schedule_id, student_id, status, question_order_json, answers_json, violation_count')
            ->where('id', $sessionId)
            ->where('student_id', $studentId)
            ->first();

        if (! $session || $session['status'] !== 'ongoing') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Sesi ujian tidak aktif.']);
        }

        $schedule = $scheduleModel->select('id, bank_id, randomize_options, max_violations')->find($session['schedule_id']);
        $payload  = ExamCacheService::getCachedBankPayload((int) $schedule['bank_id']);

        $qMap = [];
        foreach (($payload['questions'] ?? []) as $q) {
            $qMap[(int) $q['id']] = $q;
        }

        $orderIds         = json_decode($session['question_order_json'] ?? '[]', true) ?: array_keys($qMap);
        $orderedQuestions = [];
        foreach ($orderIds as $qid) {
            if (isset($qMap[(int) $qid])) {
                $item = $qMap[(int) $qid];
                // Deterministic option shuffle per student if enabled
                if (! empty($schedule['randomize_options']) && in_array($item['question_type'], ['single_choice', 'multiple_choice'], true) && is_array($item['options'])) {
                    $opts = $item['options'];
                    mt_srand($studentId * 1000 + (int) $qid);
                    shuffle($opts);
                    mt_srand();
                    $item['options'] = $opts;
                }
                if ($item['question_type'] === 'matching' && isset($item['options']['responses']) && is_array($item['options']['responses'])) {
                    $resps = $item['options']['responses'];
                    mt_srand($studentId * 2000 + (int) $qid);
                    shuffle($resps);
                    mt_srand();
                    $item['options']['responses'] = $resps;
                }
                $orderedQuestions[] = $item;
            }
        }

        $savedAnswers = ! empty($session['answers_json']) ? json_decode($session['answers_json'], true) : new \stdClass();

        return $this->response->setJSON([
            'status'          => 'ok',
            'session_id'      => (int) $session['id'],
            'violation_count' => (int) $session['violation_count'],
            'max_violations'  => (int) $schedule['max_violations'],
            'questions'       => $orderedQuestions,
            'saved_answers'   => $savedAnswers,
        ]);
    }

    /**
     * Lightweight single-row JSON batch sync endpoint.
     */
    public function syncAnswers(int $sessionId)
    {
        $studentId    = (int) session()->get('user_id');
        $sessionModel = new ExamSessionModel();

        $session = $sessionModel->select('id, status')->where('id', $sessionId)->where('student_id', $studentId)->first();
        if (! $session || $session['status'] !== 'ongoing') {
            return $this->response->setStatusCode(409)->setJSON([
                'status'  => 'locked_or_finished',
                'message' => 'Sesi ujian sudah selesai atau terkunci.',
            ]);
        }

        $rawBody = $this->request->getJSON(true);
        $answers = $rawBody['answers'] ?? null;

        if (! is_array($answers)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Format jawaban tidak valid.']);
        }

        $sessionModel->update($sessionId, [
            'answers_json' => json_encode($answers, JSON_UNESCAPED_UNICODE),
            'last_sync_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'status'    => 'ok',
            'synced_at' => date('H:i:s'),
        ]);
    }

    /**
     * Anti-cheat tab switch / blur violation reporter.
     */
    public function reportViolation(int $sessionId)
    {
        $studentId     = (int) session()->get('user_id');
        $sessionModel  = new ExamSessionModel();
        $scheduleModel = new ExamScheduleModel();

        $session = $sessionModel->where('id', $sessionId)->where('student_id', $studentId)->first();
        if (! $session || $session['status'] !== 'ongoing') {
            return $this->response->setJSON(['status' => 'ignored']);
        }

        $schedule      = $scheduleModel->select('max_violations')->find($session['schedule_id']);
        $maxViolations = (int) ($schedule['max_violations'] ?? 3);
        $newCount      = ((int) $session['violation_count']) + 1;
        $newStatus     = ($newCount >= $maxViolations) ? 'locked' : 'ongoing';

        $sessionModel->update($sessionId, [
            'violation_count' => $newCount,
            'status'          => $newStatus,
        ]);

        return $this->response->setJSON([
            'status'          => $newStatus,
            'violation_count' => $newCount,
            'max_violations'  => $maxViolations,
        ]);
    }

    /**
     * Final exam submission and instant auto-grading.
     */
    public function submitExam(int $sessionId)
    {
        $studentId    = (int) session()->get('user_id');
        $sessionModel = new ExamSessionModel();

        $session = $sessionModel->where('id', $sessionId)->where('student_id', $studentId)->first();
        if (! $session) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error']);
        }

        $rawBody = $this->request->getJSON(true);
        $answers = $rawBody['answers'] ?? null;

        $updateData = [
            'status'       => 'completed',
            'finished_at'  => date('Y-m-d H:i:s'),
            'last_sync_at' => date('Y-m-d H:i:s'),
        ];

        if (is_array($answers)) {
            $updateData['answers_json'] = json_encode($answers, JSON_UNESCAPED_UNICODE);
        }

        $sessionModel->update($sessionId, $updateData);
        $gradeResult = GradingService::gradeSession($sessionId);

        return $this->response->setJSON([
            'status'       => 'ok',
            'redirect_url' => base_url('student/exam/result/' . $sessionId),
            'grade'        => $gradeResult,
        ]);
    }

    public function result(int $sessionId)
    {
        $studentId     = (int) session()->get('user_id');
        $sessionModel  = new ExamSessionModel();
        $scheduleModel = new ExamScheduleModel();

        $session = $sessionModel->where('id', $sessionId)->where('student_id', $studentId)->first();
        if (! $session) {
            return redirect()->to('/student/dashboard');
        }

        $schedule = $scheduleModel
            ->select('exam_schedules.*, question_banks.title as bank_title, question_banks.total_questions, subjects.name as subject_name')
            ->join('question_banks', 'question_banks.id = exam_schedules.bank_id')
            ->join('subjects', 'subjects.id = question_banks.subject_id', 'left')
            ->find($session['schedule_id']);

        return view('student/exam_result', [
            'title'    => 'Hasil Ujian',
            'session'  => $session,
            'schedule' => $schedule,
        ]);
    }
}
