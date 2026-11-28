<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ExamRoomModel;
use App\Models\ExamScheduleModel;
use App\Models\ExamSessionModel;
use App\Models\QuestionBankModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $userModel     = new UserModel();
        $roomModel     = new ExamRoomModel();
        $bankModel     = new QuestionBankModel();
        $scheduleModel = new ExamScheduleModel();
        $sessionModel  = new ExamSessionModel();

        $schedules = $scheduleModel
            ->select('exam_schedules.*, question_banks.title as bank_title, subjects.name as subject_name')
            ->join('question_banks', 'question_banks.id = exam_schedules.bank_id', 'left')
            ->join('subjects', 'subjects.id = question_banks.subject_id', 'left')
            ->orderBy('exam_schedules.start_time', 'DESC')
            ->limit(10)
            ->findAll();

        return view('admin/dashboard', [
            'title'            => 'Dashboard Admin',
            'total_students'   => $userModel->where('role', 'student')->countAllResults(),
            'total_teachers'   => $userModel->where('role', 'teacher')->countAllResults(),
            'total_rooms'      => $roomModel->countAllResults(),
            'ready_banks'      => $bankModel->where('status', 'ready')->countAllResults(),
            'active_schedules' => $scheduleModel->where('is_active', 1)->countAllResults(),
            'ongoing_sessions' => $sessionModel->where('status', 'ongoing')->countAllResults(),
            'schedules'        => $schedules,
        ]);
    }
}
