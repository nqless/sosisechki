<?php

declare(strict_types=1);

namespace App\Models;

final class Student
{
    public function __construct(
        private ?int $id,
        private string $name,
        private string $email,
        private ?string $city = null,
        private ?string $phone = null
    ) {}

    public static function fromArray(array $row): self
    {
        return new self(
            isset($row['id']) ? (int) $row['id'] : null,
            (string) $row['name'],
            (string) $row['email'],
            isset($row['city']) ? (string) $row['city'] : null,
            isset($row['phone']) ? (string) $row['phone'] : null
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function showInfo(): string
    {
        return $this->name . ' из города ' . ($this->city ?? '—') . ', тел: ' . ($this->phone ?? '—');
    }
}
