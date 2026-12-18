<!-- app/Views/students/statistics.php -->
<?php require __DIR__ . '/../../../include/header.php'; ?>
<section class="stats">
    <h1 class="page__title">Статистика студентов</h1>
    <p class="page__lead">Краткая сводка по записям в таблице users.</p>
    <div class="stats__grid">
        <article class="stats__item stats__item--highlight">
            <h2 class="stats__label">Всего студентов</h2>
            <p class="stats__value"><?= e($totalStudents) ?></p>
        </article>
    </div>
    <a class="button button--secondary" href="student.php">Назад к списку</a>
</section>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
