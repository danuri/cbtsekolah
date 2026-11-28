<?php

namespace App\Controllers\Teacher;

use App\Controllers\BaseController;
use App\Models\ExamScheduleModel;
use App\Models\ExamSessionModel;
use App\Models\QuestionBankModel;
use App\Models\QuestionModel;
use App\Services\GradingService;

class GradingController extends BaseController
{
    public function index()
    {
        $teacherId     = (int) session()->get('user_id');
        $scheduleModel = new ExamScheduleModel();

        $schedules = $scheduleModel
            ->select('exam_schedules.*, question_banks.title as bank_title, question_banks.has_essay, subjects.name as subject_name')
            ->join('question_banks', 'question_banks.id = exam_schedules.bank_id')
            ->join('subjects', 'subjects.id = question_banks.subject_id', 'left')
            ->where('question_banks.teacher_id', $teacherId)
            ->orderBy('exam_schedules.start_time', 'DESC')
            ->findAll();

        $sessionModel = new ExamSessionModel();
        foreach ($schedules as &$sch) {
            $sch['total_participants'] = $sessionModel->where('schedule_id', $sch['id'])->countAllResults();
            $sch['pending_essays']     = $sessionModel->where('schedule_id', $sch['id'])
                ->where('status', 'completed')
                ->where('grading_status', 'pending_essay')
                ->countAllResults();
        }

        return view('teacher/grading', [
            'title'     => 'Koreksi Esai & Rekap Nilai',
            'schedules' => $schedules,
        ]);
    }

    public function scheduleDetail(int $scheduleId)
    {
        $teacherId     = (int) session()->get('user_id');
        $scheduleModel = new ExamScheduleModel();
        $bankModel     = new QuestionBankModel();
        $questionModel = new QuestionModel();
        $sessionModel  = new ExamSessionModel();

        $schedule = $scheduleModel
            ->select('exam_schedules.*, question_banks.title as bank_title, question_banks.teacher_id, question_banks.total_weight, subjects.name as subject_name')
            ->join('question_banks', 'question_banks.id = exam_schedules.bank_id')
            ->join('subjects', 'subjects.id = question_banks.subject_id', 'left')
            ->where('exam_schedules.id', $scheduleId)
            ->where('question_banks.teacher_id', $teacherId)
            ->first();

        if (! $schedule) {
            return redirect()->to('/teacher/grading')->with('error', 'Jadwal ujian tidak ditemukan.');
        }

        $essayQuestions = $questionModel
            ->where('bank_id', $schedule['bank_id'])
            ->where('question_type', 'essay')
            ->orderBy('order_no', 'ASC')
            ->findAll();

        $sessions = $sessionModel
            ->select('exam_sessions.*, users.username, users.full_name, classes.name as class_name, exam_rooms.name as room_name')
            ->join('users', 'users.id = exam_sessions.student_id')
            ->join('classes', 'classes.id = users.class_id', 'left')
            ->join('exam_rooms', 'exam_rooms.id = exam_sessions.room_id', 'left')
            ->where('exam_sessions.schedule_id', $scheduleId)
            ->orderBy('classes.name', 'ASC')
            ->orderBy('users.full_name', 'ASC')
            ->findAll();

        return view('teacher/grading_detail', [
            'title'           => 'Rekap & Koreksi: ' . $schedule['exam_name'],
            'schedule'        => $schedule,
            'essay_questions' => $essayQuestions,
            'sessions'        => $sessions,
        ]);
    }

    public function saveEssayGrade(int $sessionId)
    {
        $scoresInput = (array) $this->request->getPost('essay_scores');
        $cleanScores = [];
        foreach ($scoresInput as $qId => $score) {
            $cleanScores[(string) $qId] = (float) $score;
        }

        GradingService::gradeSession($sessionId, $cleanScores);
        return redirect()->back()->with('success', 'Nilai esai berhasil disimpan dan Nilai Akhir siswa telah diperbarui menjadi FINAL.');
    }

    public function exportCsv(int $scheduleId)
    {
        $sessionModel = new ExamSessionModel();
        $sessions     = $sessionModel
            ->select('exam_sessions.*, users.username, users.full_name, classes.name as class_name, exam_rooms.name as room_name')
            ->join('users', 'users.id = exam_sessions.student_id')
            ->join('classes', 'classes.id = users.class_id', 'left')
            ->join('exam_rooms', 'exam_rooms.id = exam_sessions.room_id', 'left')
            ->where('exam_sessions.schedule_id', $scheduleId)
            ->orderBy('classes.name', 'ASC')
            ->orderBy('users.full_name', 'ASC')
            ->findAll();

        $lines   = [];
        $lines[] = 'No,Username/NISN,Nama Siswa,Kelas,Lokasi Ruang,Status Ujian,Poin Objektif,Poin Esai,Nilai Akhir (0-100),Status Penilaian';

        foreach ($sessions as $idx => $s) {
            $lines[] = implode(',', [
                $idx + 1,
                '"' . str_replace('"', '""', $s['username']) . '"',
                '"' . str_replace('"', '""', $s['full_name']) . '"',
                '"' . str_replace('"', '""', $s['class_name'] ?? '-') . '"',
                '"' . str_replace('"', '""', $s['room_name'] ?? '-') . '"',
                $s['status'],
                $s['objective_score'],
                $s['essay_score'],
                $s['final_score'],
                $s['grading_status'],
            ]);
        }

        $csvContent = implode("\r\n", $lines);
        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="Rekap_Nilai_Jadwal_' . $scheduleId . '.csv"')
            ->setBody($csvContent);
    }
}
