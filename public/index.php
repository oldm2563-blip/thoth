<?php
require '../vendor/autoload.php';
session_start();
use app\controllers\StudentController;
use app\controllers\Auth;

use app\core\Router;
$router = new Router();
$routes = [
        'GET /' => [StudentController::class , "Main"],
        'GET /login' => [StudentController::class , "LoginForm"],
        'POST /login' => [Auth::class , "Autherication"],
        'GET /register' => [StudentController::class , "register"],
        'POST /register' => [StudentController::class , "add"],
        'GET /enroll' => [StudentController::class , "enroll"],
        'GET /logout' => [StudentController::class , "logout"]
    ];

$router->route($routes);
