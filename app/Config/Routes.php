<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->addRedirect('/', 'etapas');

// Páginas abiertas: las únicas que se ven sin haber ingresado.
$routes->get('ingreso', 'Acceso::index');
$routes->post('ingreso', 'Acceso::entrar');
$routes->get('recuperar', 'Recuperacion::index');
$routes->post('recuperar', 'Recuperacion::pedir');
$routes->get('recuperar/(:alphanum)', 'Recuperacion::elegir/$1');
$routes->post('recuperar/(:alphanum)', 'Recuperacion::cambiar/$1');

// Todo lo demás pasa primero por el filtro "sesion".
$routes->group('', ['filter' => 'sesion'], static function ($routes) {
    $routes->get('etapas', 'Etapas::index');
    $routes->get('historia', 'Historia::index');
    $routes->post('salir', 'Acceso::salir');
});

// API: entrega datos en JSON y exige lo mismo que las páginas, haber ingresado.
$routes->group('api/v1', ['filter' => 'sesion', 'namespace' => 'App\Controllers\Api'], static function ($routes) {
    $routes->get('modems/(:segment)/historia', 'Modems::historia/$1');
});

// Administración: además de haber ingresado, hay que ser supervisor.
$routes->group('', ['filter' => ['sesion', 'perfil:supervisor']], static function ($routes) {
    $routes->get('usuarios', 'Usuarios::index');
    $routes->get('usuarios/nuevo', 'Usuarios::nuevo');
    $routes->post('usuarios', 'Usuarios::crear');
    $routes->get('usuarios/(:num)', 'Usuarios::editar/$1');
    $routes->post('usuarios/(:num)', 'Usuarios::actualizar/$1');
});
