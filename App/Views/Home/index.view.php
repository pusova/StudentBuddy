<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Post[] $posts */
?>

<div class="app-container">
    <aside class="filters-panel" id="filtersPanel">
        <div class="hide-filters">
            <button type="button" class="filter-button" id="hideFiltersBtn" title="Hide filters">
                Hide Filters
            </button>
        </div>

        <div class="filter-group">
            <h3>Category</h3>
            <label><input type="checkbox" class="filter-category-all" checked /> All</label>
            <label><input type="checkbox" class="filter-category" value="1" /> 🚗 ODVOZ</label>
            <label><input type="checkbox" class="filter-category" value="2" /> 🎉 EVENTY</label>
            <label><input type="checkbox" class="filter-category" value="3" /> 📦 POŽIČOVŇA</label>
        </div>

        <div class="filter-group">
            <h3>Location</h3>
            <label><input type="checkbox" class="filter-location-all" checked /> All</label>
            <label><input type="checkbox" class="filter-location" value="Žilina" /> Žilina</label>
            <label><input type="checkbox" class="filter-location" value="Veľký Diel" /> Veľký Diel</label>
            <label><input type="checkbox" class="filter-location" value="Hliny" /> Hliny</label>
            <label><input type="checkbox" class="filter-location" value="FPEDAS" /> FPEDAS</label>
        </div>

        <div class="filter-group">
            <h3>Faculty</h3>
            <!-- // TODO: Napojiť na používateľov/fakultu, keď bude existovať tabuľka/model používateľov -->
            <select id="facultyFilter" class="filter-control" disabled title="Doplní sa po pridaní používateľov">
                <option value="">All (soon)</option>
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

    <main class="app-main">
        <section class="hero-section">
            <h2>Tvoj kampus, prepojený.</h2>
            <p>Zdieľaj jazdu, požičaj, čo potrebuješ, alebo sa spoznaj nových ľudí.</p>
        </section>

        <div class="feed-controls">
            <div class="filter-container">
                <button type="button" class="filter-button" id="showFiltersBtn" title="Show filters">
                    Show filters
                </button>
            </div>
            <div class="bottom-row">
                <div class="results-counter" id="resultsCounter">Zobrazené: 0</div>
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

        <div class="main">
            <div class="post-grid" id="postGrid">
                <?php if (!empty($posts)) : ?>
                    <?php foreach ($posts as $post) : ?>
                        <?php
                        $categoryName = match ($post->getCategoryId()) {
                            1 => '🚗 ODVOZ',
                            2 => '🎉 EVENTY',
                            3 => '📦 POŽIČOVŇA',
                            default => '📌 PRÍSPEVOK',
                        };
                        $priceValue = $post->getPrice() !== null ? (float) $post->getPrice() : -1;
                        $dateTimestamp = strtotime($post->getDatePlanned()) ?: 0;
                        $dateOnly = $dateTimestamp ? date('Y-m-d', $dateTimestamp) : '';
                        $capacityValue = (int) ($post->getCapacity() ?? 0);
                        ?>
                        <div
                            class="post"
                            data-category="<?= (int) $post->getCategoryId() ?>"
                            data-location="<?= htmlspecialchars(mb_strtolower(trim($post->getLocation()))) ?>"
                            data-price="<?= $priceValue ?>"
                            data-date="<?= htmlspecialchars($dateOnly) ?>"
                            data-timestamp="<?= $dateTimestamp ?>"
                            data-capacity="<?= $capacityValue ?>"
                        >
                            <div class="post-header">
                                <span class="badge category"><?= $categoryName ?></span>
                                <div class="post-actions">
                                    <button type="button" class="btn-icon favourite">🤍</button>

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
                                </div>
                            </div>

                            <a href="<?= $link->url('post.detail', ['id' => $post->getId()]) ?>" class="post-link">
                                <img src="<?= htmlspecialchars($post->getPhotoPath() ?: 'images/placeholder1.jpg') ?>"
                                     alt="Placeholder Image" class="post-image" />

                                <div class="post-body">
                                    <h3 class="post-title"><?= htmlspecialchars($post->getTitle()) ?></h3>

                                    <div class="post-meta">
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

                                    <div class="post-tags">
                                        <span class="tag">📍 <?= htmlspecialchars($post->getLocation()) ?></span>
                                        <?php if ($capacityValue > 0) : ?>
                                            <span class="tag"><?= $capacityValue ?> miest</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>

                            <div class="post-footer">
                                <div class="author-info">
                                    <div class="author-profile-pic">SB</div>
                                    <!-- // TODO: Doplniť meno a fakultu používateľa po vytvorení tabuľky používateľov -->
                                    <span class="author-name">User #<?= (int) $post->getUserId() ?></span>
                                </div>
                                <div class="price-tag">
                                    <?= $post->getPrice() !== null ? htmlspecialchars((string) $post->getPrice()) . ' €' : '-' ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p>Zatiaľ nemáš žiadne príspevky.</p>
                <?php endif; ?>
            </div>

            <p class="no-match-message" id="noMatchMessage" style="display: none;">
                Žiadne príspevky nezodpovedajú zvoleným filtrom.
            </p>
        </div>
    </main>
</div>