document.addEventListener('DOMContentLoaded', () => {
    const postGrid = document.getElementById('postGrid');
    const filtersPanel = document.getElementById('filtersPanel');
    
    // 1. AJAX prepínanie obľúbených príspevkov (🤍 / ❤️)
    document.addEventListener('click', async (e) => {
        const favBtn = e.target.closest('.favourite[data-post-id]');
        if (!favBtn) return;

        const url = favBtn.dataset.reactionUrl;
        const postId = favBtn.dataset.postId;
        if (!url || !postId) return;

        favBtn.disabled = true;
        try {
            const formData = new FormData();
            formData.append('id', postId);

            const response = await fetch(url, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!response.ok) {
                throw new Error('Chyba servera: ' + response.status);
            }
            const data = await response.json();
            favBtn.textContent = data.liked ? '❤️' : '🤍';
            favBtn.classList.toggle('is-liked', Boolean(data.liked));
        } catch (err) {
            console.error('Reaction error:', err);
        } finally {
            favBtn.disabled = false;
        }
    });

    // Ak nie sme na stránke s feedom/filtrami (napr. detail alebo formulár), skript bezpečne skončí
    if (!postGrid || !filtersPanel) {
        return;
    }

    const hideFiltersBtn = document.getElementById('hideFiltersBtn');
    const showFiltersBtn = document.getElementById('showFiltersBtn');
    const catAllCheckbox = document.querySelector('.filter-category-all');
    const catCheckboxes = Array.from(document.querySelectorAll('.filter-category'));
    const locAllCheckbox = document.querySelector('.filter-location-all');
    const locCheckboxes = Array.from(document.querySelectorAll('.filter-location'));
    const maxPriceInput = document.getElementById('maxPriceFilter');
    const dateFromInput = document.getElementById('dateFromFilter');
    const availableOnlyCheckbox = document.getElementById('availableOnlyFilter');
    const resetFiltersBtn = document.getElementById('resetFiltersBtn');
    const sortSelect = document.getElementById('sort');
    const resultsCounter = document.getElementById('resultsCounter');
    const noMatchMessage = document.getElementById('noMatchMessage');
    const friendItems = Array.from(document.querySelectorAll('.friend-item[data-user-id]'));
    const activeFiltersContainer = document.getElementById('activeFilters');

    let selectedFriendId = null;

    // Zobrazenie / skrytie bočného panela filtrov
    const setFiltersVisible = (visible) => {
        filtersPanel.style.display = visible ? '' : 'none';
        if (showFiltersBtn) {
            showFiltersBtn.style.display = visible ? 'none' : 'inline-flex';
        }
    };

    setFiltersVisible(true);
    hideFiltersBtn?.addEventListener('click', () => setFiltersVisible(false));
    showFiltersBtn?.addEventListener('click', () => setFiltersVisible(true));

    // Synchronizácia "All" checkboxu s konkrétnymi checkboxmi
    const bindGroupAll = (allBox, itemBoxes) => {
        if (!allBox) return;

        allBox.addEventListener('change', () => {
            if (allBox.checked) {
                itemBoxes.forEach((cb) => { cb.checked = false; });
            }
            applyFiltersAndSort();
        });

        itemBoxes.forEach((cb) => {
            cb.addEventListener('change', () => {
                const anyChecked = itemBoxes.some((item) => item.checked);
                allBox.checked = !anyChecked;
                applyFiltersAndSort();
            });
        });
    };

    bindGroupAll(catAllCheckbox, catCheckboxes);
    bindGroupAll(locAllCheckbox, locCheckboxes);

    // Filtrovanie kliknutím na kamaráta (aktívne len na stránke Friends)
    friendItems.forEach((item) => {
        item.style.cursor = 'pointer';
        item.addEventListener('click', () => {
            const clickedId = item.dataset.userId;
            if (selectedFriendId === clickedId) {
                selectedFriendId = null;
                item.classList.remove('active');
            } else {
                selectedFriendId = clickedId;
                friendItems.forEach((el) => el.classList.remove('active'));
                item.classList.add('active');
            }
            applyFiltersAndSort();
        });
    });

    const renderActiveFilters = () => {
        if (!activeFiltersContainer) return;
        activeFiltersContainer.innerHTML = '';

        const addTag = (label, onRemove = null) => {
            const tag = document.createElement('span');
            tag.className = 'filter-tag';
            tag.textContent = label;

            if (onRemove) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = '×';
                btn.title = 'Odstrániť filter';
                btn.addEventListener('click', onRemove);
                tag.appendChild(btn);
            }

            activeFiltersContainer.appendChild(tag);
        };

        let hasAnyFilter = false;

        // Kategórie
        catCheckboxes.forEach((cb) => {
            if (!cb.checked) return;
            hasAnyFilter = true;
            const label = cb.parentElement?.textContent?.trim() || cb.value;
            addTag(label, () => {
                cb.checked = false;
                if (catAllCheckbox) {
                    catAllCheckbox.checked = !catCheckboxes.some((item) => item.checked);
                }
                applyFiltersAndSort();
            });
        });

        // Lokality (Žilina, Veľký Diel, Hliny, FPEDAS...)
        locCheckboxes.forEach((cb) => {
            if (!cb.checked) return;
            hasAnyFilter = true;
            const label = cb.parentElement?.textContent?.trim() || cb.value;
            addTag(label, () => {
                cb.checked = false;
                if (locAllCheckbox) {
                    locAllCheckbox.checked = !locCheckboxes.some((item) => item.checked);
                }
                applyFiltersAndSort();
            });
        });

        // Max cena
        if (maxPriceInput && maxPriceInput.value !== '') {
            hasAnyFilter = true;
            addTag(`Max: ${maxPriceInput.value} €`, () => {
                maxPriceInput.value = '';
                applyFiltersAndSort();
            });
        }

        // Dátum od
        if (dateFromInput && dateFromInput.value !== '') {
            hasAnyFilter = true;
            addTag(`Od: ${dateFromInput.value}`, () => {
                dateFromInput.value = '';
                applyFiltersAndSort();
            });
        }

        // Available Only
        if (availableOnlyCheckbox && availableOnlyCheckbox.checked) {
            hasAnyFilter = true;
            addTag('Available Only', () => {
                availableOnlyCheckbox.checked = false;
                applyFiltersAndSort();
            });
        }

        // Vybraný kamarát (na stránke Friends)
        if (selectedFriendId !== null) {
            hasAnyFilter = true;
            const activeFriend = friendItems.find((el) => el.dataset.userId === selectedFriendId);
            const friendName = activeFriend?.querySelector('.author-name')?.textContent?.trim() || `#${selectedFriendId}`;
            addTag(`Priateľ: ${friendName}`, () => {
                selectedFriendId = null;
                friendItems.forEach((el) => el.classList.remove('active'));
                applyFiltersAndSort();
            });
        }

        // Ak nie je aktívny žiadny konkrétny filter
        if (!hasAnyFilter) {
            addTag('Všetko');
        }
    };

    // Hlavná funkcia pre filtrovanie a triedenie
    const applyFiltersAndSort = () => {
        const posts = Array.from(postGrid.querySelectorAll('.post'));

        const activeCategories = catCheckboxes
            .filter((cb) => cb.checked)
            .map((cb) => cb.value);

        const activeLocations = locCheckboxes
            .filter((cb) => cb.checked)
            .map((cb) => cb.value.trim().toLowerCase());

        const maxPrice = maxPriceInput && maxPriceInput.value !== ''
            ? parseFloat(maxPriceInput.value)
            : null;

        const dateFrom = dateFromInput && dateFromInput.value !== ''
            ? dateFromInput.value
            : null;

        const availableOnly = availableOnlyCheckbox ? availableOnlyCheckbox.checked : false;

        let visibleCount = 0;

        posts.forEach((post) => {
            const postCat = post.dataset.category || '';
            const postLoc = (post.dataset.location || '').trim().toLowerCase();
            const postPrice = parseFloat(post.dataset.price ?? '-1');
            const postDate = post.dataset.date || '';
            const postCapacity = parseInt(post.dataset.capacity ?? '0', 10);
            const postUserId = post.dataset.userId || '';

            let matches = true;

            if (activeCategories.length > 0 && !activeCategories.includes(postCat)) {
                matches = false;
            }
            if (activeLocations.length > 0 && !activeLocations.some((loc) => postLoc.includes(loc))) {
                matches = false;
            }
            if (maxPrice !== null && (postPrice < 0 || postPrice > maxPrice)) {
                matches = false;
            }
            if (dateFrom !== null && (!postDate || postDate < dateFrom)) {
                matches = false;
            }
            if (availableOnly && postCapacity <= 0) {
                matches = false;
            }
            if (selectedFriendId !== null && postUserId !== selectedFriendId) {
                matches = false;
            }

            post.style.display = matches ? '' : 'none';
            if (matches) visibleCount++;
        });

        // Triedenie kariet
        const toNumber = (val, fallback) => {
            const num = Number(val);
            return Number.isFinite(num) ? num : fallback;
        };

        const sortMode = sortSelect ? sortSelect.value : 'newest';
        posts.sort((a, b) => {
            const tsA = toNumber(a.dataset.timestamp, 0);
            const tsB = toNumber(b.dataset.timestamp, 0);
            const priceA = toNumber(a.dataset.price, -1);
            const priceB = toNumber(b.dataset.price, -1);

            if (sortMode === 'oldest') return tsA - tsB;
            if (sortMode === 'price-asc') {
                return priceA - priceB;
            }
            if (sortMode === 'price-desc') {
                return priceB - priceA;
            }
            return tsB - tsA; // newest
        });

        posts.forEach((post) => postGrid.appendChild(post));

        if (resultsCounter) {
            resultsCounter.textContent = `Zobrazené: ${visibleCount}`;
        }
        if (noMatchMessage) {
            noMatchMessage.style.display = visibleCount === 0 ? 'block' : 'none';
        }
        renderActiveFilters();
    };

    // Ostatné event listenery
    maxPriceInput?.addEventListener('input', applyFiltersAndSort);
    dateFromInput?.addEventListener('change', applyFiltersAndSort);
    availableOnlyCheckbox?.addEventListener('change', applyFiltersAndSort);
    sortSelect?.addEventListener('change', applyFiltersAndSort);

    resetFiltersBtn?.addEventListener('click', () => {
        if (catAllCheckbox) catAllCheckbox.checked = true;
        catCheckboxes.forEach((cb) => { cb.checked = false; });

        if (locAllCheckbox) locAllCheckbox.checked = true;
        locCheckboxes.forEach((cb) => { cb.checked = false; });

        if (maxPriceInput) maxPriceInput.value = '';
        if (dateFromInput) dateFromInput.value = '';
        if (availableOnlyCheckbox) availableOnlyCheckbox.checked = false;
        if (sortSelect) sortSelect.value = 'newest';

        selectedFriendId = null;
        friendItems.forEach((el) => el.classList.remove('active'));

        applyFiltersAndSort();
    });

    // Počiatočné spočítanie a zoradenie
    applyFiltersAndSort();
});