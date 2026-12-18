<?php
declare(strict_types=1);

define('APP_ROOT', __DIR__);
define('APP_NAME', 'Students MVC');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Простая автозагрузка классов пространства имён App
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = APP_ROOT . '/app/' . str_replace('\\', '/', $relative) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

// Параметры подключения из конфигурации
$configPath = __DIR__ . '/config/database.php';
if (!file_exists($configPath)) {
    http_response_code(500);
    exit('Создайте config/database.php на основе config/database.example.php');
}

$config = require $configPath;
if (!is_array($config) || !isset($config['host'], $config['database'], $config['username']) || !array_key_exists('password', $config)) {
    http_response_code(500);
    exit('Проверьте параметры подключения в config/database.php');
}

if (!in_array('mysql', PDO::getAvailableDrivers(), true)) {
    http_response_code(500);
    exit('Для работы с MySQL включите расширение PHP pdo_mysql.');
}

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=utf8mb4',
    $config['host'],
    $config['database']
);

try {
    $pdo = new PDO(
        $dsn,
        $config['username'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    exit('Не удалось подключиться к базе данных. Проверьте настройки.');
}

// Единая функция безопасного вывода в HTML
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}