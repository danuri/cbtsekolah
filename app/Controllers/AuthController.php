<?php

namespace App\Controllers;

use App\Models\ExamSessionModel;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        if (session()->get('is_logged_in')) {
            $role = session()->get('role');
            return redirect()->to('/' . $role . '/dashboard');
        }
        return redirect()->to('/login');
    }

    public function login()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/' . session()->get('role') . '/dashboard');
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username dan Password wajib diisi.');
        }

        $userModel = new UserModel();
        $user      = $userModel->where('username', $username)->first();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau Password tidak valid.');
        }

        if (! $user['is_active']) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi Admin.');
        }

        // Single Device Enforcement for Students with an Ongoing Exam
        $deviceToken = bin2hex(random_bytes(16));
        if ($user['role'] === 'student' && ! empty($user['active_session_id'])) {
            $sessionModel = new ExamSessionModel();
            $ongoing      = $sessionModel->where('student_id', $user['id'])
                ->whereIn('status', ['ongoing', 'locked'])
                ->first();

            if ($ongoing) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Akun Anda sedang aktif mengerjakan ujian di perangkat/browser lain. Mintalah Pengawas atau Admin melakukan Reset Login jika perangkat Anda sebelumnya mati/tertutup.'
                );
            }
        }

        $userModel->update($user['id'], ['active_session_id' => $deviceToken]);

        session()->set([
            'is_logged_in' => true,
            'user_id'      => (int) $user['id'],
            'username'     => $user['username'],
            'full_name'    => $user['full_name'],
            'role'         => $user['role'],
            'class_id'     => $user['class_id'],
            'room_id'      => $user['room_id'],
            'device_token' => $deviceToken,
        ]);

        return redirect()->to('/' . $user['role'] . '/dashboard');
    }

    public function logout()
    {
        $userId = session()->get('user_id');
        $role   = session()->get('role');

        if ($userId) {
            // Only clear active_session_id on explicit logout if student does not have a locked exam
            $userModel = new UserModel();
            if ($role === 'student') {
                $sessionModel = new ExamSessionModel();
                $locked       = $sessionModel->where('student_id', $userId)->where('status', 'locked')->first();
                if (! $locked) {
                    $userModel->update($userId, ['active_session_id' => null]);
                }
            } else {
                $userModel->update($userId, ['active_session_id' => null]);
            }
        }

        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil keluar.');
    }
}
