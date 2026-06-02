<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StudioModel;

class ManajemenStudio extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $studioModel = new StudioModel();
        $studioList = $studioModel->where('status_terhapus', 'no')->findAll();

        return view('admin/manajemen_studio', [
            'studioList' => $studioList
        ]);
    }

    public function hapus($id)
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $studioModel = new StudioModel();
        $studioModel->update($id, ['status_terhapus' => 'yes']);

        return redirect()->to('/admin/manajemen_studio')->with('success', 'Studio berhasil dihapus.');
    }

}
