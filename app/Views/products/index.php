<!-- app/Views/products/index.php -->
<?php require __DIR__ . '/../../../include/header.php'; ?>
<section class="list">
    <h1 class="page__title">Список товаров</h1>
    <p class="page__lead">Записи таблицы products, преобразованные в объекты Product.</p>
    <?php if (!$products): ?>
        <p class="list__empty">В базе данных пока нет записей.</p>
    <?php else: ?>
        <ul class="list__items">
        <?php foreach ($products as $product): ?>
            <li class="list__item">
                <a class="list__link" href="index.php?action=showProd&amp;id=<?= e($product->getId()) ?>">
                    <?= e($product->getTitle()) ?>
                </a>
                <span class="list__meta">Цена: <?= e($product->getPrice()) ?></span>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
