<!-- app/Views/users/index.php -->
<?php require __DIR__ . '/../../../include/header.php'; ?>
<section class="list">
    <h1 class="page__title">Список пользователей</h1>
    <p class="page__lead">Записи таблицы users, преобразованные в объекты User.</p>
    <?php if (!$users): ?>
        <p class="list__empty">В базе данных пока нет записей.</p>
    <?php else: ?>
        <ul class="list__items">
        <?php foreach ($users as $user): ?>
            <li class="list__item">
                <a class="list__link" href="index.php?action=show&amp;id=<?= e($user->getId()) ?>">
                    <?= e($user->getName()) ?>
                </a>
                <span class="list__meta"><?= e($user->getEmail()) ?></span>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
