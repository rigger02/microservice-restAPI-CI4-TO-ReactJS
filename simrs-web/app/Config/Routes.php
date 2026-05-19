<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');

$routes->get('/', 'AuthController::index', ['as' => 'halaman_login']);
$routes->post('/login', 'AuthController::login', ['as' => 'proses_login']);
$routes->get('/logout', 'AuthController::logout', ['as' => 'proses_logout']);

// Rute Pasien
$routes->get('/pasien', 'PasienController::index', ['as' => 'pasien_index']);
$routes->post('/store', 'PasienController::store', ['as' => 'pasien_simpan']);
$routes->get('/delete/(:num)', 'PasienController::delete/$1', ['as' => 'pasien_hapus']);


// API
$routes->get('/api/pasien', 'ApiController::pasien_api');
$routes->post('/api/store', 'ApiController::store_pasien_api');
