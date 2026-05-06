<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function __construct()
    {
        helper(['form', 'url']);
    }

    public function login()
    {
        // 1. Jika User sudah login, jangan kasih masuk ke halaman login lagi, lempar ke home
        if (session()->get('isLoggedIn')) {
            return $this->_redirectBasedOnRole(session()->get('role'));
        }

        if ($this->request->getPost()) {
            $username = $this->request->getVar('username');
            $password = $this->request->getVar('password');

            $model = new UserModel();
            $user = $model->where('username', $username)->first();

            if ($user) {
                if (password_verify($password, $user['password'])) {
                    
                    // 2. Set Session Data
                    session()->set([
                        'id_user'    => $user['id'], // Tambahkan ID jika perlu
                        'username'   => $user['username'],
                        'nama'       => $user['nama'] ?? $user['username'],
                        'role'       => $user['role'], // Misal: 'admin' atau 'user'
                        'isLoggedIn' => true
                    ]);

                    // 3. Panggil fungsi private untuk redirect berdasarkan role
                    return $this->_redirectBasedOnRole($user['role']);

                } else {
                    session()->setFlashdata('failed', 'Password yang Anda masukkan salah.');
                    return redirect()->back()->withInput();
                }
            } else {
                session()->setFlashdata('failed', 'Username tidak ditemukan.');
                return redirect()->back()->withInput();
            }
        }

        return view('v_login');
    }

    /**
     * Fungsi Helper untuk mengatur arah redirect berdasarkan Role
     * Agar kode lebih rapi dan tidak diulang-ulang
     */
    private function _redirectBasedOnRole($role)
    {
        if ($role === 'admin') {
            return redirect()->to(base_url('admin/home'));
        } elseif ($role === 'kontributor') {
            return redirect()->to(base_url('kontributor/home'));
        }
        
        // Default jika role tidak dikenali
        return redirect()->to(base_url('/'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}