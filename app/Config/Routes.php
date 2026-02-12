<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ====================
// DEFAULT
// ====================
$routes->get('/', 'Home::index');

// ====================
// AUTH - LOGIN TERPISAH
// ====================
$routes->get('/login/admin', 'Auth\AdminLogin::index');
$routes->post('/login/admin', 'Auth\AdminLogin::process');
$routes->get('/login/siswa', 'Auth\SiswaLogin::index');
$routes->post('/login/siswa', 'Auth\SiswaLogin::process');


$routes->get('/logout', 'Auth\AdminLogin::logout');

// ====================
// ADMIN AREA
// ====================
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {

    $routes->get('dashboard', 'Admin\Dashboard::index');



    // CRUD ALAT
    $routes->get('alat', 'Admin\Alat::index');
    $routes->get('alat/create', 'Admin\Alat::create');
    $routes->post('alat/store', 'Admin\Alat::store');
    $routes->get('alat/edit/(:num)', 'Admin\Alat::edit/$1');
    $routes->post('alat/update/(:num)', 'Admin\Alat::update/$1');
    $routes->get('alat/delete/(:num)', 'Admin\Alat::delete/$1');

    // CRUD SISWA
    $routes->get('siswa', 'Admin\Siswa::index');
    $routes->get('siswa/create', 'Admin\Siswa::create');
    $routes->post('siswa/store', 'Admin\Siswa::store');
    $routes->get('siswa/edit/(:num)', 'Admin\Siswa::edit/$1');
    $routes->post('siswa/update/(:num)', 'Admin\Siswa::update/$1');
    $routes->get('siswa/delete/(:num)', 'Admin\Siswa::delete/$1');
    $routes->get('siswa/import', 'Admin\Siswa::importPage');
    $routes->post('siswa/import', 'Admin\Siswa::import');
    $routes->get('siswa/export', 'Admin\Siswa::export');
    $routes->get('siswa/download-template', 'Admin\Siswa::downloadTemplate');

        //KELOLA PEMINJAMAN
    $routes->get('peminjaman', 'Admin\Peminjaman::index');
    $routes->get('peminjaman/acc/(:num)', 'Admin\Peminjaman::acc/$1');
    $routes->get('peminjaman/tolak/(:num)', 'Admin\Peminjaman::tolak/$1');
    $routes->get('peminjaman/kembali/(:num)', 'Admin\Peminjaman::kembali/$1');
    $routes->get('peminjaman/laporan', 'Admin\Peminjaman::laporan');
    $routes->get('peminjaman/exportPdf', 'Admin\Peminjaman::exportPdf');
    $routes->get('peminjaman/exportExcel', 'Admin\Peminjaman::exportExcel');

    $routes->get('log-aktivitas', 'Admin\LogAktivitas::index');
    $routes->get('siswa/laporan', 'Admin\Siswa::laporan');
    $routes->get('siswa/laporan/pdf', 'Admin\Siswa::laporanPdf');

});

// ====================
// SISWA AREA
// ====================
$routes->get('/login-siswa', 'Auth\SiswaLogin::index');
$routes->post('/login-siswa', 'Auth\SiswaLogin::login');
$routes->get('/logout-siswa', 'Auth\SiswaLogin::logout');


$routes->get('/dashboard-siswa', 'DashboardSiswa::index', ['filter' => 'authSiswa']);

$routes->group('siswa', ['filter' => 'authSiswa'], function($routes) {

    $routes->get('peminjaman', 'Siswa\Peminjaman::index');

    // HALAMAN DAFTAR ALAT
    $routes->get('alat', 'Siswa\Alat::index');

    // DETAIL ALAT
    $routes->get('alat/(:num)', 'Siswa\Alat::detail/$1');

    // PROSES PENGAJUAN PINJAM
    $routes->post('pinjam', 'Siswa\Peminjaman::store');

    $routes->get('riwayat', 'Siswa\Peminjaman::riwayat');

   $routes->get('profil', 'siswa\Siswa::index');   // /siswa
$routes->get('update-profil', 'siswa\Siswa::profil');          // halaman form edit profil
$routes->post('update-profil', 'siswa\Siswa::updateProfil');  

    $routes->post('ganti-password', 'siswa\Siswa::gantiPassword');


});



 
