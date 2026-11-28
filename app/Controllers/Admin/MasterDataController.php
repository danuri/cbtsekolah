<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ClassModel;
use App\Models\ExamRoomModel;
use App\Models\SubjectModel;
use App\Models\UserModel;

class MasterDataController extends BaseController
{
    public function index()
    {
        $classModel   = new ClassModel();
        $subjectModel = new SubjectModel();
        $roomModel    = new ExamRoomModel();
        $userModel    = new UserModel();

        $tab = $this->request->getGet('tab') ?: 'rooms';

        $students = $userModel
            ->select('users.*, classes.name as class_name, exam_rooms.name as room_name')
            ->join('classes', 'classes.id = users.class_id', 'left')
            ->join('exam_rooms', 'exam_rooms.id = users.room_id', 'left')
            ->where('users.role', 'student')
            ->orderBy('users.class_id', 'ASC')
            ->orderBy('users.full_name', 'ASC')
            ->findAll();

        $teachers = $userModel
            ->where('role', 'teacher')
            ->orderBy('full_name', 'ASC')
            ->findAll();

        return view('admin/master', [
            'title'    => 'Master Data & Lokasi Ujian',
            'tab'      => $tab,
            'classes'  => $classModel->orderBy('grade_level', 'ASC')->orderBy('name', 'ASC')->findAll(),
            'subjects' => $subjectModel->orderBy('code', 'ASC')->findAll(),
            'rooms'    => $roomModel->orderBy('name', 'ASC')->findAll(),
            'students' => $students,
            'teachers' => $teachers,
        ]);
    }

