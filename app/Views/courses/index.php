<!-- app/Views/courses/index.php -->
<?php require __DIR__ . '/../../../include/header.php'; ?>
<section class="list">
    <h1 class="page__title">Каталог курсов</h1>
    <p class="page__lead">Записи таблицы courses, преобразованные в объекты Course.</p>
    <?php if (!$courses): ?>
        <p class="list__empty">Курсы пока не добавлены.</p>
    <?php else: ?>
        <ul class="list__items">
        <?php foreach ($courses as $course): ?>
            <li class="list__item">
                <a class="list__link" href="index.php?action=courses&amp;id=<?= e($course->getId()) ?>">
                    <?= e($course->getTitle()) ?>
                </a>
                <span class="list__meta">Стоимость: <?= e(number_format($course->getPrice(), 2, ',', ' ')) ?> руб.</span>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <p><a class="button button--primary" href="index.php?action=createCourse">Добавить курс</a></p>
</section>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
