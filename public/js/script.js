document.addEventListener('DOMContentLoaded', () => {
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

    // 2. AJAX pridanie / odobranie priateľa (Friends, Detail aj Profil)
    document.addEventListener('click', async (e) => {
        const friendBtn = e.target.closest('.js-toggle-friend[data-user-id]');
        if (!friendBtn) return;

        e.stopPropagation();

        const url = friendBtn.dataset.friendUrl;
        const targetId = friendBtn.dataset.userId;
        if (!url || !targetId) return;

        friendBtn.disabled = true;
        try {
            const formData = new FormData();
            formData.append('user_id', targetId);

            const response = await fetch(url, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }
            const data = await response.json();

            if (document.getElementById('friendSearchInput')) {
                window.location.reload();
            } else {
                friendBtn.textContent = data.isFriend ? '✓ Priateľ' : '+ Pridať priateľa';
                friendBtn.disabled = false;
            }
        } catch (err) {
            console.error('Friend toggle error:', err);
            friendBtn.disabled = false;
        }
    });

    // 3. AJAX vyhľadávanie spolužiakov na stránke Friends
    const friendSearchInput = document.getElementById('friendSearchInput');
    const friendSearchResults = document.getElementById('friendSearchResults');
    if (friendSearchInput && friendSearchResults) {
        let searchTimer = null;

        friendSearchInput.addEventListener('input', () => {
            clearTimeout(searchTimer);
            const query = friendSearchInput.value.trim();

            if (query.length < 2) {
                friendSearchResults.innerHTML = '';
                return;
            }

            searchTimer = setTimeout(async () => {
                try {
                    const searchUrl = `${friendSearchInput.dataset.searchUrl}&q=${encodeURIComponent(query)}`;
                    const res = await fetch(searchUrl, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    const users = await res.json();

                    friendSearchResults.innerHTML = '';
                    users.forEach((u) => {
                        const li = document.createElement('li');
                        li.className = 'friend-item';

                        const link = document.createElement('a');
                        link.href = u.profileUrl;
                        link.className = 'author-link friend-profile-link';

                        const pic = document.createElement('div');
                        pic.className = 'author-profile-pic';
                        if (u.profilePic) {
                            const img = document.createElement('img');
                            img.src = u.profilePic;
                            img.alt = u.shortName;
                            img.className = 'avatar-img';
                            pic.appendChild(img);
                        } else {
                            pic.textContent = u.initials;
                        }

                        const name = document.createElement('span');
                        name.className = 'author-name';
                        name.textContent = u.faculty ? `${u.shortName} • ${u.faculty}` : u.shortName;

                        link.append(pic, name);

                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'filter-button js-toggle-friend';
                        btn.dataset.friendUrl = friendSearchInput.dataset.toggleUrl;
                        btn.dataset.userId = String(u.id);
                        btn.textContent = u.isFriend ? '✓ Priateľ' : '+ Pridať';

                        li.append(link, btn);
                        friendSearchResults.appendChild(li);
                    });
                } catch (err) {
                    console.error('User search error:', err);
                }
            }, 250);
        });
    }

    // Kontrola pomeru strán obrázka + tlačidlo × na zrušenie výberu
    document.querySelectorAll('input[type="file"][data-ratio]').forEach((fileInput) => {
        const clearBtn = fileInput.closest('.file-input-row')?.querySelector('.btn-clear-file');

        clearBtn?.addEventListener('click', () => {
            fileInput.value = '';
            fileInput.setCustomValidity('');
            clearBtn.classList.add('is-hidden');
        });

        fileInput.addEventListener('change', () => {
            fileInput.setCustomValidity('');
            const file = fileInput.files?.[0];
            clearBtn?.classList.toggle('is-hidden', !file);

            if (!file || !file.type.startsWith('image/')) return;

            const expectedRatio = parseFloat(fileInput.dataset.ratio);
            const label = fileInput.dataset.ratioLabel || '';
            const url = URL.createObjectURL(file);
            const img = new Image();

            img.onload = () => {
                URL.revokeObjectURL(url);
                const actualRatio = img.naturalWidth / img.naturalHeight;
                if (Math.abs(actualRatio - expectedRatio) / expectedRatio > 0.05) {
                    fileInput.setCustomValidity(`Obrázok musí mať pomer strán ${label}.`);
                    fileInput.reportValidity();
                }
            };
            img.src = url;
        });
    });

    // Notifikácie: skrytie prečítaných + vynulovanie čísla po otvorení zvončeka
    const notifDropdown = document.querySelector('.notif-dropdown');
    if (notifDropdown) {
        const userId = notifDropdown.dataset.userId || '0';
        const storageKey = `sb_read_notifs_${userId}`;
        const seenKey = `sb_seen_notif_id_${userId}`;
        const notifItems = Array.from(notifDropdown.querySelectorAll('.notif-item'));
        const notifCountEl = notifDropdown.querySelector('.notif-count');
        const notifEmptyEl = notifDropdown.querySelector('.notif-empty');
        const markAllBtn = notifDropdown.querySelector('.notif-mark-all-btn');

        const getReadIds = () => {
            try {
                return JSON.parse(localStorage.getItem(storageKey) || '[]');
            } catch {
                return [];
            }
        };

        const saveReadIds = (ids) => {
            localStorage.setItem(storageKey, JSON.stringify([...new Set(ids)]));
        };

        const refreshNotifsUI = () => {
            const readIds = getReadIds();
            const seenId = parseInt(localStorage.getItem(seenKey) || '0', 10);
            let visibleCount = 0;
            let unseenBadgeCount = 0;

            notifItems.forEach((item) => {
                const id = item.dataset.notifId || '0';
                const isDismissed = readIds.includes(id);
                item.classList.toggle('is-hidden', isDismissed);
                if (!isDismissed) {
                    visibleCount++;
                    if (parseInt(id, 10) > seenId) {
                        unseenBadgeCount++;
                    }
                }
            });

            if (notifCountEl) {
                notifCountEl.textContent = String(unseenBadgeCount);
                notifCountEl.classList.toggle('is-hidden', unseenBadgeCount === 0);
            }
            markAllBtn?.classList.toggle('is-hidden', visibleCount === 0);
            notifEmptyEl?.classList.toggle('is-hidden', visibleCount > 0);
        };

        notifDropdown.addEventListener('toggle', () => {
            if (notifDropdown.open && notifItems.length > 0) {
                const maxId = Math.max(...notifItems.map((el) => parseInt(el.dataset.notifId || '0', 10)));
                localStorage.setItem(seenKey, String(maxId));
                refreshNotifsUI();
            }
        });

        notifItems.forEach((item) => {
            const id = item.dataset.notifId;
            item.querySelector('.notif-item-link')?.addEventListener('click', () => {
                const ids = getReadIds();
                ids.push(id);
                saveReadIds(ids);
            });

            item.querySelector('.notif-dismiss-btn')?.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const ids = getReadIds();
                ids.push(id);
                saveReadIds(ids);
                refreshNotifsUI();
            });
        });

        markAllBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const ids = getReadIds();
            notifItems.forEach((item) => ids.push(item.dataset.notifId));
            saveReadIds(ids);
            refreshNotifsUI();
        });

        refreshNotifsUI();
    }

    // 4. Filtre a triedenie (len na stránkach s #postGrid a #filtersPanel)
    const postGrid = document.getElementById('postGrid');
    const filtersPanel = document.getElementById('filtersPanel');
    if (!postGrid || !filtersPanel) {
        return;
    }

    const hideFiltersBtn = document.getElementById('hideFiltersBtn');
    const showFiltersBtn = document.getElementById('showFiltersBtn');
    const catAllCheckbox = document.querySelector('.filter-category-all');
    const catCheckboxes = Array.from(document.querySelectorAll('.filter-category'));
    const locAllCheckbox = document.querySelector('.filter-location-all');
    const locCheckboxes = Array.from(document.querySelectorAll('.filter-location'));
    const facultyFilter = document.getElementById('facultyFilter');
    const maxPriceInput = document.getElementById('maxPriceFilter');
    const dateFromInput = document.getElementById('dateFromFilter');
    const availableOnlyCheckbox = document.getElementById('availableOnlyFilter');
    const resetFiltersBtn = document.getElementById('resetFiltersBtn');
    const sortSelect = document.getElementById('sort');
    const resultsCounter = document.getElementById('resultsCounter');
    const noMatchMessage = document.getElementById('noMatchMessage');
    const activeFiltersContainer = document.getElementById('activeFilters');
    const friendItems = Array.from(document.querySelectorAll('.friend-item[data-user-id]'));

    let selectedFriendId = null;

    const toNumber = (val, fallback) => {
        const num = Number(val);
        return Number.isFinite(num) ? num : fallback;
    };

    const setFiltersVisible = (visible) => {
        filtersPanel.classList.toggle('is-hidden', !visible);
        showFiltersBtn?.classList.toggle('is-hidden', visible);
    };

    setFiltersVisible(true);
    hideFiltersBtn?.addEventListener('click', () => setFiltersVisible(false));
    showFiltersBtn?.addEventListener('click', () => setFiltersVisible(true));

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

    friendItems.forEach((item) => {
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

        if (facultyFilter && facultyFilter.value !== '') {
            hasAnyFilter = true;
            addTag(`Fakulta: ${facultyFilter.value}`, () => {
                facultyFilter.value = '';
                applyFiltersAndSort();
            });
        }

        if (maxPriceInput && maxPriceInput.value !== '') {
            hasAnyFilter = true;
            addTag(`Max: ${maxPriceInput.value} €`, () => {
                maxPriceInput.value = '';
                applyFiltersAndSort();
            });
        }

        if (dateFromInput && dateFromInput.value !== '') {
            hasAnyFilter = true;
            addTag(`Od: ${dateFromInput.value}`, () => {
                dateFromInput.value = '';
                applyFiltersAndSort();
            });
        }

        if (availableOnlyCheckbox && availableOnlyCheckbox.checked) {
            hasAnyFilter = true;
            addTag('Available Only', () => {
                availableOnlyCheckbox.checked = false;
                applyFiltersAndSort();
            });
        }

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

        if (!hasAnyFilter) {
            addTag('Všetko');
        }
    };

    const applyFiltersAndSort = () => {
        const posts = Array.from(postGrid.querySelectorAll('.post'));

        const activeCategories = catCheckboxes
            .filter((cb) => cb.checked)
            .map((cb) => cb.value);

        const activeLocations = locCheckboxes
            .filter((cb) => cb.checked)
            .map((cb) => cb.value.trim().toLowerCase());

        const selectedFaculty = facultyFilter ? facultyFilter.value.trim() : '';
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
            const postFaculty = (post.dataset.faculty || '').trim();
            const postPrice = toNumber(post.dataset.price, -1);
            const postDate = post.dataset.date || '';
            const postCapacity = toNumber(post.dataset.capacity, 0);
            const postUserId = post.dataset.userId || '';

            let matches = true;

            if (activeCategories.length > 0 && !activeCategories.includes(postCat)) {
                matches = false;
            }
            if (activeLocations.length > 0 && !activeLocations.includes(postLoc)) {
                matches = false;
            }
            if (selectedFaculty !== '' && postFaculty !== selectedFaculty) {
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

            post.classList.toggle('is-hidden', !matches);
            if (matches) visibleCount++;
        });

        const sortMode = sortSelect ? sortSelect.value : 'newest';
        posts.sort((a, b) => {
            const tsA = toNumber(a.dataset.timestamp, 0);
            const tsB = toNumber(b.dataset.timestamp, 0);
            const priceA = toNumber(a.dataset.price, -1);
            const priceB = toNumber(b.dataset.price, -1);

            if (sortMode === 'oldest') return tsA - tsB;
            if (sortMode === 'price-asc') return priceA - priceB;
            if (sortMode === 'price-desc') return priceB - priceA;
            return tsB - tsA;
        });

        posts.forEach((post) => postGrid.appendChild(post));

        const hasClientFilter =
            activeCategories.length > 0 ||
            activeLocations.length > 0 ||
            selectedFaculty !== '' ||
            maxPrice !== null ||
            dateFrom !== null ||
            availableOnly;

        if (resultsCounter) {
            const total = resultsCounter.dataset.total;
            resultsCounter.textContent = (!hasClientFilter && total)
                ? `Na strane: ${visibleCount} (celkom: ${total})`
                : `Zhodných na strane: ${visibleCount}`;
        }
        noMatchMessage?.classList.toggle('is-hidden', visibleCount > 0);
        document.querySelector('.pagination')?.classList.toggle('is-hidden', visibleCount === 0);
        renderActiveFilters();
    };

    facultyFilter?.addEventListener('change', applyFiltersAndSort);
    maxPriceInput?.addEventListener('input', applyFiltersAndSort);
    dateFromInput?.addEventListener('change', applyFiltersAndSort);
    availableOnlyCheckbox?.addEventListener('change', applyFiltersAndSort);
    sortSelect?.addEventListener('change', applyFiltersAndSort);

    resetFiltersBtn?.addEventListener('click', () => {
        if (catAllCheckbox) catAllCheckbox.checked = true;
        catCheckboxes.forEach((cb) => { cb.checked = false; });

        if (locAllCheckbox) locAllCheckbox.checked = true;
        locCheckboxes.forEach((cb) => { cb.checked = false; });

        if (facultyFilter) facultyFilter.value = '';
        if (maxPriceInput) maxPriceInput.value = '';
        if (dateFromInput) dateFromInput.value = '';
        if (availableOnlyCheckbox) availableOnlyCheckbox.checked = false;
        if (sortSelect) sortSelect.value = 'newest';

        selectedFriendId = null;
        friendItems.forEach((el) => el.classList.remove('active'));

        applyFiltersAndSort();
    });

    applyFiltersAndSort();
});