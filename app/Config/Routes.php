<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


// PUBLIC
// ==================
$routes->get('/', 'Welcome::index');
$routes->get('review', 'Guest\ReviewGuestController::index'); 
$routes->get('produk', 'Guest\ProductGuestController::index');



// LOGIN
// ==================
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

$routes->get('unauthorized', function() {
    return "403 - Unauthorized Access. Anda tidak memiliki izin untuk mengakses halaman ini. logout dulu";
});



// ADMIN ONLY
// ==================
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {

    $routes->get('home', 'Admin\HomeAdminController::index');
    $routes->get('users', 'UserController::index');
    $routes->post('users/save', 'UserController::save');

    $routes->get('master-kategori', 'Admin\MasterKategoriAdminController::index');
    $routes->get('management-location', 'Admin\ManagementLocationController::index');
    $routes->get('master-tags', 'Admin\MasterTagAdminController::index');
    $routes->get('moderasi-review', 'Admin\ModerasiReviewAdminController::index');
    $routes->get('management-user', 'Admin\ManagementUserAdminController::index');
});


// ==================
// KONTRIBUTOR ONLY
// ==================
$routes->group('kontributor', ['filter' => 'auth:kontributor'], function($routes) {

    $routes->get('home', 'User\HomeUserController::index');
    $routes->get('jelajah', 'User\JelajahUserController::index');
    $routes->get('review', 'User\ReviewUserController::index');
    $routes->get('favorit', 'User\FavoritUserController::index');
});