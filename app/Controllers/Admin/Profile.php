<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Profile extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $adminModel = new AdminModel();
        $admin = $adminModel->find(session()->get('admin_id'));

        return view('admin/profile', ['admin' => $admin]);
    }

    public function update()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $adminModel = new AdminModel();
        $id = session()->get('admin_id');

        $data = [
            'username' => $this->request->getPost('username')
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $adminModel->update($id, $data);

        session()->set('username', $data['username']);
        return redirect()->to('/admin/profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
