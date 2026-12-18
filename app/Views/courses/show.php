<!-- app/Views/courses/show.php -->
<?php require __DIR__ . '/../../../include/header.php'; ?>
<?php if ($course): ?>
    <article class="card">
        <h1 class="page__title">Карточка курса</h1>
        <dl class="card__details">
            <div class="card__row">
                <dt class="card__label">ID</dt>
                <dd class="card__value"><?= e($course->getId()) ?></dd>
            </div>
            <div class="card__row">
                <dt class="card__label">Название</dt>
                <dd class="card__value"><?= e($course->getTitle()) ?></dd>
            </div>
            <div class="card__row">
                <dt class="card__label">Описание</dt>
                <dd class="card__value"><?= e($course->getDescription() ?? '—') ?></dd>
            </div>
            <div class="card__row">
                <dt class="card__label">Стоимость</dt>
                <dd class="card__value"><?= e(number_format($course->getPrice(), 2, ',', ' ')) ?> руб.</dd>
            </div>
        </dl>
        <h2 class="page__subtitle">Записались на курс (<?= e(count($courseEnrollments)) ?>)</h2>
        <?php if (!$courseEnrollments): ?>
            <p class="list__empty">Пока никто не записался.</p>
        <?php else: ?>
            <ul class="list__items">
            <?php foreach ($courseEnrollments as $enrollment): ?>
                <li class="list__item">
                    <span class="list__meta">Пользователь #<?= e($enrollment->getUserId()) ?></span>
                    <span class="list__meta">Статус: <?= e($enrollment->getStatus()) ?></span>
                    <span class="list__meta"><?= e($enrollment->getEnrolledAt() ?? '') ?></span>
                </li>
            <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>
<?php else: ?>
    <div class="alert alert--warning">
        <h1 class="page__title">Курс не найден</h1>
        <p>Проверьте ссылку или вернитесь в каталог.</p>
    </div>
<?php endif; ?>
<p><a class="button button--secondary" href="index.php?action=courses">Назад в каталог</a></p>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
