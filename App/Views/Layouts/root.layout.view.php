<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
$headerUser = null;
if ($user->isLoggedIn()) {
    $identity = $user->getIdentity();
    if ($identity && method_exists($identity, 'getId')) {
        $headerUser = \App\Models\User::getOne((int) $identity->getId());
    }
}
$notifications = $headerUser
    ? \App\Models\Comment::getRecentForPostOwner((int) $headerUser->getId())
    : [];
?>
<!DOCTYPE html>
<html lang="sk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudentBuddy</title>
    <link rel="stylesheet" href="css\style.css">
    <script src="<?= $link->asset('js/script.js') ?>"></script>
</head>

<body>
    <header class="app-header">
        <?php $currentSearch = trim((string) ($_GET['q'] ?? '')); ?>
        <div class="logo-container">
            <a href="?c=home" title="StudentBuddy Home">
                <img src="images\logo.png" alt="Logo" class="logo">
            </a>
            <h1>StudentBuddy</h1>
        </div>
        <?php if ($user->isLoggedIn()) : ?>
            <nav class="app-nav">
                <a href="?c=home" title="Feed">Feed</a>
                <p>|</p>
                <a href="?c=home&a=friends" title="Friends">Friends</a>
            </nav>
            <div class="header-actions">
                <button type="button" class="icon-btn" id="searchToggleBtn" title="Search">🔍</button>
                <details class="dropdown notif-dropdown">
                    <summary class="icon-btn" title="Notifications">
                        🔔<?php if (!empty($notifications)) : ?><span class="notif-count"><?= count($notifications) ?></span><?php endif; ?>
                    </summary>
                    <div class="dropdown-content notif-dropdown-content">
                        <?php if (!empty($notifications)) : ?>
                            <?php foreach ($notifications as $notif) : ?>
                                <?php
                                $c = $notif['comment'];
                                $p = $notif['post'];
                                $a = $notif['author'];
                                $shortAuthor = $a ? $a->getShortName() : ('User #' . $c->getUserId());
                                ?>
                                <div class="notif-item" data-notif-id="<?= (int) $c->getId() ?>">
                                    <a href="<?= $link->url('post.detail', ['id' => $p->getId()]) ?>" class="notif-item-link">
                                        <strong><?= e($shortAuthor) ?></strong> komentoval/a váš príspevok
                                        „<?= e($p->getTitle()) ?>“
                                    </a>
                                    <button type="button" class="notif-dismiss-btn" title="Odstrániť notifikáciu">×</button>
                                </div>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <div class="notif-empty">Žiadne nové komentáre.</div>
                        <?php endif; ?>
                    </div>
                </details>
                <div class="profile-menu-container">
                    <details class="dropdown">
                        <summary class="profile-pic-btn">
                            <div class="user-avatar">
                                <?php if ($headerUser && $headerUser->getProfilePicPath()) : ?>
                                    <img src="<?= e($headerUser->getProfilePicPath()) ?>" alt="Profilovka" class="avatar-img">
                                <?php else : ?>
                                    <?= e($user->isLoggedIn() ? $user->getInitials() : 'SB') ?>
                                <?php endif; ?>
                            </div>
                        </summary>

                        <div class="dropdown-content">
                            <?php if ($headerUser && $headerUser->isAdmin()) : ?>
                                <a href="<?= $link->url('admin.index') ?>">Admin panel</a>
                            <?php endif; ?>
                            <a href="<?= $link->url('profile.index') ?>">Môj profil</a>
                            <a href="<?= $link->url('post.myposts') ?>">Moje príspevky</a>
                            <a href="<?= $link->url('auth.logout') ?>">Odhlásiť sa</a>
                        </div>
                    </details>
                </div>
            </div>
        <?php endif; ?>
    </header>

    <div class="container-fluid mt-3">
        <div class="web-content">
            <?= $contentHTML ?>
        </div>
    </div>

    <footer class="app-footer">
        <p>&copy; 2026 StudentBuddy</p>
        <div class="footer-links">
            <a href="#" title="FAQ">FAQ</a>
            <a href="#" title="Terms">Terms</a>
        </div>
    </footer>
    
</body>

</html>