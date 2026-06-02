<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StudioModel;

class EditStudio extends BaseController
{
    public function index($id)
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $studioModel = new StudioModel();
        $studio = $studioModel->find($id);

        if (!$studio) {
            return redirect()->to('/admin/manajemen_studio')->with('error', 'Studio tidak ditemukan.');
        }

        return view('admin/edit_studio', ['studio' => $studio]);
    }

    public function update($id)
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $studioModel = new StudioModel();
        $studio = $studioModel->find($id);

        if (!$studio) {
            return redirect()->to('/admin/manajemen_studio')->with('error', 'Studio tidak ditemukan.');
        }

        $data = [
            'nama_studio' => $this->request->getPost('nama_studio'),
            'harga'       => str_replace('.', '', $this->request->getPost('harga')),
            'spesifikasi' => $this->request->getPost('spesifikasi'),
            'status'      => $this->request->getPost('status'),
        ];

        for ($i = 1; $i <= 3; $i++) {
            $file = $this->request->getFile("gambar$i");
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move('uploads/studio', $newName);
                $data["gambar$i"] = 'uploads/studio/' . $newName;
                if (!empty($studio["gambar$i"]) && file_exists('uploads/studio/' . $studio["gambar$i"])) {
                    unlink('uploads/studio/' . $studio["gambar$i"]);
                }
            }
        }

        $studioModel->update($id, $data);

        return redirect()->to('/admin/manajemen_studio')->with('success', 'Studio berhasil diperbarui.');
    }
}
