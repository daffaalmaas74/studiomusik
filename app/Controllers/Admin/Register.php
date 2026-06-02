<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Register extends BaseController
{
    public function index()
    {
        return view('admin/register');
    }

    public function process()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'username' => 'required|is_unique[akun_admin.username]',
            'password' => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $adminModel = new AdminModel();
        $adminModel->insert([
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

        // Kirim notifikasi sukses ke halaman register
        return redirect()->to('/admin/register')->with('success', 'Akun berhasil dibuat.');
    }
}
