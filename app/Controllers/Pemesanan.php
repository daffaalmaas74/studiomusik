<?php

namespace App\Controllers;

use App\Models\PenyewaanModel;
use App\Models\StudioModel;

class Pemesanan extends BaseController
{
    public function index()
    {
        $studioModel = new StudioModel();
        $data['studios'] = $studioModel
        ->where('status', 'aktif')
        ->where('status_terhapus', 'no')
        ->findAll();

        return view('pemesanan', $data);
    }

    public function getAvailableTimes()
    {
        $studio_id = $this->request->getPost('studio_id');
        $tanggal = $this->request->getPost('tanggal');

        $penyewaanModel = new PenyewaanModel();
        $existing = $penyewaanModel
            ->where('studio_id', $studio_id)
            ->where('tanggal', $tanggal)
            ->findAll();

        $booked = [];
        foreach ($existing as $row) {
            $start = intval(substr($row['jam_mulai'], 0, 2));
            $end = intval(substr($row['jam_selesai'], 0, 2));
            $booked[] = [$start, $end];
        }

        return $this->response->setJSON($booked); // return array of [start, end] ranges
    }


    public function proses()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'nama'       => 'required',
            'telepon'    => 'required',
            'studio_id'  => 'required|is_natural_no_zero',
            'tanggal'    => 'required|valid_date',
            'jamMulai'   => 'required',
            'jamAkhir'   => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $jamMulaiInput = $this->request->getPost('jamMulai') . ':00';
        $jamAkhirInput = $this->request->getPost('jamAkhir') . ':00';

        $jamMulai = strtotime($jamMulaiInput);
        $jamAkhir = strtotime($jamAkhirInput);

        if ($jamAkhir <= $jamMulai) {
            return redirect()->back()->withInput()->with('errors', [
                'jamAkhir' => 'Jam selesai harus lebih besar dari jam mulai.'
            ]);
        }

        $penyewaanModel = new PenyewaanModel();
        $conflict = $penyewaanModel
            ->where('studio_id', $this->request->getPost('studio_id'))
            ->where('tanggal', $this->request->getPost('tanggal'))
            ->where('jam_mulai <', $jamAkhirInput)
            ->where('jam_selesai >', $jamMulaiInput)
            ->first();

        if ($conflict) {
            return redirect()->back()->withInput()->with('errors', [
                'jamMulai' => 'Waktu sudah dibooking, pilih waktu lain.'
            ]);
        }

        $penyewaanModel->save([
            'nama'        => $this->request->getPost('nama'),
            'no_telp'     => $this->request->getPost('telepon'),
            'studio_id'   => $this->request->getPost('studio_id'),
            'tanggal'     => $this->request->getPost('tanggal'),
            'jam_mulai'   => $jamMulaiInput,
            'jam_selesai' => $jamAkhirInput,
            'status'      => 'request'
        ]);

        return redirect()->to('/pemesanan')->with('success', 'Pemesanan berhasil dikirim! Kami akan menghubungi Anda melalui WhatsApp.');
    }
}
