<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Repositories\UserRepository;

final class UserController
{
    public function __construct(private UserRepository $users) {}

    public function index(): void
    {
        $users = $this->users->findAll();

        require APP_ROOT . '/app/Views/users/index.php';
    }

    public function show(int $id): void
    {
        $user = $this->users->findById($id);

        if ($user === null) {
            http_response_code(404);
        }

        require APP_ROOT . '/app/Views/users/show.php';
    }

    public function statistics(): void
    {
        $totalUsers = count($this->users->findAll());

        require APP_ROOT . '/app/Views/users/statistics.php';
    }

    public function create(): void
    {
        $errors = [];
        $name = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));

            if ($name === '') {
                $errors[] = 'Введите имя пользователя.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Введите корректный адрес электронной почты.';
            }

            if (!$errors) {
                $this->users->create(new User(null, $name, $email));
                header('Location: index.php');
                exit;
            }
        }

        require APP_ROOT . '/app/Views/users/create.php';
    }
}
