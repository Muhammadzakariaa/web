<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users'; // Nama tabel di database
    protected $primaryKey       = 'id';    // Kunci utama
    protected $allowedFields    = ['username', 'password', 'role', 'foto_profil']; // Kolom yang boleh diisi
    protected $useTimestamps    = true;    // Otomatis isi created_at & updated_at
}