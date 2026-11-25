<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Post $post */
/** @var \App\Models\Comment[] $comments */

$categoryLabel = match ($post->getCategoryId()) {
    1 => '🚗 ODVOZ',
    2 => '🎉 EVENTY',
    3 => '📦 POŽIČOVŇA',
    default => '📌 PRÍSPEVOK',
};
$dateTimestamp = strtotime($post->getDatePlanned()) ?: 0;
$capacityValue = (int) ($post->getCapacity() ?? 0);
?>

<div class="post-detail-wrapper">
    <article class="post-detail-card">
        <div class="post-detail-header">
            <span class="category-badge"><?= $categoryLabel ?></span>
            <div class="post-detail-actions">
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
            </div>
        </div>

        <div class="post-detail-image-container">
            <img src="<?= htmlspecialchars($post->getPhotoPath() ?: 'images/placeholder1.jpg') ?>"
                 alt="Placeholder Image" class="post-detail-image" />
        </div>

        <div class="post-detail-content">
            <h2 class="post-detail-title"><?= htmlspecialchars($post->getTitle()) ?></h2>

            <?php if ($post->getDescription() !== '') : ?>
                <p class="post-detail-description"><?= nl2br(htmlspecialchars($post->getDescription())) ?></p>
            <?php endif; ?>

            <div class="post-detail-meta">
                <?php if ($dateTimestamp) : ?>
                    <span>📅 <?= htmlspecialchars(date('d M Y', $dateTimestamp)) ?></span>
                    <?php
                    $time = date('H:i', $dateTimestamp);
                    if ($time !== '00:00') :
                        ?>
                        <span>🕒 <?= htmlspecialchars($time) ?></span>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <div class="post-detail-tags">
                <span class="info-tag">📍 <?= htmlspecialchars($post->getLocation()) ?></span>
                <?php if ($capacityValue > 0) : ?>
                    <span class="info-tag"><?= $capacityValue ?> miest</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="post-detail-footer">
            <div class="author-box">
                <div class="author-avatar">SB</div>
                <!-- // TODO: Doplniť meno a fakultu používateľa po vytvorení tabuľky používateľov -->
                <span class="author-details">User #<?= (int) $post->getUserId() ?></span>
            </div>
            <div class="price-badge">
                <?= $post->getPrice() !== null ? htmlspecialchars((string) $post->getPrice()) . ' €' : '-' ?>
            </div>
        </div>

        <section class="comments-section">
            <h3 class="comments-heading">Comments (<?= count($comments) ?>)</h3>

            <div class="comments-list">
                <?php if (!empty($comments)) : ?>
                    <?php foreach ($comments as $comment) : ?>
                        <div class="comment-body">
                            <div class="comment-header">
                                <div class="comment-author-avatar">U<?= (int) $comment->getUserId() ?></div>
                                <!-- // TODO: Nahradiť menom používateľa po vytvorení tabuľky používateľov -->
                                <span class="comment-author">User #<?= (int) $comment->getUserId() ?></span>

                                <div class="comment-actions">
                                    <details class="comment-menu-details">
                                        <summary class="icon-button">⋮</summary>
                                        <div class="comment-dropdown-menu">
                                            <a href="<?= $link->url('post.editComment', ['id' => $comment->getId()]) ?>"
                                               class="comment-dropdown-item">Upraviť</a>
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
                            </div>

                            <p class="comment-text"><?= nl2br(htmlspecialchars($comment->getContent())) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="no-comments">Zatiaľ žiadne komentáre.</p>
                <?php endif; ?>
            </div>

            <form method="post" action="<?= $link->url('post.comment') ?>" class="comment-form">
                <input type="hidden" name="id" value="<?= $post->getId() ?>">
                <input type="text" name="content" class="comment-input" placeholder="Write a comment..." required />
                <button type="submit" class="comment-submit-button">Post</button>
            </form>
        </section>
    </article>
</div>