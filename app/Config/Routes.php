<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 *
 * CI4 routes map URLs to controller methods.
 * Format: $routes->get('url', 'ControllerName::methodName')
 */

// Main SQL editor page
$routes->get('/', 'Home::index');

// Query execution — POST only (AJAX)
$routes->post('query/execute', 'QueryController::execute');

// Query history page
$routes->get('history', 'QueryController::history');
