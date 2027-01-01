<?php
use App\Models\Category;

/** @var \Framework\Auth\AppUser $user */

$categories = Category::getAll(null, [], 'id ASC');

$locationsMap = [];
foreach ($posts ?? [] as $post) {
    $rawLoc = trim($post->getLocation());
    if ($rawLoc !== '') {
        $key = mb_strtolower($rawLoc);
        if (!isset($locationsMap[$key])) {
            $locationsMap[$key] = $rawLoc;
        }
    }
}
natcasesort($locationsMap);
?>

<aside class="filters-panel" id="filtersPanel">
    <div class="hide-filters">
        <button type="button" class="filter-button" id="hideFiltersBtn" title="Hide filters">
            Hide Filters
        </button>
    </div>

    <div class="filter-group">
        <h3>Category</h3>
        <label><input type="checkbox" class="filter-category-all" checked /> All</label>
        <?php foreach ($categories as $cat) : ?>
            <label>
                <input type="checkbox" class="filter-category" value="<?= (int) $cat->getId() ?>" />
                <?= e($cat->getDisplayLabel()) ?>
            </label>
        <?php endforeach; ?>
    </div>

    <?php
    $locationsMap = [];
    foreach ($posts ?? [] as $post) {
        $rawLoc = trim($post->getLocation());
        if ($rawLoc !== '') {
            $key = mb_strtolower($rawLoc);
            if (!isset($locationsMap[$key])) {
                $locationsMap[$key] = $rawLoc;
            }
        }
    }
    natcasesort($locationsMap);
    ?>

    <div class="filter-group">
        <h3>Location</h3>
        <label><input type="checkbox" class="filter-location-all" checked /> All</label>
        <?php foreach ($locationsMap as $locKey => $locLabel) : ?>
            <label>
                <input type="checkbox" class="filter-location" value="<?= e($locKey) ?>" />
                <?= e($locLabel) ?>
            </label>
        <?php endforeach; ?>
    </div>

    <div class="filter-group">
        <h3>Faculty</h3>
        <select id="facultyFilter" class="filter-control">
            <option value="">All</option>
            <?php foreach (\App\Models\User::FACULTIES as $fac) : ?>
                <option value="<?= e($fac) ?>"><?= e($fac) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="filter-group">
        <h3>Max price (€)</h3>
        <input type="number" id="maxPriceFilter" class="filter-control" min="0" step="0.5" placeholder="Napr. 10" />
    </div>

    <div class="filter-group">
        <h3>Date from</h3>
        <input type="date" id="dateFromFilter" class="filter-control" />
    </div>

    <div class="filter-group">
        <label><input type="checkbox" id="availableOnlyFilter" /> Available Only</label>
    </div>

    <button type="button" class="reset-filter-btn" id="resetFiltersBtn">Reset Filter</button>
</aside>