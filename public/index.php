<?php
/**
 * Front Controller - Single Entry Point
 * All requests are routed through this file
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base paths
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('VIEW_PATH', APP_PATH . '/views');

// Load configuration and core functions
require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/includes/auth.php';
require_once APP_PATH . '/includes/router.php';

// Start session
startSession();

// Get the request URI and method
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Remove query string from URI
$uri = parse_url($requestUri, PHP_URL_PATH);

// Remove trailing slash (except for root)
$uri = $uri !== '/' ? rtrim($uri, '/') : $uri;

// Define routes
$router = new Router();

// Public routes
$router->get('/', 'HomeController@index');
$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@registerForm');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');

// Newsletter routes
$router->post('/newsletter/subscribe', 'NewsletterController@subscribe');
$router->get('/newsletter/unsubscribe', 'NewsletterController@unsubscribe');

// Protected routes (require login)
$router->get('/dashboard', 'DashboardController@index');
$router->post('/dashboard/profile', 'DashboardController@updateProfile');
$router->post('/dashboard/password', 'DashboardController@updatePassword');

// Admin routes
$router->get('/admin', 'AdminController@index');
$router->get('/admin/users', 'AdminController@users');
$router->post('/admin/users/delete', 'AdminController@deleteUser');
$router->post('/admin/users/toggle', 'AdminController@toggleUserStatus');
$router->post('/admin/users/role', 'AdminController@changeRole');
$router->post('/admin/users/password', 'AdminController@resetPassword');

// Dispatch the request
$router->dispatch($uri, $requestMethod);
