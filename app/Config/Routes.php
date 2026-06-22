<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('student', 'StudentController::index');

$routes->post('student', 'StudentController::create');

$routes->delete('student/(:num)', 'StudentController::delete/$1');

$routes->put('student/(:num)', 'StudentController::update/$1');
