<?php

namespace App\Controllers\Guest;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ReviewGuestController extends BaseController
{
    public function index()
    {
        // Urutan HARUS Header dulu baru Review
    return view('guest/layout/v_header') 
         . view('guest/v_review')
         . view('guest/layout/v_footer');
    }
}
