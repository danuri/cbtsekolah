<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('is_logged_in')) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)->setJSON([
                    'status'  => 'error',
                    'message' => 'Sesi login telah berakhir. Silakan login kembali.',
                ]);
            }
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userRole = $session->get('role');

        if (! empty($arguments) && ! in_array($userRole, $arguments, true)) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)->setJSON([
                    'status'  => 'error',
                    'message' => 'Akses ditolak.',
                ]);
            }
            return redirect()->to('/' . $userRole . '/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        // Single-device check for students
        if ($userRole === 'student') {
            $db = \Config\Database::connect();
            $user = $db->table('users')
                ->select('active_session_id, is_active')
                ->where('id', $session->get('user_id'))
                ->get()
                ->getRowArray();

            $token = $session->get('device_token');
            if (! $user || ! $user['is_active'] || (! empty($user['active_session_id']) && $user['active_session_id'] !== $token)) {
                $session->destroy();
                if ($request->isAJAX()) {
                    return service('response')->setStatusCode(401)->setJSON([
                        'status'  => 'error',
                        'message' => 'Akun Anda telah di-reset atau login di perangkat lain.',
                    ]);
                }
                return redirect()->to('/login')->with('error', 'Sesi Anda telah di-reset oleh Pengawas/Admin atau dibuka di perangkat lain.');
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
