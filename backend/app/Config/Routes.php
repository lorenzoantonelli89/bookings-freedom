<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// API Routes
$routes->get('api/bookings', 'Bookings::index');
$routes->post('api/bookings', 'Bookings::create'); 