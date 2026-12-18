<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\UserRepository;

final class EnrollmentController
{
    public function __construct(
        private EnrollmentRepository $enrollments,
        private UserRepository $users,
        private CourseRepository $courses
    ) {}

    /**
     * Страница пользователя: его записи на курсы с названиями курсов.
     */
    public function forUser(int $userId): void
    {
        $user = $this->users->findById($userId);

        if ($user === null) {
            http_response_code(404);
        } else {
            $details = $this->enrollments->findDetailsByUserId($userId);
            $availableCourses = $this->courses->findAll();
        }

        require APP_ROOT . '/app/Views/enrollments/user.php';
    }

    public function store(): void
    {
        $userId = max(0, (int) ($_POST['user_id'] ?? 0));
        $courseId = max(0, (int) ($_POST['course_id'] ?? 0));

        if ($userId > 0 && $courseId > 0) {
            $this->enrollments->create($userId, $courseId);
        }

        header('Location: index.php?action=user&id=' . $userId);
        exit;
    }

    public function updateStatus(int $id, string $status, int $userId): void
    {
        $this->enrollments->updateStatus($id, $status);

        header('Location: index.php?action=user&id=' . $userId);
        exit;
    }

    public function delete(int $id, int $userId): void
    {
        $this->enrollments->delete($id);

        header('Location: index.php?action=user&id=' . $userId);
        exit;
    }
}
