<?php

use Slim\Factory\AppFactory;
use App\Middleware\CorsMiddleware;

require __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();

$app->add(new CorsMiddleware());
$app->addBodyParsingMiddleware(); // ← MUST be before routes

(require __DIR__ . '/../routes/api.php')($app);

$app->addErrorMiddleware(true, true, true);
$app->run();