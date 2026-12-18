<!-- app/Views/products/show.php -->
<?php require __DIR__ . '/../../../include/header.php'; ?>
<?php if ($product): ?>
    <article class="card">
        <h1 class="page__title">Карточка товара</h1>
        <dl class="card__details">
            <div class="card__row">
                <dt class="card__label">ID</dt>
                <dd class="card__value"><?= e($product->getId()) ?></dd>
            </div>
            <div class="card__row">
                <dt class="card__label">Название</dt>
                <dd class="card__value"><?= e($product->getTitle()) ?></dd>
            </div>
            <div class="card__row">
                <dt class="card__label">Цена</dt>
                <dd class="card__value"><?= e($product->getPrice()) ?></dd>
            </div>
        </dl>
    </article>
<?php else: ?>
    <div class="alert alert--warning">
        <h1 class="page__title">Товар не найден</h1>
        <p>Проверьте ссылку или вернитесь к списку.</p>
    </div>
<?php endif; ?>
<p><a class="button button--secondary" href="index.php?action=indexProd">Назад к списку товаров</a></p>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
