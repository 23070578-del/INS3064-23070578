<?php

declare(strict_types=1);

class DashboardModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getSummary(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT
                (SELECT COUNT(*) FROM categories) AS category_count,
                (SELECT COUNT(*) FROM products) AS product_count'
        );
        $statement->execute();

        return $statement->fetch();
    }
}
