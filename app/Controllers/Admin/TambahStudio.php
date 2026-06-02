<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StudioModel;

class TambahStudio extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        return view('admin/tambah_studio');
    }

    public function process()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $studioModel = new StudioModel();

        $data = [
            'nama_studio' => $this->request->getPost('nama_studio'),
            'harga' => str_replace('.', '', $this->request->getPost('harga')),
            'spesifikasi' => $this->request->getPost('spesifikasi'),
            'status' => $this->request->getPost('status')
        ];

        // Handle gambar upload
        for ($i = 1; $i <= 3; $i++) {
            $gambar = $this->request->getFile("gambar$i");
            if ($gambar && $gambar->isValid()) {
                $namaFile = $gambar->getRandomName();
                $gambar->move('uploads/studio', $namaFile);
                $data["gambar$i"] = "uploads/studio/" . $namaFile;
            }
        }

        $studioModel->insert($data);

        return redirect()->to('/admin/tambah_studio')->with('success', 'Studio berhasil ditambahkan.');
    }
}
