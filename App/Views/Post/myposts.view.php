<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Post[] $posts */
?>

<div class="app-container">
    <main class="app-main">
        <div class="posts-header">
            <h1>Moje príspevky</h1>
            <a href="<?= $link->url('post.add') ?>" class="btn-add">+ Pridať príspevok</a>
        </div>

        <?php require __DIR__ . '/../Partials/_post_grid.view.php'; ?>
    </main>
</div>