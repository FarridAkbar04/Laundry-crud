<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

$routes->get('/layanan', 'LayananController::index');
$routes->post('/layanan/simpan', 'LayananController::simpan');
$routes->post('/layanan/ubah/(:num)', 'LayananController::ubah/$1');
$routes->get('/layanan/hapus/(:num)', 'LayananController::hapus/$1');