<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'AuthController::login');

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::logar');

$routes->get('/register', 'AuthController::cadastro');
$routes->post('/register', 'AuthController::registrar');

$routes->get('/logout', 'AuthController::logout');

$routes->get('/pets', 'PetController::index');

$routes->get('/pets/create', 'PetController::create');
$routes->post('/pets/store', 'PetController::store');

$routes->get('/pets/edit/(:num)', 'PetController::edit/$1');
$routes->post('/pets/update/(:num)', 'PetController::update/$1');
$routes->get('/pets/delete/(:num)', 'PetController::delete/$1');