<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ClassModel;
use App\Models\ExamRoomModel;
use App\Models\ExamScheduleModel;
use App\Models\QuestionBankModel;

class ScheduleController extends BaseController
{
    public function index()
    {
        $scheduleModel = new ExamScheduleModel();
        $bankModel     = new QuestionBankModel();
        $classModel    = new ClassModel();
        $roomModel     = new ExamRoomModel();

        $schedules = $scheduleModel
            ->select('exam_schedules.*, question_banks.title as bank_title, question_banks.total_questions, subjects.name as subject_name, users.full_name as teacher_name')
            ->join('question_banks', 'question_banks.id = exam_schedules.bank_id', 'left')
            ->join('subjects', 'subjects.id = question_banks.subject_id', 'left')
            ->join('users', 'users.id = question_banks.teacher_id', 'left')
            ->orderBy('exam_schedules.start_time', 'DESC')
            ->findAll();

        $readyBanks = $bankModel
            ->select('question_banks.*, subjects.name as subject_name, users.full_name as teacher_name')
            ->join('subjects', 'subjects.id = question_banks.subject_id', 'left')
            ->join('users', 'users.id = question_banks.teacher_id', 'left')
            ->where('question_banks.status', 'ready')
            ->findAll();

        return view('admin/schedules', [
            'title'       => 'Jadwal & Token Ujian',
            'schedules'   => $schedules,
            'ready_banks' => $readyBanks,
            'classes'     => $classModel->orderBy('grade_level', 'ASC')->orderBy('name', 'ASC')->findAll(),
            'rooms'       => $roomModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function save()
    {
        $model   = new ExamScheduleModel();
        $id      = $this->request->getPost('id');
        $classes = $this->request->getPost('target_classes') ?: [];
        $rooms   = $this->request->getPost('target_rooms') ?: [];

        $token = strtoupper(trim((string) $this->request->getPost('token')));
        if ($token === '') {
            $token = self::generateRandomToken();
        }

        $data = [
            'bank_id'             => (int) $this->request->getPost('bank_id'),
            'exam_name'           => trim((string) $this->request->getPost('exam_name')),
            'start_time'          => str_replace('T', ' ', (string) $this->request->getPost('start_time')),
            'end_time'            => str_replace('T', ' ', (string) $this->request->getPost('end_time')),
            'duration_minutes'    => max(5, (int) $this->request->getPost('duration_minutes')),
            'target_classes_json' => json_encode(array_map('intval', (array) $classes)),
            'target_rooms_json'   => json_encode(array_map('intval', (array) $rooms)),
            'token'               => $token,
            'randomize_questions' => $this->request->getPost('randomize_questions') ? 1 : 0,
            'randomize_options'   => $this->request->getPost('randomize_options') ? 1 : 0,
            'show_score'          => $this->request->getPost('show_score') ? 1 : 0,
            'max_violations'      => (int) ($this->request->getPost('max_violations') ?? 3),
            'is_active'           => 1,
        ];

        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/admin/schedules')->with('success', 'Jadwal ujian dan lokasi berhasil disimpan.');
    }

    public function regenerateToken(int $id)
    {
        $newToken = self::generateRandomToken();
        (new ExamScheduleModel())->update($id, ['token' => $newToken]);
        return redirect()->to('/admin/schedules')->with('success', "Token ujian baru berhasil dibuat: {$newToken}");
    }

    public function toggleActive(int $id)
    {
        $model    = new ExamScheduleModel();
        $schedule = $model->find($id);
        if ($schedule) {
            $model->update($id, ['is_active' => $schedule['is_active'] ? 0 : 1]);
        }
        return redirect()->to('/admin/schedules')->with('success', 'Status jadwal ujian diperbarui.');
    }

    public function delete(int $id)
    {
        (new ExamScheduleModel())->delete($id);
        return redirect()->to('/admin/schedules')->with('success', 'Jadwal ujian berhasil dihapus.');
    }

    public static function generateRandomToken(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $res   = '';
        for ($i = 0; $i < 6; $i++) {
            $res .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $res;
    }
}
