<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth routes
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';

// Admin routes
$route['admin/dashboard'] = 'admin/dashboard';
$route['admin/petugas'] = 'admin/petugas';
$route['admin/tambah_petugas'] = 'admin/tambah_petugas';
$route['admin/edit_petugas/(:num)'] = 'admin/edit_petugas/$1';
$route['admin/hapus_petugas/(:num)'] = 'admin/hapus_petugas/$1';

// Petugas routes
$route['petugas/dashboard'] = 'petugas/dashboard';
$route['petugas/parkir_masuk'] = 'petugas/parkir_masuk';
$route['petugas/simpan_masuk'] = 'petugas/simpan_masuk';
$route['petugas/parkir_keluar/(:num)'] = 'petugas/parkir_keluar/$1';
$route['petugas/simpan_keluar/(:num)'] = 'petugas/simpan_keluar/$1';

// Tempat Parkir (sederhana)
$route['admin/tempat_parkir'] = 'admin/tempat_parkir';
$route['admin/tambah_tempat_parkir'] = 'admin/tambah_tempat_parkir';
$route['admin/edit_tempat_parkir'] = 'admin/edit_tempat_parkir';
$route['admin/edit_tempat_parkir/(:num)'] = 'admin/edit_tempat_parkir/$1';