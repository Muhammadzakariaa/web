<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username'    => 'april',
                'password'    => password_hash('123', PASSWORD_DEFAULT),
                'role'        => 'admin',
                'foto_profil' => 'april.jpg',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'username'    => 'admin2',
                'password'    => password_hash('123', PASSWORD_DEFAULT),
                'role'        => 'admin',
                'foto_profil' => 'admin2.jpg',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'username'    => 'user1',
                'password'    => password_hash('123', PASSWORD_DEFAULT),
                'role'        => 'kontributor', // Sesuai ENUM: admin/kontributor
                'foto_profil' => 'user1.jpg',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'username'    => 'user2',
                'password'    => password_hash('123', PASSWORD_DEFAULT),
                'role'        => 'kontributor', // Sesuai ENUM: admin/kontributor
                'foto_profil' => 'user2.jpg',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        // Menggunakan insertBatch untuk memasukkan banyak data sekaligus
        $this->db->table('users')->insertBatch($data);
    }
}