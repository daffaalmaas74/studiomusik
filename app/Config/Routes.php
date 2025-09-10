<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman frontend
$routes->get('/', 'Home::index');
$routes->get('studio', 'Studio::index');
$routes->get('jadwal', 'Jadwal::index');
$routes->get('pemesanan', 'Pemesanan::index');
$routes->post('pemesanan/proses', 'Pemesanan::proses');
$routes->get('kontak', 'Kontak::index');
$routes->post('/pemesanan/get-available-times', 'Pemesanan::getAvailableTimes');


$routes->group('admin', function ($routes) {
    // Auth
    $routes->get('register', 'Admin\Register::index');
    $routes->post('register/process', 'Admin\Register::process');
    $routes->get('login', 'Admin\Login::index');
    $routes->post('login/process', 'Admin\Login::process');
    $routes->get('logout', 'Admin\Login::logout');

    // Dashboard & studio
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('manajemen_studio', 'Admin\ManajemenStudio::index');
    $routes->get('manajemen_studio/hapus/(:num)', 'Admin\ManajemenStudio::hapus/$1');
    $routes->get('tambah_studio', 'Admin\TambahStudio::index');
    $routes->post('tambah_studio/process', 'Admin\TambahStudio::process');
    $routes->get('edit_studio/(:num)', 'Admin\EditStudio::index/$1');
    $routes->post('edit_studio/(:num)', 'Admin\EditStudio::update/$1');

    // Booking
    $routes->get('permintaan_booking', 'Admin\PermintaanBooking::index');
    $routes->get('booking/setujui/(:num)', 'Admin\PermintaanBooking::setujui/$1');
    $routes->get('booking/hapus/(:num)', 'Admin\PermintaanBooking::hapus/$1');

    // Penyewa
    $routes->get('list_penyewa', 'Admin\ListPenyewa::index');
    $routes->get('listpenyewa/hapus/(:num)', 'Admin\ListPenyewa::hapus/$1');

       $routes->get('profile', 'Admin\Profile::index');
    $routes->post('profile/update', 'Admin\Profile::update');
    $routes->get('jadwal_studio', 'Admin\JadwalStudio::index');


});

