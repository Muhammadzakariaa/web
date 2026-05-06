<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1. Cek login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(site_url('login'));
        }

        // 2. Ambil segment URL dengan cara yang benar
        $segment = $request->getUri()->getSegment(1);

        // 3. Ambil role dari session
        $role = session()->get('role');

        // 4. Validasi role
        if ($segment === 'admin' && $role !== 'admin') {
            return redirect()->to(site_url('unauthorized'));
        }

        if ($segment === 'kontributor' && $role !== 'kontributor') {
            return redirect()->to(site_url('unauthorized'));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}