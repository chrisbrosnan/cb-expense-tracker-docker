<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Services\CategoryService;

class CategoryController
{
    private CategoryService $service;
    
    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request, Response $response): Response
    {
        $categories = $this->service->getAll();
        $response->getBody()->write(json_encode($categories));
        return $response->withHeader('Content-Type', 'application/json');
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $category = $this->service->getById((int)$args['id']);
        if ($category) {
            $response->getBody()->write(json_encode($category));
            return $response->withHeader('Content-Type', 'application/json');
        } else {
            $response->getBody()->write(json_encode(['error' => 'Category not found']));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }
    }

    public function store(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $category = $this->service->create($data['name']);
        $response->getBody()->write(json_encode([
            'category' => $category
        ]));
        return $response->withHeader('Content-Type', 'application/json');
    }
}