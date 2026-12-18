<?php

declare(strict_types=1);

namespace App\Models;

final class Product
{
    public function __construct(
        private ?int $id,
        private string $title,
        private string $price
    ) {}

    public static function fromArray(array $row): self
    {
        return new self(
            isset($row['id']) ? (int) $row['id'] : null,
            (string) $row['title'],
            (string) $row['price']
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPrice(): string
    {
        return $this->price;
    }
}
