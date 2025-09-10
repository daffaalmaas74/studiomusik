<?php

namespace App\Controllers;
use App\Models\StudioModel;

class Home extends BaseController
{
    public function index()
    {
        $studioModel = new StudioModel();
        $studio = $studioModel
        ->where('status', 'aktif')
        ->where('status_terhapus', 'no')
        ->findAll();

        return view('home', ['studio' => $studio]);
    }
}
