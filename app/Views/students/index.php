<!-- app/Views/students/index.php -->
<?php require __DIR__ . '/../../../include/header.php'; ?>
<section class="list">
    <h1 class="page__title">Список студентов</h1>
    <p class="page__lead">Записи таблицы users, преобразованные в объекты.</p>
    <?php if (!$students): ?>
        <p class="list__empty">В базе данных пока нет записей.</p>
    <?php else: ?>
        <ul class="list__items">
        <?php foreach ($students as $student): ?>
            <li class="list__item">
                <a class="list__link" href="student.php?action=show&amp;id=<?= e($student->getId()) ?>">
                    <?= e($student->getName()) ?>
                </a>
                <span class="list__meta"><?= e($student->getEmail()) ?></span>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
