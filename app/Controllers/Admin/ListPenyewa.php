<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PenyewaanModel;

class ListPenyewa extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $penyewaanModel = new PenyewaanModel();

        $data['list'] = $penyewaanModel
            ->select('penyewaan.*, studio.nama_studio, studio.status_terhapus')
            ->join('studio', 'studio.id = penyewaan.studio_id')
            ->where('penyewaan.status', 'approved')
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        return view('admin/list_penyewa', $data); // ✅ tambahkan return di sini
    }

    public function hapus($id)
    {
        $penyewaanModel = new PenyewaanModel();
        $penyewaanModel->delete($id);
        return redirect()->to('/admin/list_penyewa')->with('success', 'Data penyewa berhasil dihapus.');
    }
}
