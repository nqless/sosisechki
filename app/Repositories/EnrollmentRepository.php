<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Course;
use App\Models\Enrollment;
use PDO;
use PDOException;

final class EnrollmentRepository
{
    private const ALLOWED_STATUSES = ['active', 'completed', 'cancelled'];

    public function __construct(private PDO $pdo) {}

    /**
     * Создать запись на курс.
     * Возвращает ID новой записи или 0, если запись уже существует.
     */
    public function create(int $userId, int $courseId): int
    {
        if (!$this->userExists($userId) || !$this->courseExists($courseId)) {
            return 0;
        }

        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO enrollments (user_id, course_id, status) VALUES (:user_id, :course_id, :status)'
            );
            $stmt->execute([
                'user_id' => $userId,
                'course_id' => $courseId,
                'status' => 'active',
            ]);
        } catch (PDOException $exception) {
            // 23000 — нарушение UNIQUE(uq_user_course): пользователь уже записан на курс.
            if ($exception->getCode() === '23000') {
                return 0;
            }
            throw $exception;
        }

        return (int) $this->pdo->lastInsertId();
    }

    public function findById(int $id): ?Enrollment
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, course_id, enrolled_at, status FROM enrollments WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();

        return $row ? Enrollment::fromArray($row) : null;
    }

    /**
     * @return Enrollment[]
     */
    public function findByUserId(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, course_id, enrolled_at, status FROM enrollments WHERE user_id = :user_id ORDER BY id DESC'
        );
        $stmt->execute(['user_id' => $userId]);

        return array_map(
            static fn(array $row): Enrollment => Enrollment::fromArray($row),
            $stmt->fetchAll()
        );
    }

    /**
     * @return Enrollment[]
     */
    public function findByCourseId(int $courseId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, course_id, enrolled_at, status FROM enrollments WHERE course_id = :course_id ORDER BY id DESC'
        );
        $stmt->execute(['course_id' => $courseId]);

        return array_map(
            static fn(array $row): Enrollment => Enrollment::fromArray($row),
            $stmt->fetchAll()
        );
    }

    /**
     * Сведения о записях пользователя вместе с названием и ценой курса.
     * @return array<int, array{course: Course, enrollment: Enrollment}>
     */
    public function findDetailsByUserId(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT e.id AS enrollment_id, e.user_id, e.course_id, e.enrolled_at, e.status,
                    c.id AS course_pk, c.title, c.description, c.price, c.created_at
             FROM enrollments e
             INNER JOIN courses c ON c.id = e.course_id
             WHERE e.user_id = :user_id
             ORDER BY e.id DESC'
        );
        $stmt->execute(['user_id' => $userId]);

        $details = [];
        foreach ($stmt->fetchAll() as $row) {
            $details[] = [
                'enrollment' => Enrollment::fromArray([
                    'id' => $row['enrollment_id'],
                    'user_id' => $row['user_id'],
                    'course_id' => $row['course_id'],
                    'enrolled_at' => $row['enrolled_at'],
                    'status' => $row['status'],
                ]),
                'course' => Course::fromArray([
                    'id' => $row['course_pk'],
                    'title' => $row['title'],
                    'description' => $row['description'],
                    'price' => $row['price'],
                    'created_at' => $row['created_at'],
                ]),
            ];
        }

        return $details;
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            'UPDATE enrollments SET status = :status WHERE id = :id'
        );
        $stmt->execute(['id' => $id, 'status' => $status]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM enrollments WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    private function userExists(int $userId): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $userId]);

        return (bool) $stmt->fetchColumn();
    }

    private function courseExists(int $courseId): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM courses WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $courseId]);

        return (bool) $stmt->fetchColumn();
    }
}
