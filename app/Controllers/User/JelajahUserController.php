<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class JelajahUserController extends BaseController
{
    public function index()
    {
        return view('User/v_jelajah_user');
    }
}
