<?php
require_once __DIR__ . '/../../core/Database.php';

class Product
{
    public static function all(): array
    {
        $sql = 'SELECT id, name, title FROM price ORDER BY id DESC';
        return Database::connection()->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, name, title FROM price WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        return $product === false ? null : $product;
    }

    public static function create(string $name, string $title): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO products (name, title) VALUES (:name, :title)'
        );
        $stmt->execute(['name' => $name, 'title' => $title]);
    }
}
