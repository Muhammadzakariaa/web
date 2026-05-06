<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class FavoritUserController extends BaseController
{
    public function index()
    {
        return view('User/v_favorit_user');
    }
}
