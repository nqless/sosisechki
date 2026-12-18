<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use PDO;

final class ProductRepository
{
    public function __construct(private PDO $pdo) {}

    /**
     * @return Product[]
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, title, price FROM products ORDER BY id DESC'
        );

        return array_map(
            static fn(array $row): Product => Product::fromArray($row),
            $stmt->fetchAll()
        );
    }

    public function findById(int $id): ?Product
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, price FROM products WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();

        return $row ? Product::fromArray($row) : null;
    }

    public function create(Product $product): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO products (title, price) VALUES (:title, :price)'
        );
        $stmt->execute([
            'title' => $product->getTitle(),
            'price' => $product->getPrice(),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(Product $product): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE products SET title = :title, price = :price WHERE id = :id'
        );
        $stmt->execute([
            'id' => $product->getId(),
            'title' => $product->getTitle(),
            'price' => $product->getPrice(),
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
