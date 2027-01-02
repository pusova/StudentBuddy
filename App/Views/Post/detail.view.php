<?php

/** @var \Framework\Support\LinkGenerator $link */

use App\Models\Category;

/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Post $post */
/** @var \App\Models\Comment[] $comments */

$identity = $user->getIdentity();
$currentUserId = ($identity && method_exists($identity, 'getId')) ? (int) $identity->getId() : 0;
$isAdmin = ($identity && method_exists($identity, 'isAdmin')) ? $identity->isAdmin() : false;

$categoryLabel = Category::getOne($post->getCategoryId())?->getDisplayLabel() ?? '📌 PRÍSPEVOK';
$dateTimestamp = $post->getDatePlanned() ? (strtotime($post->getDatePlanned()) ?: 0) : 0;
$capacityValue = (int) ($post->getCapacity() ?? 0);

$postAuthor = $post->author();
$postAuthorName = $postAuthor ? $postAuthor->getShortName() : ('User #' . (int) $post->getUserId());
if ($postAuthor && $postAuthor->getFaculty()) {
    $postAuthorName .= ' • ' . $postAuthor->getFaculty();
}
$postAuthorInitials = $postAuthor
    ? mb_strtoupper(mb_substr($postAuthor->getName(), 0, 1) . mb_substr($postAuthor->getSurname(), 0, 1))
    : 'SB';
$canEditPost = ($currentUserId === $post->getUserId()) || $isAdmin;
?>

