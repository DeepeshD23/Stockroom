<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->post('logout', 'Auth::logout', ['filter' => 'access']);
$routes->get('account', 'Auth::account', ['filter' => 'access']);
$routes->post('account', 'Auth::password', ['filter' => 'access']);
$routes->get('/', 'Inventory::dashboard', ['filter' => 'access']);
$routes->get('products', 'Inventory::products', ['filter' => 'access:view']);
$routes->post('products', 'Inventory::create', ['filter' => 'access:create']);
$routes->post('products/(:num)', 'Inventory::edit/$1', ['filter' => 'access:edit']);
$routes->post('products/(:num)/archive', 'Inventory::archive/$1', ['filter' => 'access:archive']);
$routes->post('stock/in', 'Inventory::receive', ['filter' => 'access:receive']);
$routes->post('stock/out', 'Inventory::issue', ['filter' => 'access:issue']);
$routes->get('movements', 'Inventory::movements', ['filter' => 'access:history']);

$routes->group('admin', ['filter' => 'access:superadmin'], static function (RouteCollection $routes) {
    $routes->get('roles', 'Administration::roles');
    $routes->post('roles', 'Administration::saveRole');
    $routes->post('roles/(:num)', 'Administration::saveRole/$1');
    $routes->post('roles/(:num)/delete', 'Administration::deleteRole/$1');
    $routes->get('users', 'Administration::users');
    $routes->post('users', 'Administration::saveUser');
    $routes->post('users/(:num)', 'Administration::saveUser/$1');
});
