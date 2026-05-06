<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ManagementLocationController extends BaseController
{
    public function index()
    {
        return view('Admin/v_management_location');
    }
}
