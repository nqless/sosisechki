<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/core.php';

use App\Controllers\CourseController;
use App\Controllers\EnrollmentController;
use App\Controllers\ProductController;
use App\Controllers\UserController;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;

$userRepository = new UserRepository($pdo);
$productRepository = new ProductRepository($pdo);
$courseRepository = new CourseRepository($pdo);
$enrollmentRepository = new EnrollmentRepository($pdo);

$userController = new UserController($userRepository);
$productController = new ProductController($productRepository);
$courseController = new CourseController($courseRepository, $enrollmentRepository);
$enrollmentController = new EnrollmentController($enrollmentRepository, $userRepository, $courseRepository);

$action = $_GET['action'] ?? 'index';

switch ($action) {
    // Users
    case 'show':
        $userController->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;

    case 'create':
        $userController->create();
        break;

    case 'statistics':
        $userController->statistics();
        break;

    // Products
    case 'indexProd':
        $productController->index();
        break;

    case 'showProd':
        $productController->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;

    case 'createProd':
        $productController->create();
        break;

    // Courses
    case 'courses':
        if (isset($_GET['id'])) {
            $courseController->show(max(0, (int) $_GET['id']));
        } else {
            $courseController->index();
        }
        break;

    case 'createCourse':
        $courseController->create();
        break;

    // Enrollments
    case 'user':
        $enrollmentController->forUser(max(0, (int) ($_GET['id'] ?? 0)));
        break;

    case 'enroll':
        $enrollmentController->store();
        break;

    case 'enrollComplete':
        $enrollmentController->updateStatus(
            max(0, (int) ($_GET['id'] ?? 0)),
            'completed',
            max(0, (int) ($_GET['user'] ?? 0))
        );
        break;

    case 'enrollCancel':
        $enrollmentController->updateStatus(
            max(0, (int) ($_GET['id'] ?? 0)),
            'cancelled',
            max(0, (int) ($_GET['user'] ?? 0))
        );
        break;

    case 'enrollDelete':
        $enrollmentController->delete(
            max(0, (int) ($_GET['id'] ?? 0)),
            max(0, (int) ($_GET['user'] ?? 0))
        );
        break;

    default:
        $userController->index();
        break;
}
