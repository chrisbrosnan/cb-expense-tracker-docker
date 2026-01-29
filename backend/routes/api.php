<?php
use Slim\App;
use App\Controllers\CategoryController;
use App\Controllers\ExpenseController;
use App\Services\CategoryService;
use App\Services\ExpenseService;
use App\Middleware\CorsMiddleware;
use App\Middleware\AuthMiddleware;

$config = \App\Database::getConfig();

$categoryService = new \App\Services\CategoryService($config);
$expenseService = new ExpenseService($config);
$authService = new \App\Services\AuthService($config);
$categoryController = new CategoryController($categoryService);
$expenseController = new ExpenseController($expenseService);
$authController = new \App\Controllers\AuthController($authService);
$authMiddleware = new AuthMiddleware(\App\Database::getConnection());

return function (App $app) use (
    $authController,
    $categoryController,
    $expenseController,
    $authMiddleware
) {

    $app->group('/api', function ($group) use($authController) {
        $group->post('/auth/login', function ($req, $res) {
            $authService = new \App\Services\AuthService(\App\Database::getConfig());
            $controller = new \App\Controllers\AuthController($authService);
            return $controller->login($req, $res);
        });

        $group->post('/auth/register', function ($req, $res) {
            $authService = new \App\Services\AuthService(\App\Database::getConfig());
            $controller = new \App\Controllers\AuthController($authService);
            return $controller->register($req, $res);
        });
        
        $group->get('/user/data', function ($req, $res) use ($authController) {
            return $authController->getUserData($req, $res);
        });

        $group->post('/auth/check-token', function ($req, $res) use ($authController) {
            return $authController->checkToken($req, $res);
        });
        
    });

    $app->group('/api', function ($group) {

        $group->get('/categories', function ($req, $res) {
            $service = new \App\Services\CategoryService(\App\Database::getConfig());
            $controller = new \App\Controllers\CategoryController($service);
            return $controller->index($req, $res);
        });

        $group->post('/categories', function ($req, $res) {
            $service = new \App\Services\CategoryService(\App\Database::getConfig());
            $controller = new \App\Controllers\CategoryController($service);
            return $controller->store($req, $res);
        });

        $group->get('/expenses', function ($req, $res) {
            $user = $req->getAttribute('user');

            $service = new \App\Services\ExpenseService(\App\Database::getConfig());
            $expenses = $service->getAllByUserId((int)$user['id']);

            $res->getBody()->write(json_encode($expenses));
            return $res->withHeader('Content-Type', 'application/json');
        });

        $group->post('/expenses', function ($req, $res) {
            $service = new \App\Services\ExpenseService(\App\Database::getConfig());
            $controller = new \App\Controllers\ExpenseController($service);
            return $controller->store($req, $res);
        });

        $group->delete('/expenses/{id}', function ($req, $res, $args) {
            $service = new \App\Services\ExpenseService(\App\Database::getConfig());
            $controller = new \App\Controllers\ExpenseController($service);
            return $controller->delete($req, $res, $args);
        });
        
    })->add(new \App\Middleware\AuthMiddleware(\App\Database::getConnection()));
};
