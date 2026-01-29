<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Services\ExpenseService;

class ExpenseController
{
    private ExpenseService $service;
    
    public function __construct(ExpenseService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request, Response $response, array $args): Response
    {
        $user = $request->getAttribute('user');

        $expenses = $this->service->getAllByUserId((int)$user['id']);
        $response->getBody()->write(json_encode($expenses));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $expense = $this->service->getById((int)$args['id']);
        if ($expense) {
            $response->getBody()->write(json_encode($expense));
            return $response->withHeader('Content-Type', 'application/json');
        } else {
            $response->getBody()->write(json_encode(['error' => 'Expense not found']));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }
    }

    public function store(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $user = $request->getAttribute('user');

        if (!$data) {
            return $response
                ->withStatus(400)
                ->withHeader('Content-Type', 'application/json')
                ->withBody(
                    (new \Slim\Psr7\Stream(fopen('php://temp', 'r+')))
                        ->write(json_encode(['error' => 'Invalid JSON body']))
                );
        }

        foreach (['summary', 'category_id', 'amount', 'currency'] as $field) {
            if (!isset($data[$field])) {
                $response->getBody()->write(json_encode([
                    'error' => "Missing field: {$field}"
                ]));
                return $response->withStatus(400)->withHeader('Content-Type', 'application/json');
            }
        }

        if (!$user) {
            $response->getBody()->write(json_encode(['error' => 'User not found on request']));
            return $response->withStatus(401)->withHeader('Content-Type', 'application/json');
        }

        $expense = $this->service->create(
            $data['summary'],
            (int)$data['category_id'],
            (int)$user['id'],
            (float)$data['amount'],
            $data['currency']
        );

        $response->getBody()->write(json_encode(['expense' => $expense]));
        return $response->withHeader('Content-Type', 'application/json');
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        $deleted = $this->service->delete((int)$args['id']);
        if ($deleted) {
            $response->getBody()->write(json_encode(['message' => 'Expense deleted']));
            return $response->withHeader('Content-Type', 'application/json');
        } else {
            $response->getBody()->write(json_encode(['error' => 'Expense not found']));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }
    }
}