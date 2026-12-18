<!-- app/Views/courses/create.php -->
<?php require __DIR__ . '/../../../include/header.php'; ?>
<section class="form">
    <h1 class="page__title">Добавить курс</h1>
    <?php foreach ($errors as $error): ?>
        <p class="alert alert--error"><?= e($error) ?></p>
    <?php endforeach; ?>
    <form class="form__form" action="index.php?action=createCourse" method="post">
        <label class="form__field">
            <span class="form__label">Название курса</span>
            <input class="form__input" type="text" name="title" value="<?= e($title) ?>" maxlength="120" required>
        </label>
        <label class="form__field">
            <span class="form__label">Описание</span>
            <textarea class="form__input" name="description" rows="4"><?= e($description) ?></textarea>
        </label>
        <label class="form__field">
            <span class="form__label">Стоимость, руб.</span>
            <input class="form__input" type="number" name="price" value="<?= e($price) ?>" min="0" step="0.01" required>
        </label>
        <button class="button button--primary" type="submit">Сохранить</button>
    </form>
</section>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
