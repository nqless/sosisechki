<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/core.php';

use App\Controllers\StudentController;
use App\Repositories\UserRepository;

$controller = new StudentController(new UserRepository($pdo));
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'show':
        $controller->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;

    case 'create':
        $controller->create();
        break;

    case 'statistics':
        $controller->statistics();
        break;

    default:
        $controller->index();
        break;
}
