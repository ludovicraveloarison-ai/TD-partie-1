<?php
declare(strict_types=1);

use app\controllers\HomeController;
use app\controllers\ProductController;

Flight::route('GET /', [HomeController::class, 'index']);
Flight::route('GET /products', [ProductController::class, 'list']);
Flight::route('GET /product/@id', [ProductController::class, 'show']);
