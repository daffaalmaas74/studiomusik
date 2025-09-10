<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PenyewaanModel;
use App\Models\StudioModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $penyewaanModel = new PenyewaanModel();
        $studioModel = new StudioModel();

        $jumlahRequest = $penyewaanModel->where('status', 'request')->countAllResults();
        $jumlahStudioAktif = $studioModel->where('status', 'aktif')->countAllResults();
        $username = session()->get('username');

        return view('admin/dashboard', [
            'jumlahRequest' => $jumlahRequest,
            'jumlahStudioAktif' => $jumlahStudioAktif,
            'username' => $username,
        ]);
    }
}
