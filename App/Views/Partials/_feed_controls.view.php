<?php
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="feed-controls">
    <div class="top-row">
        <div class="filter-container">
            <button type="button" class="filter-button" id="showFiltersBtn" title="Show filters">
                Show filters
            </button>
        </div>
        
        <?php
        $currentAction = $paginationAction ?? 'home.index';
        [$searchController, $searchMethod] = array_pad(explode('.', $currentAction, 2), 2, 'index');
        ?>
        <form method="get" action="?" class="feed-search-form">
            <input type="hidden" name="c" value="<?= e($searchController) ?>">
            <?php if ($searchMethod !== 'index') : ?>
                <input type="hidden" name="a" value="<?= e($searchMethod) ?>">
            <?php endif; ?>
            <input type="search" name="q" id="feedSearchInput" class="filter-control"
                   placeholder="Hľadať príspevok, trasu, lokalitu..."
                   value="<?= e($search ?? '') ?>">
            <button type="submit" class="filter-button">Hľadať</button>
            <?php if (!empty($search)) : ?>
                <a href="<?= $link->url($currentAction) ?>" class="filter-button link-btn">Zrušiť</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="bottom-row">
        <div class="active-filters" id="activeFilters"></div>
        <div class="results-counter" id="resultsCounter" data-total="<?=  (int) ($totalPosts ?? count($posts ?? [])) ?>">Načítané: 0</div>
        <div class="sort-container" title="Sort by">
            <label for="sort">Zoradiť podľa:</label>
            <select id="sort">
                <option value="newest">Newest</option>
                <option value="oldest">Oldest</option>
                <option value="price-asc">Price: ^</option>
                <option value="price-desc">Price: v</option>
            </select>
        </div>
    </div>
</div>