    public function saveClass()
    {
        $model = new ClassModel();
        $id    = $this->request->getPost('id');
        $data  = [
            'name'        => trim((string) $this->request->getPost('name')),
            'grade_level' => trim((string) $this->request->getPost('grade_level')),
        ];
        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }
        return redirect()->to('/admin/master?tab=classes')->with('success', 'Data kelas berhasil disimpan.');
    }

    public function deleteClass(int $id)
    {
        (new ClassModel())->delete($id);
        return redirect()->to('/admin/master?tab=classes')->with('success', 'Kelas berhasil dihapus.');
    }

    public function saveSubject()
    {
        $model = new SubjectModel();
        $id    = $this->request->getPost('id');
        $data  = [
            'code' => strtoupper(trim((string) $this->request->getPost('code'))),
            'name' => trim((string) $this->request->getPost('name')),
        ];
        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }
        return redirect()->to('/admin/master?tab=subjects')->with('success', 'Mata pelajaran berhasil disimpan.');
    }

    public function deleteSubject(int $id)
    {
        (new SubjectModel())->delete($id);
        return redirect()->to('/admin/master?tab=subjects')->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    public function saveRoom()
    {
        $model = new ExamRoomModel();
        $id    = $this->request->getPost('id');
        $data  = [
            'name'          => trim((string) $this->request->getPost('name')),
            'location_note' => trim((string) $this->request->getPost('location_note')),
            'capacity'      => (int) ($this->request->getPost('capacity') ?: 40),
        ];
        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }
        return redirect()->to('/admin/master?tab=rooms')->with('success', 'Lokasi/Ruang ujian berhasil disimpan.');
    }

    public function deleteRoom(int $id)
    {
        (new ExamRoomModel())->delete($id);
        return redirect()->to('/admin/master?tab=rooms')->with('success', 'Lokasi/Ruang ujian berhasil dihapus.');
    }

    public function saveUser()
    {
        $model    = new UserModel();
        $id       = $this->request->getPost('id');
        $role     = $this->request->getPost('role') === 'teacher' ? 'teacher' : 'student';
        $password = trim((string) $this->request->getPost('password'));
        $username = trim((string) $this->request->getPost('username'));

        $data = [
            'username'  => $username,
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'role'      => $role,
            'class_id'  => $role === 'student' && $this->request->getPost('class_id') ? (int) $this->request->getPost('class_id') : null,
            'room_id'   => $role === 'student' && $this->request->getPost('room_id') ? (int) $this->request->getPost('room_id') : null,
            'is_active' => 1,
        ];

        if ($password !== '') {
            $data['password_hash']     = password_hash($password, PASSWORD_DEFAULT);
            $data['raw_password_card'] = $role === 'student' ? $password : null;
        } elseif (! $id) {
            $defaultPass               = $role === 'student' ? 'siswa123' : 'guru123';
            $data['password_hash']     = password_hash($defaultPass, PASSWORD_DEFAULT);
            $data['raw_password_card'] = $role === 'student' ? $defaultPass : null;
        }

        if ($id) {
            $existing = $model->where('username', $username)->where('id !=', (int) $id)->first();
            if ($existing) {
                return redirect()->back()->with('error', 'Username ' . $username . ' sudah digunakan pengguna lain.');
            }
            $model->update($id, $data);
        } else {
            $existing = $model->where('username', $username)->first();
            if ($existing) {
                return redirect()->back()->with('error', 'Username ' . $username . ' sudah terdaftar.');
            }
            $model->insert($data);
        }

        $targetTab = $role === 'teacher' ? 'teachers' : 'students';
        return redirect()->to('/admin/master?tab=' . $targetTab)->with('success', 'Data pengguna berhasil disimpan.');
    }

    public function deleteUser(int $id)
    {
        $model = new UserModel();
        $user  = $model->find($id);
        if ($user && $user['role'] !== 'admin') {
            $model->delete($id);
        }
        $targetTab = ($user && $user['role'] === 'teacher') ? 'teachers' : 'students';
        return redirect()->to('/admin/master?tab=' . $targetTab)->with('success', 'Data pengguna berhasil dihapus.');
    }

    public function importStudentsCsv()
    {
        $csvText = trim((string) $this->request->getPost('csv_text'));
        $classId = $this->request->getPost('class_id') ? (int) $this->request->getPost('class_id') : null;
        $roomId  = $this->request->getPost('room_id') ? (int) $this->request->getPost('room_id') : null;

        if ($csvText === '') {
            return redirect()->to('/admin/master?tab=students')->with('error', 'Data CSV kosong.');
        }

        $userModel = new UserModel();
        $lines     = preg_split('/\r\n|\r|\n/', $csvText);
        $imported  = 0;

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts    = str_getcsv($line);
            $username = trim($parts[0] ?? '');
            $fullName = trim($parts[1] ?? '');
            $pass     = trim($parts[2] ?? 'siswa123');
            if ($username === '' || $fullName === '') {
                continue;
            }
            if ($userModel->where('username', $username)->first()) {
                continue;
            }
            $userModel->insert([
                'username'          => $username,
                'full_name'         => $fullName,
                'password_hash'     => password_hash($pass, PASSWORD_DEFAULT),
                'raw_password_card' => $pass,
                'role'              => 'student',
                'class_id'          => $classId,
                'room_id'           => $roomId,
                'is_active'         => 1,
            ]);
            $imported++;
        }

        return redirect()->to('/admin/master?tab=students')->with('success', "Berhasil mengimpor {$imported} siswa baru.");
    }

    public function printCards()
    {
        $classId = $this->request->getGet('class_id');
        $roomId  = $this->request->getGet('room_id');

        $userModel = new UserModel();
        $builder   = $userModel
            ->select('users.*, classes.name as class_name, exam_rooms.name as room_name, exam_rooms.location_note')
            ->join('classes', 'classes.id = users.class_id', 'left')
            ->join('exam_rooms', 'exam_rooms.id = users.room_id', 'left')
            ->where('users.role', 'student');

        if ($classId) {
            $builder->where('users.class_id', (int) $classId);
        }
        if ($roomId) {
            $builder->where('users.room_id', (int) $roomId);
        }

        $students = $builder->orderBy('users.class_id', 'ASC')->orderBy('users.full_name', 'ASC')->findAll();

        return view('admin/print_cards', [
            'students' => $students,
        ]);
    }
}
