<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Portfolio::index'); // CodeIgniter default welcome page.
$routes->group('portfolio', static function (RouteCollection $routes): void {
    $routes->get('/', 'Portfolio::index');
    $routes->get('projects', 'Portfolio::projects');
    $routes->get('contact', 'Portfolio::contact');
    $routes->post('contact', 'Portfolio::contactSubmit');
    $routes->get('our-school', 'Portfolio::school');
    $routes->get('developer-info', 'Portfolio::developerInfo');
    $routes->get('member/(:segment)', 'Portfolio::member/$1');
});
