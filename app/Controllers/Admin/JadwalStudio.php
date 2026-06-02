<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PenyewaanModel;
use App\Models\StudioModel;

class JadwalStudio extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $studioModel = new StudioModel();
        $penyewaanModel = new PenyewaanModel();

        $studios = $studioModel
    ->where('status', 'aktif')
    ->where('status_terhapus', 'no')
    ->orderBy('id', 'ASC')
    ->findAll();

        if (empty($studios)) {
            return view('admin/jadwal_studio', [
                'studios' => [],
                'selectedStudioId' => null,
                'selectedStudioName' => '',
                'jadwal' => [],
            ]);
        }

        // Studio yang dipilih (default: id terkecil)
        $selectedStudioId = $this->request->getGet('studio_id') ?? $studios[0]['id'];
        $selectedStudioName = '';

        foreach ($studios as $s) {
            if ($s['id'] == $selectedStudioId) {
                $selectedStudioName = $s['nama_studio'];
                break;
            }
        }

        // Hitung tanggal Senin dan Minggu minggu ini
        $hariIni = date('N'); // 1 = Senin, ..., 7 = Minggu
        $tanggalSenin = date('Y-m-d', strtotime('today -' . ($hariIni - 1) . ' days'));
        $tanggalMinggu = date('Y-m-d', strtotime($tanggalSenin . ' +6 days'));

        // Ambil jadwal booking yang statusnya approved dan dalam rentang minggu ini
        $jadwal = $penyewaanModel
            ->where('status', 'approved')
            ->where('studio_id', $selectedStudioId)
            ->where('tanggal >=', $tanggalSenin)
            ->where('tanggal <=', $tanggalMinggu)
            ->findAll();

        return view('admin/jadwal_studio', [
            'studios' => $studios,
            'selectedStudioId' => $selectedStudioId,
            'selectedStudioName' => $selectedStudioName,
            'jadwal' => $jadwal,
        ]);
    }
}
