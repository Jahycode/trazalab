<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->addRedirect('/', 'etapas');
$routes->get('etapas', 'Etapas::index');
