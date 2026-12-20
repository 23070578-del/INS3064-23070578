<?php

declare(strict_types=1);

class CategoryModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findAll(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, description, created_at
             FROM categories
             ORDER BY id ASC'
        );
        $statement->execute();

        return $statement->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, description, created_at
             FROM categories
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $category = $statement->fetch();

        return $category === false ? null : $category;
    }

    public function create(string $name, ?string $description): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO categories (name, description)
             VALUES (:name, :description)'
        );
        $statement->execute([
            'name' => $name,
            'description' => $description,
        ]);
    }

    public function update(int $id, string $name, ?string $description): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE categories
             SET name = :name, description = :description
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $id,
            'name' => $name,
            'description' => $description,
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare(
            'DELETE FROM categories
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }
}
