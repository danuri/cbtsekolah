<?php

namespace App\Controllers\Teacher;

use App\Controllers\BaseController;
use App\Models\ExamScheduleModel;
use App\Models\ExamSessionModel;
use App\Models\QuestionBankModel;
use App\Models\QuestionModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $teacherId     = (int) session()->get('user_id');
        $bankModel     = new QuestionBankModel();
        $questionModel = new QuestionModel();
        $scheduleModel = new ExamScheduleModel();
        $sessionModel  = new ExamSessionModel();

        $banks = $bankModel
            ->select('question_banks.*, subjects.name as subject_name, subjects.code as subject_code')
            ->join('subjects', 'subjects.id = question_banks.subject_id', 'left')
            ->where('question_banks.teacher_id', $teacherId)
            ->orderBy('question_banks.updated_at', 'DESC')
            ->findAll();

        $bankIds         = array_column($banks, 'id');
        $totalQuestions  = ! empty($bankIds) ? $questionModel->whereIn('bank_id', $bankIds)->countAllResults() : 0;
        $pendingEssays   = 0;

        if (! empty($bankIds)) {
            $schedules   = $scheduleModel->whereIn('bank_id', $bankIds)->findAll();
            $scheduleIds = array_column($schedules, 'id');
            if (! empty($scheduleIds)) {
                $pendingEssays = $sessionModel
                    ->whereIn('schedule_id', $scheduleIds)
                    ->where('status', 'completed')
                    ->where('grading_status', 'pending_essay')
                    ->countAllResults();
            }
        }

        return view('teacher/dashboard', [
            'title'           => 'Beranda Guru',
            'banks'           => $banks,
            'total_banks'     => count($banks),
            'total_questions' => $totalQuestions,
            'pending_essays'  => $pendingEssays,
        ]);
    }
}
