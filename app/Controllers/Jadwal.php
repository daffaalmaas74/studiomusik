<?php

namespace App\Controllers;

use App\Models\PenyewaanModel;
use App\Models\StudioModel;
use CodeIgniter\Controller;

class Jadwal extends Controller
{
    public function index()
    {
        $studioModel = new StudioModel();
        $penyewaanModel = new PenyewaanModel();

        $studios = $studioModel
            ->where('status', 'aktif')
            ->where('status_terhapus', 'no')
            ->orderBy('id', 'ASC')
            ->findAll();

        if (empty($studios)) {
            return view('jadwal', [
                'jadwal' => [],
                'studios' => [],
                'selectedStudioId' => null,
                'selectedStudioName' => 'Tidak Ada Studio',
                'selectedDate' => null
            ]);
        }

        $studioId = $this->request->getGet('studio');
        $selectedDate = $this->request->getGet('tanggal');

        if (!$studioId) {
            $studioId = $studios[0]['id'];
        }

        if (!$selectedDate || !strtotime($selectedDate)) {
            $selectedDate = date('Y-m-d'); // fallback ke hari ini jika tidak valid
        }

        $selectedStudioName = '';
        foreach ($studios as $s) {
            if ($s['id'] == $studioId) {
                $selectedStudioName = $s['nama_studio'];
                break;
            }
        }

        $jadwal = $penyewaanModel
            ->where('studio_id', $studioId)
            ->groupStart()
                ->where('status', 'approved')
                ->orWhere('status', 'request')
            ->groupEnd()
            ->where('tanggal', $selectedDate)
            ->findAll();

        return view('jadwal', [
            'jadwal' => $jadwal,
            'studios' => $studios,
            'selectedStudioId' => $studioId,
            'selectedStudioName' => $selectedStudioName,
            'selectedDate' => $selectedDate
        ]);
    }
}
