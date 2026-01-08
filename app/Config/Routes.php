<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Voting::index');
$routes->post('/vote/submit', 'Voting::submit');
$routes->get('/admin', 'Voting::admin');