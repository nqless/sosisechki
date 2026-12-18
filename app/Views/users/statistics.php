<!-- app/Views/users/statistics.php -->
<?php require __DIR__ . '/../../../include/header.php'; ?>
<section class="stats">
    <h1 class="page__title">Статистика</h1>
    <p class="page__lead">Краткая сводка по записям в базе данных.</p>
    <div class="stats__grid">
        <article class="stats__item stats__item--highlight">
            <h2 class="stats__label">Всего пользователей</h2>
            <p class="stats__value"><?= e($totalUsers) ?></p>
        </article>
    </div>
    <a class="button button--secondary" href="index.php">Назад к списку</a>
</section>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
