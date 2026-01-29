<?php
namespace App\Services;

use App\Database;
use PDO;

class CategoryService
{
    private PDO $pdo;

    public function __construct(array $config)
    {
        $this->pdo = Database::getConnection($config);
    }

    public function getAll(): array
    {
        $db_query = $this->pdo->query('SELECT * FROM expense_categories');
        return $db_query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $db_query = $this->pdo->prepare('SELECT * FROM expense_categories WHERE id = :id');
        $db_query->execute(['id' => $id]);
        $category = $db_query->fetch(PDO::FETCH_ASSOC);
        return $category ?: null;
    }

    public function create(string $name): array
    {
        $db_query = $this->pdo->prepare('INSERT INTO expense_categories (name) VALUES (:name)');
        $db_query->execute(['name' => $name]);
        return ['id' => (int)$this->pdo->lastInsertId(), 'name' => $name];
    }
}
