<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\ExamScheduleModel;
use App\Models\ExamSessionModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $studentId     = (int) session()->get('user_id');
        $userModel     = new UserModel();
        $scheduleModel = new ExamScheduleModel();
        $sessionModel  = new ExamSessionModel();

        $student = $userModel
            ->select('users.*, classes.name as class_name, exam_rooms.name as room_name, exam_rooms.location_note')
            ->join('classes', 'classes.id = users.class_id', 'left')
            ->join('exam_rooms', 'exam_rooms.id = users.room_id', 'left')
            ->find($studentId);

        $allSchedules = $scheduleModel
            ->select('exam_schedules.*, question_banks.title as bank_title, question_banks.total_questions, subjects.name as subject_name')
            ->join('question_banks', 'question_banks.id = exam_schedules.bank_id')
            ->join('subjects', 'subjects.id = question_banks.subject_id', 'left')
            ->where('exam_schedules.is_active', 1)
            ->orderBy('exam_schedules.start_time', 'ASC')
            ->findAll();

        $sessions = $sessionModel->where('student_id', $studentId)->findAll();
        $sessMap  = [];
        foreach ($sessions as $s) {
            $sessMap[(int) $s['schedule_id']] = $s;
        }

        $availableExams = [];
        foreach ($allSchedules as $sch) {
            $targetClasses = json_decode($sch['target_classes_json'] ?? '[]', true) ?: [];
            $targetRooms   = json_decode($sch['target_rooms_json'] ?? '[]', true) ?: [];

            $classAllowed = empty($targetClasses) || in_array((int) $student['class_id'], $targetClasses, true);
            $roomAllowed  = empty($targetRooms) || in_array((int) $student['room_id'], $targetRooms, true);

            if ($classAllowed && $roomAllowed) {
                $sch['my_session'] = $sessMap[(int) $sch['id']] ?? null;
                $availableExams[]  = $sch;
            }
        }

        return view('student/dashboard', [
            'title'   => 'Daftar Ujian Saya',
            'student' => $student,
            'exams'   => $availableExams,
        ]);
    }
}
