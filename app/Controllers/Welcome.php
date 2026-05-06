<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Welcome extends BaseController
{
    public function index()
    {
        return view('guest/layout/v_header')
             . view('guest/v_landing')
             . view('guest/layout/v_footer');
    }
}
