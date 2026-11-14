<?php

require_once 'autoloader.php';
require_once 'config/config.php';
require_once 'includes/helpers.php';

use Controllers\HomeController;
use Controllers\RecipeController;
use Controllers\AuthController;
use Controllers\ProfileController;
use Controllers\PlannerController;
use Controllers\ShoppingController;
use Controllers\AdminController;

$requestUrl = $_GET['url'] ?? '';
$urlParts = explode('/', trim($requestUrl, '/'));

$routes = [
    ''                 => ['controller' => HomeController::class,    'action' => 'index'],
    'recipe'           => ['controller' => RecipeController::class,  'action' => 'show'],
    'recipe-random'    => ['controller' => RecipeController::class,  'action' => 'random'],
    'recipe-new'       => ['controller' => RecipeController::class,  'action' => 'create'],
    'recipe-edit'      => ['controller' => RecipeController::class,  'action' => 'edit'],
    'recipe-delete'    => ['controller' => RecipeController::class,  'action' => 'delete'],
    'favorite'         => ['controller' => RecipeController::class,  'action' => 'toggleFavorite'],
    'comment-delete'   => ['controller' => RecipeController::class,  'action' => 'deleteComment'],
    'login'            => ['controller' => AuthController::class,    'action' => 'login'],
    'logout'           => ['controller' => AuthController::class,    'action' => 'logout'],
    'register'         => ['controller' => AuthController::class,    'action' => 'register'],
    'profile'          => ['controller' => ProfileController::class, 'action' => 'index'],
    'favorites'        => ['controller' => ProfileController::class, 'action' => 'favorites'],
    'planner'          => ['controller' => PlannerController::class, 'action' => 'index'],
    'shopping'         => ['controller' => ShoppingController::class,'action' => 'index'],
    'shopping-check'   => ['controller' => ShoppingController::class,'action' => 'check'],
    'admin'            => ['controller' => AdminController::class,   'action' => 'index'],
    'admin-users'      => ['controller' => AdminController::class,   'action' => 'users'],
    'admin-recipes'    => ['controller' => AdminController::class,   'action' => 'recipes'],
    'admin-categories' => ['controller' => AdminController::class,   'action' => 'categories'],
    'admin-comments'   => ['controller' => AdminController::class,   'action' => 'comments'],
];

$route = $urlParts[0] ?? '';

if (array_key_exists($route, $routes)) {
    $controller = $routes[$route]['controller'];
    $action = $routes[$route]['action'];
    $controller = new $controller();
    $args = isset($urlParts[1]) && is_numeric($urlParts[1]) ? [(int)$urlParts[1]] : [];
    $controller->$action(...$args);
} else {
    http_response_code(404);
    echo '404 Page Not Found';
}
