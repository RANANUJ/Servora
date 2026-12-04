<?php

// Load application bootstrap
require_once __DIR__ . '/../app/core/bootstrap.php';

// Enable error reporting during development
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

// Create Router instance
$router = new Router();

// Load website routes
require_once APP_ROOT . '/routes/web.php';

// Execute the requested route
$router->dispatch();