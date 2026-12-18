<!-- app/Views/users/show.php -->
<?php require __DIR__ . '/../../../include/header.php'; ?>
<?php if ($user): ?>
    <article class="card">
        <h1 class="page__title">Карточка пользователя</h1>
        <dl class="card__details">
            <div class="card__row">
                <dt class="card__label">ID</dt>
                <dd class="card__value"><?= e($user->getId()) ?></dd>
            </div>
            <div class="card__row">
                <dt class="card__label">Имя</dt>
                <dd class="card__value"><?= e($user->getName()) ?></dd>
            </div>
            <div class="card__row">
                <dt class="card__label">Email</dt>
                <dd class="card__value"><?= e($user->getEmail()) ?></dd>
            </div>
        </dl>
        <p><a class="button button--primary" href="index.php?action=user&amp;id=<?= e($user->getId()) ?>">Курсы пользователя</a></p>
    </article>
<?php else: ?>
    <div class="alert alert--warning">
        <h1 class="page__title">Пользователь не найден</h1>
        <p>Проверьте ссылку или вернитесь к списку.</p>
    </div>
<?php endif; ?>
<p><a class="button button--secondary" href="index.php">Назад к списку</a></p>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
