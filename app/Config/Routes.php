<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ========================================
// Dashboard
// ========================================
$routes->get('/', 'Beranda::index', ['filter' => 'auth']);


// ========================================
// Master Pegawai
// ========================================
$routes->group('apps-master-pegawai', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'AppsMasterPegawai::index');
    $routes->get('export', 'AppsMasterPegawai::export');
    $routes->post('nonaktifkan', 'AppsMasterPegawai::nonaktifkan');
    $routes->post('aktifkan', 'AppsMasterPegawai::aktifkan');
});


// ========================================
// Log Surat Tugas
// ========================================
$routes->group('log-surat-tugas', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'LogSuratTugas::index');
    $routes->get('search', 'LogSuratTugas::search');
    $routes->get('export', 'LogSuratTugas::export');
    $routes->post('store', 'LogSuratTugas::store');
    $routes->post('update/(:num)', 'LogSuratTugas::update/$1');
    $routes->delete('delete/(:num)', 'LogSuratTugas::delete/$1');
});


// ========================================
// Log Surat Cuti
// ========================================
$routes->group('log-surat-cuti', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'LogSuratCuti::index');
    $routes->get('search', 'LogSuratCuti::search');
    $routes->get('export', 'LogSuratCuti::export');
    $routes->get('get-sisa-cuti', 'LogSuratCuti::getSisaCuti');
    $routes->post('store', 'LogSuratCuti::store');
    $routes->post('update', 'LogSuratCuti::update');
    $routes->delete('delete/(:num)', 'LogSuratCuti::delete/$1');
});


// ========================================
// Log PPK
// ========================================
$routes->group('log-ppk', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'LogPpk::index');
    $routes->get('search', 'LogPpk::search');
    $routes->get('export', 'LogPpk::export');
    $routes->post('store', 'LogPpk::store');
    $routes->post('update', 'LogPpk::update');
    $routes->delete('delete/(:num)', 'LogPpk::delete/$1');
});


// ========================================
// Presensi Pegawai
// ========================================
$routes->group('presensi-pegawai', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'PresensiPegawai::index');
    $routes->get('search', 'PresensiPegawai::search');
});


// ========================================
// Auth Web
// ========================================
$routes->get('/login', 'Users::index');
$routes->post('/login', 'Users::loginProcess');
$routes->get('/logout', 'Users::logout');


// ========================================
// API Routes
// ========================================
$routes->group('api', function($routes) {

    // Public (tanpa token)
    $routes->post('login', 'Auth::login');
    $routes->get('check-nip/(:segment)', 'Auth::checkNip/$1');
    $routes->post('register', 'Auth::register');

    // Protected (butuh token)
    $routes->post('upload-foto', 'Auth::uploadFoto');
    $routes->get('profile', 'Auth::profile');
    $routes->post('ubah-password', 'Auth::ubahPassword');

    $routes->post('absen-masuk', 'PresensiApi::absenMasuk');
    $routes->post('absen-pulang', 'PresensiApi::absenPulang');
    $routes->get('riwayat-absensi', 'PresensiApi::riwayatAbsensi');
});