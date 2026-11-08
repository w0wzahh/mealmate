<?php

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
define('BASE_URL', rtrim($scriptDir, '/') . '/');
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'mealmate');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_NAME', 'MealMate');
define('UPLOAD_DIR', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads');
define('MAX_UPLOAD_BYTES', 3 * 1024 * 1024);
define('RECIPES_PER_PAGE', 9);

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