<div class="post-detail-wrapper">
    <?php if (isset($_GET['reported']) && $_GET['reported'] === '1') : ?>
        <div class="alert alert-success">Príspevok bol nahlásený administrátorovi.</div>
    <?php elseif (isset($_GET['reported']) && $_GET['reported'] === '0') : ?>
        <div class="alert alert-error">Zadaj platný dôvod nahlásenia (1 – 500 znakov).</div>
    <?php endif; ?>
    <article class="post-detail-card">
        <div class="post-detail-header">
    <span class="category-badge"><?= $categoryLabel ?></span>
            
            <div class="post-detail-actions">
                <?php if ($post->getUserId() !== $currentUserId) : ?>
                    <details class="post-menu-details">
                        <summary class="icon-button" title="Nahlásiť príspevok">🚩</summary>
                        <div class="post-dropdown-menu report-dropdown-menu">
                            <form method="post" action="<?= $link->url('post.report') ?>" class="report-form">
                                <input type="hidden" name="id" value="<?= (int) $post->getId() ?>">
                                <textarea name="reason" class="filter-control" rows="3" maxlength="500"
                                        placeholder="Dôvod nahlásenia..." required></textarea>
                                <button type="submit" class="btn-save">Nahlásiť</button>
                            </form>
                        </div>
                    </details>
                <?php endif; ?>
                <?php if ($canEditPost) : ?>
                    <details class="post-menu-details">
                        <summary class="icon-button">⋮</summary>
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

        <div class="post-detail-image-container">
            <img src="<?= e($post->getPhotoPath() ?: 'images/placeholder1.jpg') ?>"
                 alt="Placeholder Image" class="post-detail-image" />
        </div>

        <div class="post-detail-content">
            <h2 class="post-detail-title"><?= e($post->getTitle()) ?></h2>

            <?php if ($post->getDescription() !== '') : ?>
                <p class="post-detail-description"><?= nl2br(e($post->getDescription())) ?></p>
            <?php endif; ?>

            <div class="post-detail-meta">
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

            <div class="post-detail-tags">
                <span class="info-tag">📍 <?= e($post->getLocation()) ?></span>
                <?php if ($capacityValue > 0) : ?>
                    <span class="info-tag"><?= $capacityValue ?> miest</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="post-detail-footer">
            <a href="<?= $link->url('profile.show', ['id' => $post->getUserId()]) ?>">
                <div class="author-box">
                    <div class="author-avatar">
                        <?php if ($postAuthor && $postAuthor->getProfilePicPath()) : ?>
                            <img src="<?= e($postAuthor->getProfilePicPath()) ?>" alt="Autor" class="avatar-img">
                        <?php else : ?>
                            <?= e($postAuthorInitials) ?>
                        <?php endif; ?>
                    </div>
                    <span class="author-details"><?= e($postAuthorName) ?></span>
                    <?php if ($post->getUserId() !== $currentUserId) : ?>
                        <?php $isFriend = in_array($post->getUserId(), \App\Models\Friend::getFriendIds($currentUserId), true); ?>
                        <button
                            type="button"
                            class="filter-button js-toggle-friend"
                            data-friend-url="<?= $link->url('home.toggleFriend') ?>"
                            data-user-id="<?= (int) $post->getUserId() ?>"
                        ><?= $isFriend ? '✓ Priateľ' : '+ Pridať priateľa' ?></button>
                    <?php endif; ?>
                </div>
            </a>
            <div class="price-badge">
                <?= $post->getPrice() !== null ? e((string) $post->getPrice()) . ' €' : '-' ?>
            </div>
        </div>

        <section class="comments-section">
            <h3 class="comments-heading">Comments (<?= (int) ($totalComments ?? count($comments)) ?>)</h3>
            <div class="comments-list">
                <?php if (!empty($comments)) : ?>
                    <?php foreach ($comments as $comment) : ?>
                        <?php
                        $cAuthor = $comment->author();
                        $cAuthorName = $cAuthor ? $cAuthor->getShortName() : ('User #' . (int) $comment->getUserId());
                        $cAuthorInitials = $cAuthor
                            ? $cAuthor->getInitials()
                            : ('U' . (int) $comment->getUserId());
                        $canEditComment = ($currentUserId === $comment->getUserId()) || $isAdmin;
                        $toggleId = 'edit-comment-' . (int) $comment->getId();
                        ?>
                        <div class="comment-body">
                            <input type="checkbox" id="<?= $toggleId ?>" class="edit-toggle-checkbox">

                            <div class="comment-header">
                                <div class="comment-author-avatar">
                                    <?php if ($cAuthor && $cAuthor->getProfilePicPath()) : ?>
                                        <img src="<?= e($cAuthor->getProfilePicPath()) ?>" alt="Autor" class="avatar-img">
                                    <?php else : ?>
                                        <?= e($cAuthorInitials) ?>
                                    <?php endif; ?>
                                </div>
                                <span class="comment-author"><?= e($cAuthorName) ?></span>

                                <?php if ($canEditComment) : ?>
                                    <div class="comment-actions">
                                        <details class="comment-menu-details">
                                            <summary class="icon-button">⋮</summary>
                                            <div class="comment-dropdown-menu">
                                                <label for="<?= $toggleId ?>" class="comment-dropdown-item">Upraviť</label>
                                                <form method="post" action="<?= $link->url('post.deleteComment') ?>" class="comment-delete-form">
                                                    <input type="hidden" name="id" value="<?= $comment->getId() ?>">
                                                    <button type="submit" class="comment-dropdown-item text-danger"
                                                            onclick="return confirm('Naozaj chceš vymazať tento komentár?');">
                                                        Zmazať
                                                    </button>
                                                </form>
                                            </div>
                                        </details>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <p class="comment-text"><?= nl2br(e($comment->getContent())) ?></p>

                            <?php if ($canEditComment) : ?>
                                <form method="post" action="<?= $link->url('post.editComment') ?>" class="comment-edit-form">
                                    <input type="hidden" name="id" value="<?= $comment->getId() ?>">
                                    <textarea name="content" required><?= e($comment->getContent()) ?></textarea>
                                    <div class="edit-form-actions">
                                        <button type="submit" class="btn-save">Uložiť</button>
                                        <label for="<?= $toggleId ?>" class="btn-cancel">Zrušiť</label>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="no-comments">Zatiaľ žiadne komentáre.</p>
                <?php endif; ?>
            </div>
            <?php require __DIR__ . '/../Partials/_pagination.view.php'; ?>

            <form method="post" action="<?= $link->url('post.comment') ?>" class="comment-form">
                <input type="hidden" name="id" value="<?= $post->getId() ?>">
                <input type="text" name="content" class="comment-input" placeholder="Write a comment..." required />
                <button type="submit" class="comment-submit-button">Post</button>
            </form>
        </section>
    </article>
</div>