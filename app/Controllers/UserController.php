<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel; // Pastikan memanggil model

class UserController extends BaseController
{
    // 1. Buat method index (Ini yang bertugas menampilkan halaman awal)
    public function index()
    {
        $model = new UserModel();
        
        // Ambil semua data dari tabel users
        $data['users'] = $model->findAll(); 
        
        // Kirim $data ke View
        // Nama file harus sesuai: Admin/v_admin_management_user
        return view('Admin/v_admin_management_user', $data); 
    }

    public function save()
    {
        $model = new UserModel();
        $id = $this->request->getPost('id');
        $password = $this->request->getPost('password');

        $data = [
            'username'    => $this->request->getPost('username'),
            'role'        => $this->request->getPost('role'),
            'foto_profil' => $this->request->getPost('foto_profil'),
        ];

        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($id) {
            $model->update($id, $data);
            session()->setFlashdata('success', 'User updated!');
        } else {
            $model->insert($data);
            session()->setFlashdata('success', 'User added!');
        }

        return redirect()->to('/admin/users');
    }
}