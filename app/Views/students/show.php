<!-- app/Views/students/show.php -->
<?php require __DIR__ . '/../../../include/header.php'; ?>
<?php if ($student): ?>
    <article class="card">
        <h1 class="page__title">Карточка студента</h1>
        <dl class="card__details">
            <div class="card__row">
                <dt class="card__label">ID</dt>
                <dd class="card__value"><?= e($student->getId()) ?></dd>
            </div>
            <div class="card__row">
                <dt class="card__label">Имя</dt>
                <dd class="card__value"><?= e($student->getName()) ?></dd>
            </div>
            <div class="card__row">
                <dt class="card__label">Email</dt>
                <dd class="card__value"><?= e($student->getEmail()) ?></dd>
            </div>
        </dl>
    </article>
<?php else: ?>
    <div class="alert alert--warning">
        <h1 class="page__title">Студент не найден</h1>
        <p>Проверьте ссылку или вернитесь к списку.</p>
    </div>
<?php endif; ?>
<p><a class="button button--secondary" href="student.php">Назад к списку</a></p>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
