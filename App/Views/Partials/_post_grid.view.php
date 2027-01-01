<?php
/** @var \Framework\Support\LinkGenerator $link */

use App\Models\Category;
use App\Models\Reaction;

/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Post[] $posts */

$identity = $user->getIdentity();
$currentUserId = ($identity && method_exists($identity, 'getId')) ? (int) $identity->getId() : 0;
$likedPostIds = $currentUserId ? Reaction::getUserPostIds($currentUserId) : [];
$isAdmin = ($identity && method_exists($identity, 'isAdmin')) ? $identity->isAdmin() : false;
$authorInitials = ($identity && method_exists($identity, 'getInitials')) ? $identity->getInitials() : '';
?>
<div class="main">
    <div class="post-grid" id="postGrid">
        <?php if (!empty($posts)) : ?>
            <?php foreach ($posts as $post) : ?>
                <?php
                $cat = $post->category();
                $categoryName = $cat ? $cat->getDisplayLabel() : '📌 PRÍSPEVOK';
                $priceValue = $post->getPrice() !== null ? (float) $post->getPrice() : -1;
                $dateTimestamp = $post->getDatePlanned() ? (strtotime($post->getDatePlanned()) ?: 0) : 0;
                $dateOnly = $dateTimestamp ? date('Y-m-d', $dateTimestamp) : '';
                $capacityValue = (int) ($post->getCapacity() ?? 0);

                $author = $post->author();
                $authorName = $author ? $author->getShortName() : ('User #' . (int) $post->getUserId());
                if ($author && $author->getFaculty()) {
                    $authorName .= ' • ' . $author->getFaculty();
                }
                
                $canEditPost = ($currentUserId === $post->getUserId()) || $isAdmin;
                ?>
                <div
                    class="post"
                    data-category="<?= (int) $post->getCategoryId() ?>"
                    data-location="<?= e(mb_strtolower(trim($post->getLocation()))) ?>"
                    data-faculty="<?= e($author ? ($author->getFaculty() ?? '') : '') ?>"
                    data-price="<?= $priceValue ?>"
                    data-date="<?= e($dateOnly) ?>"
                    data-timestamp="<?= $dateTimestamp ?>"
                    data-capacity="<?= $capacityValue ?>"
                    data-user-id="<?= (int) $post->getUserId() ?>"
                >
                    <div class="post-header">
                        <span class="badge category"><?= $categoryName ?></span>
                        <div class="post-actions">
                            <?php $isLiked = in_array($post->getId(), $likedPostIds, true); ?>
                            <button
                                type="button"
                                class="btn-icon favourite<?= $isLiked ? ' is-liked' : '' ?>"
                                data-reaction-url="<?= $link->url('post.toggleReaction') ?>"
                                data-post-id="<?= (int) $post->getId() ?>"
                                title="Obľúbené"
                            ><?= $isLiked ? '❤️' : '🤍' ?></button>

                            <?php if ($canEditPost) : ?>
                                <details class="post-menu-details">
                                    <summary class="btn-icon post-menu-summary">⋮</summary>
                                    <div class="post-dropdown-menu">
                                        <a href="<?= $link->url('post.edit', ['id' => $post->getId()]) ?>"
                                           class="post-dropdown-item">Upraviť</a>
                                        <form method="post" action="<?= $link->url('post.delete') ?>">
                                            <input type="hidden" name="id" value="<?= $post->getId() ?>">
                                            <button type="submit" class="post-dropdown-item text-danger"
                                                    onclick="return confirm('Naozaj chceš vymazať tento príspevok?');">
                                                Zmazať
                                            </button>
                                        </form>
                                    </div>
                                </details>
                            <?php endif; ?>
                        </div>
                    </div>

                    <a href="<?= $link->url('post.detail', ['id' => $post->getId()]) ?>" class="post-link">
                        <img src="<?= e($post->getPhotoPath() ?: 'images/placeholder1.jpg') ?>"
                             alt="Placeholder Image" class="post-image" />

                        <div class="post-body">
                            <h3 class="post-title"><?= e($post->getTitle()) ?></h3>

                            <div class="post-meta">
                                <?php if ($dateTimestamp) : ?>
                                    <span>📅 <?= e(date('d M Y', $dateTimestamp)) ?></span>
                                    <?php
                                    $time = date('H:i', $dateTimestamp);
                                    if ($time !== '00:00') :
                                        ?>
                                        <span>🕒 <?= e($time) ?></span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>

                            <div class="post-tags">
                                <span class="tag">📍 <?= e($post->getLocation()) ?></span>
                                <?php if ($capacityValue > 0) : ?>
                                    <span class="tag"><?= $capacityValue ?> miest</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>

                    <div class="post-footer">
                        <a href="<?= $link->url('profile.show', ['id' => $post->getUserId()]) ?>" class="author-link">
                            <div class="author-info">
                                <div class="author-profile-pic">
                                    <?php if ($author && $author->getProfilePicPath()) : ?>
                                        <img src="<?= e($author->getProfilePicPath()) ?>" alt="Autor" class="avatar-img">
                                    <?php else : ?>
                                        <?= e($authorInitials) ?>
                                    <?php endif; ?>
                                </div>
                                <span class="author-name"><?= e($authorName) ?></span>
                            </div>
                        </a>
                        <div class="price-tag">
                            <?= $post->getPrice() !== null ? e((string) $post->getPrice()) . ' €' : '-' ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <p>Zatiaľ tu nie sú žiadne príspevky.</p>
        <?php endif; ?>
    </div>

    <p class="no-match-message is-hidden" id="noMatchMessage">
        Žiadne príspevky nezodpovedajú zvoleným filtrom.
    </p>
    <?php require __DIR__ . '/_pagination.view.php'; ?>
</div>