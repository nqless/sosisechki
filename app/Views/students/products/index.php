<?php require __DIR__ . '/../../../include/header.php'; ?>
<section class="student-list">
    <h1 class="page__title">Список товаров </h1>
    <p class="page__lead">Сведения загружаются из базы данных.</p>
    <?php if (!$products): ?>
        <p class="student-list__empty">В базе данных пока нет записей.</p>
    <?php else: ?>
        <ul class="student-list__items">
        <?php foreach ($products as $product): ?>
            <li class="student-list__item">
                <a class="student-list__link" href="index.php?action=show&amp;id=<?= (int) $product['id'] ?>">
                    <?= e($title['name']) ?>
                </a>
                <span class="student-list__title"><?= e($product['title']) ?></span>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../../../include/footer.php'; ?>