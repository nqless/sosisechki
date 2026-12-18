<!-- app/Views/enrollments/user.php -->
<?php require __DIR__ . '/../../../include/header.php'; ?>
<?php if ($user): ?>
    <section class="card">
        <h1 class="page__title">Записи пользователя: <?= e($user->getName()) ?></h1>
        <p class="page__lead"><?= e($user->getEmail()) ?></p>

        <h2 class="page__subtitle">Курсы пользователя</h2>
        <?php if (!$details): ?>
            <p class="list__empty">Пользователь пока не записан ни на один курс.</p>
        <?php else: ?>
            <ul class="list__items">
            <?php foreach ($details as $detail): ?>
                <?php $enrollment = $detail['enrollment']; $course = $detail['course']; ?>
                <li class="list__item">
                    <a class="list__link" href="index.php?action=courses&amp;id=<?= e($course->getId()) ?>">
                        <?= e($course->getTitle()) ?>
                    </a>
                    <span class="list__meta"><?= e(number_format($course->getPrice(), 2, ',', ' ')) ?> руб.</span>
                    <span class="list__meta">Статус: <?= e($enrollment->getStatus()) ?></span>
                    <span class="list__meta"><?= e($enrollment->getEnrolledAt() ?? '') ?></span>
                    <span class="list__actions">
                        <a class="button button--secondary" href="index.php?action=enrollComplete&amp;id=<?= e($enrollment->getId()) ?>&amp;user=<?= e($user->getId()) ?>">Завершить</a>
                        <a class="button button--secondary" href="index.php?action=enrollCancel&amp;id=<?= e($enrollment->getId()) ?>&amp;user=<?= e($user->getId()) ?>">Отменить</a>
                        <a class="button button--secondary" href="index.php?action=enrollDelete&amp;id=<?= e($enrollment->getId()) ?>&amp;user=<?= e($user->getId()) ?>">Удалить</a>
                    </span>
                </li>
            <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <h2 class="page__subtitle">Записать на курс</h2>
        <form class="form__form" action="index.php?action=enroll" method="post">
            <input type="hidden" name="user_id" value="<?= e($user->getId()) ?>">
            <label class="form__field">
                <span class="form__label">Курс</span>
                <select class="form__input" name="course_id" required>
                    <?php foreach ($availableCourses as $course): ?>
                        <option value="<?= e($course->getId()) ?>"><?= e($course->getTitle()) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button class="button button--primary" type="submit">Записаться</button>
        </form>
    </section>
<?php else: ?>
    <div class="alert alert--warning">
        <h1 class="page__title">Пользователь не найден</h1>
        <p>Проверьте ссылку или вернитесь к списку.</p>
    </div>
<?php endif; ?>
<p><a class="button button--secondary" href="index.php">Назад к списку пользователей</a></p>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
