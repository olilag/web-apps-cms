<?php

use App\Controllers\ArticleController;
use App\Controllers\ArticleEditController;
use App\Controllers\ArticlesController;
use App\Controllers\LikesController;
use App\Core\Router;

require_once __DIR__ . '/../vendor/autoload.php';

$router = new Router();
$router->register(ArticlesController::class);
$router->register(ArticleController::class);
$router->register(ArticleEditController::class);
$router->register(LikesController::class);

$router->run();
