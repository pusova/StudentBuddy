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
            <h3>Moji priatelia</h3>
            <?php if (!empty($friends)) : ?>
                <ul class="friends-list">
                    <?php foreach ($friends as $friend) : ?>
                        <li class="friend-item" data-user-id="<?= (int) $friend->getId() ?>">
                            <div class="author-profile-pic"><?= e($friend->getInitials()) ?></div>
                            <span class="author-name"><?= e($friend->getShortName()) ?></span>
                            <button
                                type="button"
                                class="btn-icon js-toggle-friend"
                                data-friend-url="<?= $link->url('home.toggleFriend') ?>"
                                data-user-id="<?= (int) $friend->getId() ?>"
                                title="Odobrať priateľa"
                            >×</button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Zatiaľ nemáš žiadnych priateľov.</p>
            <?php endif; ?>

            <div style="margin-top: 1rem; max-width: 340px;">
                <input
                    type="search"
                    id="friendSearchInput"
                    class="filter-control"
                    placeholder="Pridať priateľa (min. 2 znaky)..."
                    data-search-url="<?= $link->url('home.searchUsers') ?>"
                    data-toggle-url="<?= $link->url('home.toggleFriend') ?>"
                />
            </div>
            <ul class="friends-list" id="friendSearchResults" style="margin-top: 0.75rem;"></ul>
        </div>

       <?php require __DIR__ . '/../Partials/_feed_controls.view.php'; ?>
       <?php require __DIR__ . '/../Partials/_post_grid.view.php'; ?>

    </main>
</div>