<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User $profileUser */
/** @var \App\Models\Post[] $posts */
/** @var bool $isOwnProfile */
/** @var bool $isFriend */
/** @var int $friendsCount */
?>

<div class="app-container">
    <main class="app-main">
        <section class="profile-header-card">
            <div class="user-avatar user-avatar-xl">
                <?php if ($profileUser->getProfilePicPath()) : ?>
                    <img src="<?= e($profileUser->getProfilePicPath()) ?>" alt="Profilovka" class="avatar-img">
                <?php else : ?>
                    <?= e($profileUser->getInitials()) ?>
                <?php endif; ?>
            </div>

            <div class="profile-header-info">
                <div class="profile-header-top">
                    <h2 class="profile-fullname"><?= e($profileUser->getFullName()) ?></h2>
                    <?php if ($isOwnProfile) : ?>
                        <a href="<?= $link->url('profile.index') ?>" class="filter-button link-btn">Upraviť profil</a>
                    <?php else : ?>
                        <button
                            type="button"
                            class="filter-button js-toggle-friend"
                            data-friend-url="<?= $link->url('home.toggleFriend') ?>"
                            data-user-id="<?= (int) $profileUser->getId() ?>"
                        ><?= $isFriend ? '✓ Priateľ' : '+ Pridať priateľa' ?></button>
                    <?php endif; ?>
                </div>

                <div class="profile-badges">
                    <?php if ($profileUser->getFaculty()) : ?>
                        <span class="tag">🎓 <?= e($profileUser->getFaculty()) ?></span>
                    <?php endif; ?>
                    <?php if ($profileUser->getDorm()) : ?>
                        <span class="tag">🏠 <?= e($profileUser->getDorm()) ?></span>
                    <?php endif; ?>
                    <span class="tag">📝 <?= count($posts) ?> príspevkov</span>
                    <span class="tag">👥 <?= (int) $friendsCount ?> priateľov</span>
                </div>

                <?php if ($profileUser->getSocials()) : ?>
                    <p class="profile-socials">Kontakt / Socials: <strong><?= e($profileUser->getSocials()) ?></strong></p>
                <?php endif; ?>
            </div>
        </section>

        <h3 class="section-subtitle">Príspevky</h3>
        <?php require __DIR__ . '/../Partials/_post_grid.view.php'; ?>
    </main>
</div>