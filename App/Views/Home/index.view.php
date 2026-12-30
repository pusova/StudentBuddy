<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Post[] $posts */
?>

<div class="app-container">
    <?php require __DIR__ . '/../Partials/_filters.view.php'; ?>

    <main class="app-main">
        <section class="hero-section">
            <h2>Tvoj kampus, prepojený.</h2>
            <p>Zdieľaj jazdu, požičaj, čo potrebuješ, alebo sa spoznaj nových ľudí.</p>
        </section>

        <?php require __DIR__ . '/../Partials/_feed_controls.view.php'; ?>
        <?php require __DIR__ . '/../Partials/_post_grid.view.php'; ?>
    </main>
</div>