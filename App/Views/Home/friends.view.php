<?php

/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="app-container">
    <?php require __DIR__ . '/../Partials/_filters.view.php'; ?>

    <main class="app-main">
        <section class="hero-section">
            <h2>Tvoj kamaráti, prepojení.</h2>
            <p>
                Zdieľaj jazdu, požičaj, čo potrebuješ, alebo sa stretávaj s kamarátmi.
            </p>
        </section>

        <div class="friends">
            <h3>Friends with posts</h3>
            <ul class="friends-list">
               <?php foreach ($friends ?? [] as $friend): ?>
                    <li class="friend-item" data-user-id="<?= (int) $friend->getId() ?>">
                        <div class="author-profile-pic">
                            <?= e(mb_substr($friend->getName(), 0, 1) . mb_substr($friend->getSurname(), 0, 1)) ?>
                        </div>
                        <span class="author-name"><?= e($friend->getShortName()) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

       <?php require __DIR__ . '/../Partials/_feed_controls.view.php'; ?>
       <?php require __DIR__ . '/../Partials/_post_grid.view.php'; ?>

    </main>
</div>