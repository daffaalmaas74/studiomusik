<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PenyewaanModel;

class PermintaanBooking extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $penyewaanModel = new PenyewaanModel();

        $data['list'] = $penyewaanModel
            ->select('penyewaan.*, studio.nama_studio')
            ->join('studio', 'studio.id = penyewaan.studio_id')
            ->where('penyewaan.status', 'request')
            ->where('studio.status_terhapus', 'no') // Hanya studio yang tidak terhapus
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        return view('admin/permintaan_booking', $data);
    }

    public function setujui($id)
    {
        $penyewaanModel = new PenyewaanModel();
        $penyewaanModel->update($id, ['status' => 'approved']);
        return redirect()->to('/admin/permintaan_booking')->with('success', 'Booking disetujui.');
    }

    public function hapus($id)
    {
        $penyewaanModel = new PenyewaanModel();
        $penyewaanModel->delete($id);
        return redirect()->to('/admin/permintaan_booking')->with('success', 'Booking dihapus.');
    }
}
