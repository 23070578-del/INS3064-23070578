<?php

declare(strict_types=1);

class ProductModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findAll(?string $search, ?int $categoryId, int $limit, int $offset): array
    {
        [$where, $parameters] = $this->buildFilters($search, $categoryId);
        $statement = $this->pdo->prepare(
            'SELECT p.id, p.name, p.description, p.price, p.category_id, p.image,
                    p.created_at, p.updated_at, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             ' . $where . '
             ORDER BY p.created_at DESC, p.id DESC
             LIMIT :limit OFFSET :offset'
        );

        foreach ($parameters as $name => $value) {
            $statement->bindValue($name, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function count(?string $search, ?int $categoryId): int
    {
        [$where, $parameters] = $this->buildFilters($search, $categoryId);
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*)
             FROM products p
             ' . $where
        );

        foreach ($parameters as $name => $value) {
            $statement->bindValue($name, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $statement->execute();

        return (int) $statement->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT p.id, p.name, p.description, p.price, p.category_id, p.image,
                    p.created_at, p.updated_at, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id'
        );
        $statement->execute(['id' => $id]);
        $product = $statement->fetch();

        return $product === false ? null : $product;
    }

    public function create(array $product): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO products (name, description, price, category_id, image)
             VALUES (:name, :description, :price, :category_id, :image)'
        );
        $statement->execute($product);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $product): void
    {
        $product['id'] = $id;
        $statement = $this->pdo->prepare(
            'UPDATE products
             SET name = :name, description = :description, price = :price,
                 category_id = :category_id, image = :image
             WHERE id = :id'
        );
        $statement->execute($product);
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare(
            'DELETE FROM products
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    private function buildFilters(?string $search, ?int $categoryId): array
    {
        $conditions = [];
        $parameters = [];

        if ($search !== null && $search !== '') {
            $conditions[] = 'p.name LIKE :search';
            $parameters[':search'] = '%' . $search . '%';
        }

        if ($categoryId !== null) {
            $conditions[] = 'p.category_id = :category_id';
            $parameters[':category_id'] = $categoryId;
        }

        return [
            $conditions === [] ? '' : 'WHERE ' . implode(' AND ', $conditions),
            $parameters,
        ];
    }
}
