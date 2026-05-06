<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class HomeUserController extends BaseController
{
    public function index()
    {
        return view('User/v_home_user');
    }
}
