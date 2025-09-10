<?php

namespace App\Controllers;
use App\Models\StudioModel;

class Studio extends BaseController
{
    public function index()
    {
        $studioModel = new StudioModel();
        $data['studio'] = $studioModel
        ->where('status', 'aktif')
        ->where('status_terhapus', 'no')
        ->findAll();

        return view('studio', $data); // View: app/Views/studio.php
    }
}
