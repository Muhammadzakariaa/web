<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class HomeAdminController extends BaseController
{
    public function index()
    {
         return  view('Admin/v_home_admin');
    }
}
