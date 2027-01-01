<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User[] $friends */
/** @var \App\Models\Post[] $posts */
?>

<div class="app-container">
    <?php require __DIR__ . '/../Partials/_filters.view.php'; ?>

    <main class="app-main">
        <section class="hero-section">
            <h2>Tvoji kamaráti, prepojení.</h2>
            <p>
                Zdieľaj jazdu, požičaj, čo potrebuješ, alebo sa stretávaj s kamarátmi.
            </p>
        </section>

        <div class="friends">
            <h3>Moji priatelia</h3>
            <?php if (!empty($friends)) : ?>
                <ul class="friends-list">
                    <?php foreach ($friends as $friend) : ?>
                        <li class="friend-item">
                            <a href="<?= $link->url('profile.show', ['id' => $friend->getId()]) ?>" class="author-link friend-profile-link">
                                <div class="author-profile-pic">
                                    <?php if ($friend->getProfilePicPath()) : ?>
                                        <img src="<?= e($friend->getProfilePicPath()) ?>" alt="Priateľ" class="avatar-img">
                                    <?php else : ?>
                                        <?= e($friend->getInitials()) ?>
                                    <?php endif; ?>
                                </div>
                                <span class="author-name"><?= e($friend->getShortName()) ?></span>
                            </a>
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
                <p class="empty-msg">Zatiaľ nemáš žiadnych priateľov.</p>
            <?php endif; ?>

            <div class="friend-search-box">
                <input
                    type="search"
                    id="friendSearchInput"
                    class="filter-control"
                    placeholder="Pridať priateľa (min. 2 znaky)..."
                    data-search-url="<?= $link->url('home.searchUsers') ?>"
                    data-toggle-url="<?= $link->url('home.toggleFriend') ?>"
                />
            </div>
            <ul class="friends-list friend-search-results" id="friendSearchResults"></ul>
        </div>

        <?php require __DIR__ . '/../Partials/_feed_controls.view.php'; ?>
        <?php require __DIR__ . '/../Partials/_post_grid.view.php'; ?>

    </main>
</div>