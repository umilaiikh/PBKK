<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public
$routes->get('/', 'Home::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// Auth
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout');

// Customer
$routes->group('customer', ['filter' => 'auth'], static function ($routes) {
    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('bookings/(:segment)/pay', 'BookingController::pay/$1');
    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)', 'ETicketController::show/$1');
});

// Admin + Organizer
$routes->group('admin', ['filter' => 'role:admin,organizer'], static function ($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('events', 'AdminController::events');
    $routes->get('events/new', 'AdminController::eventForm');
    $routes->get('events/(:num)/edit', 'AdminController::eventForm/$1');
    $routes->post('events/save', 'AdminController::eventSave');
    $routes->post('events/(:num)/archive', 'AdminController::eventArchive/$1');
    $routes->get('events/(:num)/tickets', 'AdminController::tickets/$1');
    $routes->post('events/(:num)/tickets', 'AdminController::ticketSave/$1');
    $routes->post('events/(:num)/officers', 'AdminController::officerAssign/$1');
    $routes->post('tickets/(:num)/toggle', 'AdminController::ticketToggle/$1');
    $routes->get('bookings', 'AdminController::bookings');
    $routes->post('bookings/(:num)/verify', 'AdminController::verify/$1');
    $routes->get('reports', 'AdminController::reports');
    $routes->get('reports/csv', 'AdminController::reportCsv');
});

// Admin only
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('users', 'AdminController::users');
    $routes->post('users/(:num)/toggle', 'AdminController::userToggle/$1');
});

// Officer (admin/organizer juga boleh)
$routes->group('officer', ['filter' => 'role:officer,admin,organizer'], static function ($routes) {
    $routes->get('checkin', 'OfficerController::index');
    $routes->post('checkin/scan', 'OfficerController::scan');
});

// Webhook payment gateway (tanpa sesi, verifikasi signature)
$routes->post('webhooks/payment', 'PaymentController::webhook');
