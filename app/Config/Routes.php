<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */


$routes->get('/', 'Home::index');
$routes->get('/toko', 'Toko::index');
$routes->get('/keranjang', 'Order::cart', ['filter' => 'auth']);
$routes->post('/keranjang/add', 'Order::add', ['filter' => 'auth']);
$routes->post('/keranjang/update', 'Order::updateCart', ['filter' => 'auth']);
$routes->get('/keranjang/remove/(:num)', 'Order::removeCart/$1', ['filter' => 'auth']);
$routes->post('/pesanan/checkout', 'Order::checkout', ['filter' => 'auth']);
$routes->post('/pesanan/cancel/(:num)', 'Order::cancel/$1', ['filter' => 'auth']);
$routes->get('/riwayat', 'Order::history', ['filter' => 'auth']);
$routes->get('/tentang', static fn () => view('tentang'));


$routes->get('/login', 'Auth::index');
$routes->post('/login/process', 'Auth::loginProcess');
$routes->get('/register', 'Auth::register');
$routes->post('/register/process', 'Auth::registerProcess');
$routes->get('/logout', 'Auth::logout');

$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('/admin/dashboard', 'AdminDashboard::index', ['filter' => 'admin']);
$routes->get('/admin/users', 'AdminDashboard::users', ['filter' => 'admin']);
$routes->get('/admin/reports', 'AdminDashboard::reports', ['filter' => 'admin']);
$routes->get('/admin/settings', 'Profil::index', ['filter' => 'admin']);
$routes->post('/admin/sellers/(:num)/approve', 'AdminDashboard::approveSeller/$1', ['filter' => 'admin']);
$routes->post('/admin/sellers/(:num)/reject', 'AdminDashboard::rejectSeller/$1', ['filter' => 'admin']);
$routes->get('/admin/products', 'Toko::adminProducts', ['filter' => 'admin']);
$routes->post('/admin/products/(:num)/approve', 'Toko::approveProduct/$1', ['filter' => 'admin']);
$routes->post('/admin/products/(:num)/reject', 'Toko::rejectProduct/$1', ['filter' => 'admin']);
$routes->get('/admin/toko', 'Toko::adminIndex', ['filter' => 'admin']);
$routes->get('/seller/pending', 'SellerDashboard::pending', ['filter' => 'auth']);
$routes->get('/seller/dashboard', 'SellerDashboard::index', ['filter' => 'auth']);
$routes->get('/seller/profile', 'SellerDashboard::profile', ['filter' => 'auth']);
$routes->post('/seller/profile', 'SellerDashboard::updateProfile', ['filter' => 'auth']);
$routes->post('/seller/profile/password', 'SellerDashboard::updatePassword', ['filter' => 'auth']);
$routes->get('/seller/orders', 'SellerDashboard::orders', ['filter' => 'auth']);
$routes->get('/seller/products', 'SellerDashboard::products', ['filter' => 'auth']);
$routes->get('/seller/products/new', 'SellerDashboard::newProduct', ['filter' => 'auth']);
$routes->get('/seller/products/(:num)/edit', 'SellerDashboard::editProduct/$1', ['filter' => 'auth']);
$routes->post('/seller/products', 'SellerDashboard::createProduct', ['filter' => 'auth']);
$routes->post('/seller/products/(:num)', 'SellerDashboard::updateProduct/$1', ['filter' => 'auth']);
$routes->post('/seller/products/(:num)/delete', 'SellerDashboard::deleteProduct/$1', ['filter' => 'auth']);
$routes->post('/seller/orders/(:num)/status', 'SellerDashboard::updateOrderStatus/$1', ['filter' => 'auth']);
$routes->get('/profil', 'Profil::index', ['filter' => 'auth']);
$routes->get('/profil', 'Profil::index', ['filter' => 'auth']);
$routes->post('/profil/update', 'Profil::update', ['filter' => 'auth']);
$routes->post('/profil/password', 'Profil::password', ['filter' => 'auth']);