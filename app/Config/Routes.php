<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// Página de inicio → Home principal
$routes->get('/', 'Home::index');

// Login y registro
$routes->match(['get', 'post'], 'login', 'Auth::login');
$routes->match(['get', 'post'], 'register', 'Auth::register');
$routes->get('logout', 'Auth::logout');

// Recuperación de contraseña
$routes->match(['get', 'post'], 'forgot-password', 'Auth::forgotPassword');
$routes->match(['get', 'post'], 'reset-password/(:any)', 'Auth::resetPassword/$1');


// Dashboard y perfil
$routes->get('dashboard', 'Home::index');
$routes->get('profile', 'Home::profile');
$routes->match(['get','post'], 'edit-profile', 'Home::editProfile');

// Tareas
$routes->get('tasks', 'Tasks::index');
$routes->match(['get','post'], 'tasks/create', 'Tasks::create');
$routes->match(['get','post'], 'tasks/edit/(:num)', 'Tasks::edit/$1');
$routes->get('tasks/delete/(:num)', 'Tasks::delete/$1');

// Usuarios
$routes->get('users', 'Users::index');
$routes->match(['get','post'], 'users/create', 'Users::create');
$routes->match(['get','post'], 'users/edit/(:num)', 'Users::edit/$1');
$routes->get('users/delete/(:num)', 'Users::delete/$1');

$routes->match(['get', 'post'], 'forgot-password', 'Auth::forgotPassword');

// Rutas adicionales
$routes->get('saludo', 'Home::saludo');

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}