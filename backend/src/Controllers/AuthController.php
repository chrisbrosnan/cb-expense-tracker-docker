<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Services\AuthService;

class AuthController
{
    private AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $email = $data['email'];
        $password = $data['password'];
        $username = $data['username'];
        $name = $data['name'];

        if (!$email || !$password || !$username || !$name) {
            $response->getBody()->write(json_encode([
                'error' => 'Email, password, username and name required'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        try {
            $user = $this->authService->register($email, $password, $username, $name);
            $response->getBody()->write(json_encode([
                'message' => 'User registered successfully',
                'user' => $user
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'error' => $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }

    public function login(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        $user = $this->authService->login($email, $password);

        if (!$user) {
            $response->getBody()->write(json_encode([
                'error' => 'Invalid email or password'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
        }

        $response->getBody()->write(json_encode([
            'message' => 'Login successful',
            'user' => $user
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function checkToken(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $token = $data['token'] ?? '';

        $isValid = $this->authService->isTokenValid($token);

        if ($isValid) {
            $response->getBody()->write(json_encode([
                'message' => 'Token is valid'
            ]));
            return $response->withHeader('Content-Type', 'application/json');
        } else {
            $response->getBody()->write(json_encode([
                'error' => 'Invalid or expired token'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
        }
    }

    public function getUserData(Request $request, Response $response): Response
    {
        $token = $request->getHeaderLine('Authorization');
        if (strpos($token, 'Bearer ') === 0) {
            $token = substr($token, 7);
        } else {
            $response->getBody()->write(json_encode([
                'error' => 'Authorization header missing or malformed'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
        }

        $isValid = $this->authService->isTokenValid($token);

        if ($isValid) {
            // Fetch user data associated with the token
            $userData = $this->authService->getUserByToken($token);
            $response->getBody()->write(json_encode([
                'user' => $userData
            ]));
            return $response->withHeader('Content-Type', 'application/json');
        } else {
            $response->getBody()->write(json_encode([
                'error' => 'Invalid or expired token'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
        }
    }
}
