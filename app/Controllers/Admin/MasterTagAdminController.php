<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class MasterTagAdminController extends BaseController
{
    public function index()
    {
        return view('Admin/v_admin_tag');
    }
}
