<?php
namespace App\Services;

use App\Database;
use PDO;

class AuthService
{
    private PDO $pdo;

    public function __construct(array $config)
    {
        $this->pdo = Database::getConnection($config);
    }

    public function register(string $email, string $password, string $username, string $name): array
    {
        // Check if email already exists
        $db_query = $this->pdo->prepare('SELECT id FROM users WHERE email = :email');
        $db_query->execute(['email' => $email]);
        if ($db_query->fetch()) {
            throw new \Exception('Email already registered');
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $db_query = $this->pdo->prepare('INSERT INTO users (email, password, username, name) VALUES (:email, :password, :username, :name)');
        $db_query->execute(['email' => $email, 'password' => $hashed, 'username' => $username, 'name' => $name]);

        return ['id' => (int)$this->pdo->lastInsertId(), 'email' => $email];
    }

    public function login(string $email, string $password): ?array
    {
        // Fetch user by email
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password'])) {
            return null;
        }

        // Generate a random token
        $token = bin2hex(random_bytes(32));
        $expiresAt = strtotime(date('Y-m-d H:i:s', time() + 3600)); // 1 hour expiry

        // Save token to tokens table
        $stmt = $this->pdo->prepare("
            INSERT INTO sessions (user_id, token, session_expiry)
            VALUES (:user_id, :token, :session_expiry)
        ");
        $stmt->execute([
            'user_id' => $user['id'],
            'token' => $token,
            'session_expiry' => $expiresAt,
        ]);

        // Return user data + token
        return [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'token' => $token,
        ];
    }

    public function isTokenValid(string $token): bool
    {
        $db_query = $this->pdo->prepare('SELECT * FROM sessions WHERE token = :token AND session_expiry > :now');
        $db_query->execute(['token' => $token, 'now' => time()]);
        $session = $db_query->fetch(PDO::FETCH_ASSOC);

        if ($session) {
            return true;
        } else {
            return false;
        }
        
    }

    public function getUserByToken(string $token): ?array
    {
        $db_query = $this->pdo->prepare('
            SELECT u.id, u.email, u.username, u.name 
            FROM users u
            JOIN sessions s ON u.id = s.user_id
            WHERE s.token = :token AND s.session_expiry > :now
        ');
        $db_query->execute(['token' => $token, 'now' => time()]);
        $user = $db_query->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }
    
}
