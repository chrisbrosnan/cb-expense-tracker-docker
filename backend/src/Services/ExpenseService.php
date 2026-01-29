<?php
namespace App\Services;

use App\Database;
use PDO;

class ExpenseService
{
    private PDO $pdo;

    public function __construct(array $config)
    {
        $this->pdo = Database::getConnection($config);
    }

    public function getAll(): array
    {
        $db_query = $this->pdo->query('SELECT * FROM expenses');
        return $db_query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $db_query = $this->pdo->prepare('SELECT * FROM expenses WHERE id = :id');
        $db_query->execute(['id' => $id]);
        $expense = $db_query->fetch(PDO::FETCH_ASSOC);
        return $expense ?: null;
    }

    public function create(string $summary, int $category_id, int $user_id, float $amount, string $currency): array
    {
        $db_query = $this->pdo->prepare('INSERT INTO expenses (summary, category_id, user_id, amount, currency) VALUES (:summary, :category_id, :user_id, :amount, :currency)');
        $db_query->execute([
            'summary' => $summary,
            'category_id' => $category_id,
            'user_id' => $user_id,
            'amount' => $amount,
            'currency' => $currency
        ]);

        $db_query = $this->pdo->prepare('SELECT * FROM expenses WHERE id = :id');
        $db_query->execute(['id' => (int)$this->pdo->lastInsertId()]);
        $expense = $db_query->fetch(PDO::FETCH_ASSOC);

        // Return the created expense
        return $expense ?: ['id' => (int)$this->pdo->lastInsertId(), 'summary' => $summary, 'category_id' => $category_id, 'user_id' => $user_id, 'amount' => $amount, 'currency' => $currency];

        // return ['id' => (int)$this->pdo->lastInsertId(), 'summary' => $summary, 'category_id' => $category_id, 'user_id' => $user_id, 'amount' => $amount, 'currency' => $currency, 'date' => $date];
    }

    public function delete(int $id): bool
    {
        $db_query = $this->pdo->prepare('DELETE FROM expenses WHERE id = :id');
        $db_query->execute(['id' => $id]);
        return $db_query->rowCount() > 0;
    }

    public function getAllByUserId(int $user_id): array
    {
        // Get all expenses and category name for each expense
        $db_query = $this->pdo->prepare('SELECT expenses.*, expense_categories.name AS category_name FROM expenses JOIN expense_categories ON expenses.category_id = expense_categories.id WHERE user_id = :user_id');
        $db_query->execute(['user_id' => $user_id]);
        return $db_query->fetchAll(PDO::FETCH_ASSOC);
    }
}
