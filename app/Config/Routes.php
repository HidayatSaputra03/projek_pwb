<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Publik
$routes->get('/', 'Home::index');
$routes->get('produk/(:num)', 'Produk::detail/$1');

// Autentikasi
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->post('logout', 'Auth::logout');

// Harus login (filter: auth)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // CRUD iklan
    $routes->get('iklan-saya', 'Produk::mine');
    $routes->get('produk/baru', 'Produk::create');
    $routes->post('produk/simpan', 'Produk::store');
    $routes->get('produk/(:num)/edit', 'Produk::edit/$1');
    $routes->post('produk/(:num)/update', 'Produk::update/$1');
    $routes->post('produk/(:num)/hapus', 'Produk::delete/$1');

    // Inbox / chat
    $routes->get('inbox', 'Inbox::index');
    $routes->get('inbox/(:num)', 'Inbox::index/$1');
    $routes->post('inbox/(:num)/kirim', 'Inbox::send/$1');
    $routes->post('chat/mulai/(:num)', 'Inbox::start/$1');
});

// Khusus admin (filter: admin)
$routes->group('admin', ['filter' => 'admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('kategori', 'Kategori::index');
    $routes->get('kategori/(:num)/edit', 'Kategori::index/$1');
    $routes->post('kategori/simpan', 'Kategori::store');
    $routes->post('kategori/(:num)/update', 'Kategori::update/$1');
    $routes->post('kategori/(:num)/hapus', 'Kategori::delete/$1');

    $routes->get('users', 'Users::index');
    $routes->post('users/(:num)/hapus', 'Users::delete/$1');
});
