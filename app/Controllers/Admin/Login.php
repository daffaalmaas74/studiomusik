<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Login extends BaseController
{
    public function index()
    {
        return view('admin/login');
    }

    public function process()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $adminModel = new AdminModel();
        $admin = $adminModel->where('username', $username)->first();

        if (!$admin || !password_verify($password, $admin['password'])) {
            return redirect()->back()->with('error', 'Username atau password salah.');
        }

        session()->set([
            'admin_id' => $admin['id'],
            'username' => $admin['username'],
            'is_admin_logged_in' => true,
        ]);

        return redirect()->to('/admin/permintaan_booking');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login')->with('success', 'Berhasil logout.');
    }
}
