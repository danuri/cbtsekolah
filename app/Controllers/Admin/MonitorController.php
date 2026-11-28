<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ExamRoomModel;
use App\Models\ExamScheduleModel;
use App\Models\ExamSessionModel;
use App\Models\UserModel;
use App\Services\GradingService;

class MonitorController extends BaseController
{
    public function index()
    {
        $scheduleModel = new ExamScheduleModel();
        $roomModel     = new ExamRoomModel();
        $sessionModel  = new ExamSessionModel();
        $userModel     = new UserModel();

        $schedules = $scheduleModel
            ->select('exam_schedules.*, question_banks.title as bank_title, question_banks.total_questions, subjects.name as subject_name')
            ->join('question_banks', 'question_banks.id = exam_schedules.bank_id', 'left')
            ->join('subjects', 'subjects.id = question_banks.subject_id', 'left')
            ->orderBy('exam_schedules.start_time', 'DESC')
            ->findAll();

        $rooms = $roomModel->orderBy('name', 'ASC')->findAll();

        $selectedScheduleId = (int) ($this->request->getGet('schedule_id') ?: ($schedules[0]['id'] ?? 0));
        $selectedRoomId     = (int) ($this->request->getGet('room_id') ?: 0);

        $selectedSchedule = null;
        foreach ($schedules as $s) {
            if ((int) $s['id'] === $selectedScheduleId) {
                $selectedSchedule = $s;
                break;
            }
        }

        $participants = [];
        if ($selectedSchedule) {
            $targetClasses = json_decode($selectedSchedule['target_classes_json'] ?? '[]', true) ?: [];
            $targetRooms   = json_decode($selectedSchedule['target_rooms_json'] ?? '[]', true) ?: [];

            $studentBuilder = $userModel
                ->select('users.*, classes.name as class_name, exam_rooms.name as room_name')
                ->join('classes', 'classes.id = users.class_id', 'left')
                ->join('exam_rooms', 'exam_rooms.id = users.room_id', 'left')
                ->where('users.role', 'student');

            if (! empty($targetClasses)) {
                $studentBuilder->whereIn('users.class_id', $targetClasses);
            }
            if ($selectedRoomId > 0) {
                $studentBuilder->where('users.room_id', $selectedRoomId);
            } elseif (! empty($targetRooms)) {
                $studentBuilder->whereIn('users.room_id', $targetRooms);
            }

            $students = $studentBuilder->orderBy('users.room_id', 'ASC')->orderBy('users.full_name', 'ASC')->findAll();

            $sessions = $sessionModel->where('schedule_id', $selectedScheduleId)->findAll();
            $sessMap  = [];
            foreach ($sessions as $sess) {
                $sessMap[(int) $sess['student_id']] = $sess;
            }

            foreach ($students as $st) {
                $sess          = $sessMap[(int) $st['id']] ?? null;
                $answeredCount = 0;
                if ($sess && ! empty($sess['answers_json'])) {
                    $ans = json_decode($sess['answers_json'], true);
                    if (is_array($ans)) {
                        foreach ($ans as $entry) {
                            $v = is_array($entry) && array_key_exists('val', $entry) ? $entry['val'] : $entry;
                            if ($v !== null && $v !== '' && $v !== []) {
                                $answeredCount++;
                            }
                        }
                    }
                }
                $participants[] = [
                    'student'        => $st,
                    'session'        => $sess,
                    'answered_count' => $answeredCount,
                ];
            }
        }

        return view('admin/monitor', [
            'title'                => 'Monitoring Ujian & Ruangan',
            'schedules'            => $schedules,
            'rooms'                => $rooms,
            'selected_schedule_id' => $selectedScheduleId,
            'selected_room_id'     => $selectedRoomId,
            'selected_schedule'    => $selectedSchedule,
            'participants'         => $participants,
        ]);
    }

    public function resetLogin(int $studentId)
    {
        (new UserModel())->update($studentId, ['active_session_id' => null]);
        return redirect()->back()->with('success', 'Sesi login siswa berhasil di-reset. Siswa dapat login kembali di perangkat baru.');
    }

    public function unlockSession(int $sessionId)
    {
        (new ExamSessionModel())->update($sessionId, [
            'status'          => 'ongoing',
            'violation_count' => 0,
        ]);
        return redirect()->back()->with('success', 'Kunci pelanggaran ujian dibuka. Siswa dapat melanjutkan mengerjakan.');
    }

    public function forceFinish(int $sessionId)
    {
        $sessionModel = new ExamSessionModel();
        $sessionModel->update($sessionId, [
            'status'      => 'completed',
            'finished_at' => date('Y-m-d H:i:s'),
        ]);
        GradingService::gradeSession($sessionId);
        return redirect()->back()->with('success', 'Ujian siswa telah diselesaikan dan dinilai otomatis.');
    }

    public function printAttendance(int $scheduleId)
    {
        $roomId        = (int) $this->request->getGet('room_id');
        $scheduleModel = new ExamScheduleModel();
        $roomModel     = new ExamRoomModel();
        $userModel     = new UserModel();
        $sessionModel  = new ExamSessionModel();

        $schedule = $scheduleModel
            ->select('exam_schedules.*, question_banks.title as bank_title, subjects.name as subject_name')
            ->join('question_banks', 'question_banks.id = exam_schedules.bank_id', 'left')
            ->join('subjects', 'subjects.id = question_banks.subject_id', 'left')
            ->find($scheduleId);

        $room = $roomId ? $roomModel->find($roomId) : null;

        $targetClasses  = json_decode($schedule['target_classes_json'] ?? '[]', true) ?: [];
        $studentBuilder = $userModel
            ->select('users.*, classes.name as class_name, exam_rooms.name as room_name')
            ->join('classes', 'classes.id = users.class_id', 'left')
            ->join('exam_rooms', 'exam_rooms.id = users.room_id', 'left')
            ->where('users.role', 'student');

        if (! empty($targetClasses)) {
            $studentBuilder->whereIn('users.class_id', $targetClasses);
        }
        if ($roomId) {
            $studentBuilder->where('users.room_id', $roomId);
        }

        $students = $studentBuilder->orderBy('users.full_name', 'ASC')->findAll();
        $sessions = $sessionModel->where('schedule_id', $scheduleId)->findAll();
        $sessMap  = [];
        foreach ($sessions as $s) {
            $sessMap[(int) $s['student_id']] = $s;
        }

        return view('admin/print_attendance', [
            'schedule' => $schedule,
            'room'     => $room,
            'students' => $students,
            'sessMap'  => $sessMap,
        ]);
    }
}
