<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    public function index()
    {
        return view('login');
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if($username == 'admin' && $password == '123')
        {
            session()->set('login', true);

            return redirect()->route('pasien_index');
        }
        
        return redirect()->back();
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->route('halaman_login');
    }
}
