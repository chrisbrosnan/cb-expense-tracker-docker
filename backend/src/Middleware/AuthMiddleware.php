<?php

namespace App\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Response;
use PDO;

class AuthMiddleware
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function __invoke(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        // Skip OPTIONS requests for CORS preflight
        if ($request->getMethod() === 'OPTIONS') {
            return new \Slim\Psr7\Response(200);
        }

        // Get Authorization header
        $authHeader = $request->getHeaderLine('Authorization');
        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            return $this->unauthorized('Authorization header missing or malformed');
        }

        $token = substr($authHeader, 7);

        // Check token in your table
        $stmt = $this->db->prepare("
            SELECT u.*
            FROM sessions t
            JOIN users u ON u.id = t.user_id
            WHERE t.token = :token
            AND t.session_expiry > :now
        ");
        $stmt->execute(['token' => $token, 'now' => time()]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return $this->unauthorized('Invalid or expired token');
        }

        // Attach user to request for downstream controllers
        $request = $request->withAttribute('user', $user);

        return $handler->handle($request);
    }

    private function unauthorized(string $message = 'Unauthorized'): ResponseInterface
    {
        $response = new Response();
        $response->getBody()->write(json_encode([
            'error' => $message
        ]));

        return $response
            ->withStatus(401)
            ->withHeader('Content-Type', 'application/json')
            ->withHeader('Access-Control-Allow-Origin', 'http://localhost:3000')
            ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization')
            ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
            ->withHeader('Access-Control-Allow-Credentials', 'true');
    }

}
