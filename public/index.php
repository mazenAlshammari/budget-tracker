<?php
// Front controller: every request comes here and is routed to a controller (MVC)
session_start();

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../core/Database.php';
require __DIR__ . '/../core/helpers.php';
require __DIR__ . '/../models/User.php';
require __DIR__ . '/../models/Expense.php';
require __DIR__ . '/../controllers/AuthController.php';
require __DIR__ . '/../controllers/ExpenseController.php';

$action = $_GET['action'] ?? (current_user_id() ? 'expenses' : 'login');
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

// route => [controller, GET method, POST method]
$routes = [
    'login'    => ['AuthController', 'showLogin', 'login'],
    'register' => ['AuthController', 'showRegister', 'register'],
    'logout'   => ['AuthController', 'logout', null],
    'expenses' => ['ExpenseController', 'index', null],
    'create'   => ['ExpenseController', 'create', null],
    'store'    => ['ExpenseController', null, 'store'],
    'edit'     => ['ExpenseController', 'edit', null],
    'update'   => ['ExpenseController', null, 'update'],
    'delete'   => ['ExpenseController', null, 'delete'],
];

if (!isset($routes[$action])) {
    http_response_code(404);
    exit('Page not found');
}

[$controller, $getMethod, $postMethod] = $routes[$action];
$method = $isPost ? $postMethod : $getMethod;
if ($method === null) {
    http_response_code(405);
    exit('Method not allowed');
}

try {
    (new $controller())->$method();
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Database error. Check that MySQL is running and database/schema.sql was imported.');
}
