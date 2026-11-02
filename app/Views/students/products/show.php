<?php require __DIR__ . '/../../../include/header.php'; ?>
<?php if ($product): ?>
    <article class="student-card">
        <h1 class="page__title">Карточка товара</h1>
        <dl class="student-card__details">
            <div class="student-card__row">
                <dt class="student-card__label">ID</dt>
                <dd class="student-card__value"><?= (int) $product['id'] ?></dd>
            </div>
            <div class="student-card__row">
                <dt class="student-card__label">Имя</dt>
                <dd class="student-card__value"><?= e($product['name']) ?></dd>
            </div>
            <div class="student-card__row">
                <dt class="student-card__label">Ценаl</dt>
                <dd class="student-card__value"><?= e($product['price']) ?></dd>
            </div>
        </dl>
    </article>
<?php else: ?>
    <div class="alert alert--warning">
        <h1 class="page__title">Товар не найден</h1>
        <p>Проверьте ссылку или вернитесь к списку.</p>
    </div>
<?php endif; ?>
<p><a class="button button--secondary" href="index.php">Назад к списку</a></p>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
