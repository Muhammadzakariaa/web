<?php

namespace App\Controllers;

class Home extends BaseController
{
   public function index()
        {
    $role = session()->get('role');

        if ($role == 'admin') {
            // Tampilkan view khusus admin
            return view('admin/v_home_admin'); 
        } else {
            // Tampilkan view user biasa (v_home kamu yang lama)
        return view('v_home');
        }
    }   
}


