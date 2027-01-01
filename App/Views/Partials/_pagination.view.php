<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var int $page */
/** @var int $totalPages */
/** @var string $paginationAction */
/** @var string|null $search */

if (($totalPages ?? 1) <= 1) {
    return;
}

$extraParams = $paginationParams ?? (!empty($search) ? ['q' => $search] : []);
?>
<nav class="pagination">
    <?php if ($page > 1) : ?>
        <a href="<?= $link->url($paginationAction, ['page' => $page - 1] + $extraParams) ?>" class="filter-button link-btn">« Predošlá</a>
    <?php endif; ?>

    <?php for ($p = 1; $p <= $totalPages; $p++) : ?>
        <a href="<?= $link->url($paginationAction, ['page' => $p] + $extraParams) ?>"
           class="filter-button link-btn pagination-link<?= $p === $page ? ' is-active' : '' ?>">
            <?= $p ?>
        </a>
    <?php endfor; ?>

    <?php if ($page < $totalPages) : ?>
        <a href="<?= $link->url($paginationAction, ['page' => $page + 1] + $extraParams) ?>" class="filter-button link-btn">Ďalšia »</a>
    <?php endif; ?>
</nav>