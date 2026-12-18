<!-- include/header.php -->
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="site-header__inner">
        <a class="site-header__brand" href="index.php"><?= e(APP_NAME) ?></a>
        <nav class="site-nav" aria-label="Основная навигация">
            <a class="site-nav__link" href="index.php">Пользователи</a>
            <a class="site-nav__link" href="index.php?action=create">Добавить пользователя</a>
            <a class="site-nav__link" href="index.php?action=statistics">Статистика</a>
            <a class="site-nav__link" href="index.php?action=indexProd">Товары</a>
            <a class="site-nav__link" href="index.php?action=createProd">Добавить товар</a>
            <a class="site-nav__link" href="index.php?action=courses">Курсы</a>
            <a class="site-nav__link" href="index.php?action=createCourse">Добавить курс</a>
        </nav>
    </div>
</header>
<main class="page">
