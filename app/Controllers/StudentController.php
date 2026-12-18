<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\UserRepository;

final class StudentController
{
    public function __construct(private UserRepository $users) {}

    public function index(): void
    {
        $students = $this->users->findAll();

        require APP_ROOT . '/app/Views/students/index.php';
    }

    public function show(int $id): void
    {
        $student = $this->users->findById($id);

        if ($student === null) {
            http_response_code(404);
        }

        require APP_ROOT . '/app/Views/students/show.php';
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
                $errors[] = 'Укажите имя студента.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Укажите корректный адрес электронной почты.';
            }

            if (!$errors) {
                $this->users->create(new \App\Models\User(null, $name, $email));
                header('Location: student.php');
                exit;
            }
        }

        require APP_ROOT . '/app/Views/students/create.php';
    }

    public function statistics(): void
    {
        $totalStudents = count($this->users->findAll());

        require APP_ROOT . '/app/Views/students/statistics.php';
    }
}
