<?php

namespace App\Controllers\Guest;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ProductGuestController extends BaseController
{
    public function index()
    {
        return view('guest/layout/v_header') 
         . view('guest/v_product')
         . view('guest/layout/v_footer');
    }
}
