<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);

$routes->get('/', 'Home::index');
$routes->get('tentang', 'Home::about');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('karcis', 'Karcis::index');
    $routes->get('laporan', 'Karcis::report');
    $routes->get('laporan/export', 'Karcis::exportReport');
    $routes->get('karcis/tambah', 'Karcis::new');
    $routes->post('karcis', 'Karcis::create');
    $routes->get('karcis/(:num)', 'Karcis::show/$1');
    $routes->get('karcis/struk/(:num)', 'Karcis::receipt/$1');
    $routes->get('karcis/edit/(:num)', 'Karcis::edit/$1');
    $routes->post('karcis/update/(:num)', 'Karcis::update/$1');
    $routes->post('karcis/keluar/(:num)', 'Karcis::checkout/$1');
    $routes->post('karcis/hapus/(:num)', 'Karcis::delete/$1', ['filter' => 'admin']);
});
