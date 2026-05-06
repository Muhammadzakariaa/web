<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ReviewUserController extends BaseController
{
    public function index()
    {
        return view('User/v_review_user');
    }
}
