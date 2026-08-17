<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Login::index');
$routes->post('login/autenticar', 'Login::autenticar');
$routes->get('/', 'Login::index');
$routes->post('login/autenticar', 'Login::autenticar');
$routes->get('login/registro', 'Login::registro');
$routes->post('login/registrarCliente', 'Login::registrarCliente');
$routes->get('login/salir', 'Login::salir');

$routes->get('productos', 'Productos::index');
$routes->get('productos/crear', 'Productos::crear');
$routes->post('productos/guardar', 'Productos::guardar');
$routes->get('productos/editar/(:num)', 'Productos::editar/$1');
$routes->post('productos/actualizar', 'Productos::actualizar');
$routes->get('productos/eliminar/(:num)', 'Productos::eliminar/$1');

$routes->get('catalogo', 'Catalogo::index');
$routes->get('catalogo', 'Catalogo::index');

// Rutas del Carrito y Compra
$routes->get('carrito', 'Carrito::index');
$routes->get('carrito/agregar/(:num)', 'Carrito::agregar/$1');
$routes->get('carrito/eliminar/(:num)', 'Carrito::eliminar/$1');
$routes->get('carrito/finalizar', 'Carrito::finalizar');
$routes->get('carrito/resumen/(:num)', 'Carrito::resumen/$1');
