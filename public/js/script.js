function parseCardDataset(cardElement) {
    return {
        element: cardElement,
        category: String(cardElement.dataset.category || ''),
        location: String(cardElement.dataset.location || ''),
        price: Number(cardElement.dataset.price ?? -1),
        date: String(cardElement.dataset.date || ''),
        timestamp: Number(cardElement.dataset.timestamp || 0),
        capacity: Number(cardElement.dataset.capacity || 0),
    };
}

function matchesCriteria(item, criteria) {
    if (criteria.categories.length > 0 && !criteria.categories.includes(item.category)) {
        return false;
    }
    if (criteria.locations.length > 0 && !criteria.locations.includes(item.location)) {
        return false;
    }
    if (criteria.maxPrice !== null) {
        if (item.price < 0 || item.price > criteria.maxPrice) {
            return false;
        }
    }
    if (criteria.dateFrom && (!item.date || item.date < criteria.dateFrom)) {
        return false;
    }
    if (criteria.availableOnly && item.capacity <= 0) {
        return false;
    }
    return true;
}

function compareItems(a, b, sortBy) {
    switch (sortBy) {
        case 'oldest':
            return a.timestamp - b.timestamp;
        case 'price-asc':
            return (a.price < 0 ? Number.MAX_VALUE : a.price) - (b.price < 0 ? Number.MAX_VALUE : b.price);
        case 'price-desc':
            return b.price - a.price;
        case 'newest':
        default:
            return b.timestamp - a.timestamp;
    }
}

class FeedFilterManager {
    constructor(gridSelector) {
        this.gridElement = document.querySelector(gridSelector);
        this.panelElement = document.getElementById('filtersPanel');
        this.hideBtn = document.getElementById('hideFiltersBtn');
        this.showBtn = document.getElementById('showFiltersBtn');
        this.resetBtn = document.getElementById('resetFiltersBtn');
        this.sortSelect = document.getElementById('sort');
        this.maxPriceInput = document.getElementById('maxPriceFilter');
        this.dateFromInput = document.getElementById('dateFromFilter');
        this.availableOnlyInput = document.getElementById('availableOnlyFilter');
        this.counterElement = document.getElementById('resultsCounter');
        this.noMatchElement = document.getElementById('noMatchMessage');
        this.categoryAllCheckbox = document.querySelector('.filter-category-all');
        this.locationAllCheckbox = document.querySelector('.filter-location-all');
        this.categoryCheckboxes = Array.from(document.querySelectorAll('.filter-category'));
        this.locationCheckboxes = Array.from(document.querySelectorAll('.filter-location'));

        this.items = this.gridElement
            ? Array.from(this.gridElement.querySelectorAll('.post')).map(parseCardDataset)
            : [];
    }

    init() {
        if (!this.gridElement || this.items.length === 0) {
            this.updateCounter(0);
            return;
        }
        this.bindEvents();
        this.applyFiltersAndSort();
    }

    syncGroupAll(allCheckbox, itemCheckboxes, changedTarget) {
        if (!allCheckbox) {
            return;
        }

        if (changedTarget === allCheckbox) {
            if (allCheckbox.checked) {
                itemCheckboxes.forEach((cb) => {
                    cb.checked = false;
                });
            } else {
                const anyChecked = itemCheckboxes.some((cb) => cb.checked);
                if (!anyChecked) {
                    allCheckbox.checked = true;
                }
            }
            return;
        }

        const anyItemChecked = itemCheckboxes.some((cb) => cb.checked);
        allCheckbox.checked = !anyItemChecked;
    }

    bindEvents() {
        const triggerUpdate = () => this.applyFiltersAndSort();

        if (this.categoryAllCheckbox) {
            this.categoryAllCheckbox.addEventListener('change', () => {
                this.syncGroupAll(this.categoryAllCheckbox, this.categoryCheckboxes, this.categoryAllCheckbox);
                triggerUpdate();
            });
        }

        this.categoryCheckboxes.forEach((cb) => {
            cb.addEventListener('change', () => {
                this.syncGroupAll(this.categoryAllCheckbox, this.categoryCheckboxes, cb);
                triggerUpdate();
            });
        });

        if (this.locationAllCheckbox) {
            this.locationAllCheckbox.addEventListener('change', () => {
                this.syncGroupAll(this.locationAllCheckbox, this.locationCheckboxes, this.locationAllCheckbox);
                triggerUpdate();
            });
        }

        this.locationCheckboxes.forEach((cb) => {
            cb.addEventListener('change', () => {
                this.syncGroupAll(this.locationAllCheckbox, this.locationCheckboxes, cb);
                triggerUpdate();
            });
        });

        if (this.maxPriceInput) {
            this.maxPriceInput.addEventListener('input', triggerUpdate);
        }
        if (this.dateFromInput) {
            this.dateFromInput.addEventListener('change', triggerUpdate);
        }
        if (this.availableOnlyInput) {
            this.availableOnlyInput.addEventListener('change', triggerUpdate);
        }
        if (this.sortSelect) {
            this.sortSelect.addEventListener('change', triggerUpdate);
        }
        if (this.resetBtn) {
            this.resetBtn.addEventListener('click', () => this.resetFilters());
        }
        if (this.hideBtn && this.panelElement) {
            this.hideBtn.addEventListener('click', () => {
                this.panelElement.style.display = 'none';
            });
        }
        if (this.showBtn && this.panelElement) {
            this.showBtn.addEventListener('click', () => {
                this.panelElement.style.display = '';
            });
        }
    }

    readCriteria() {
        const categories = this.categoryCheckboxes
            .filter((cb) => cb.checked)
            .map((cb) => cb.value);
        const locations = this.locationCheckboxes
            .filter((cb) => cb.checked)
            .map((cb) => cb.value.toLowerCase().trim());
        const rawPrice = this.maxPriceInput ? parseFloat(this.maxPriceInput.value) : NaN;

        return {
            categories,
            locations,
            maxPrice: !Number.isNaN(rawPrice) && rawPrice >= 0 ? rawPrice : null,
            dateFrom: this.dateFromInput ? this.dateFromInput.value : '',
            availableOnly: this.availableOnlyInput ? this.availableOnlyInput.checked : false,
            sortBy: this.sortSelect ? this.sortSelect.value : 'newest',
        };
    }

    resetFilters() {
        if (this.categoryAllCheckbox) {
            this.categoryAllCheckbox.checked = true;
        }
        if (this.locationAllCheckbox) {
            this.locationAllCheckbox.checked = true;
        }
        this.categoryCheckboxes.forEach((cb) => {
            cb.checked = false;
        });
        this.locationCheckboxes.forEach((cb) => {
            cb.checked = false;
        });
        if (this.maxPriceInput) {
            this.maxPriceInput.value = '';
        }
        if (this.dateFromInput) {
            this.dateFromInput.value = '';
        }
        if (this.availableOnlyInput) {
            this.availableOnlyInput.checked = false;
        }
        if (this.sortSelect) {
            this.sortSelect.value = 'newest';
        }
        this.applyFiltersAndSort();
    }

    applyFiltersAndSort() {
        const criteria = this.readCriteria();
        const sortedItems = [...this.items].sort((a, b) => compareItems(a, b, criteria.sortBy));
        let visibleCount = 0;

        sortedItems.forEach((item) => {
            this.gridElement.appendChild(item.element);
            const isVisible = matchesCriteria(item, criteria);
            item.element.style.display = isVisible ? '' : 'none';
            if (isVisible) {
                visibleCount += 1;
            }
        });

        this.updateCounter(visibleCount);
        if (this.noMatchElement) {
            this.noMatchElement.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    updateCounter(count) {
        if (this.counterElement) {
            this.counterElement.textContent = `Zobrazené: ${count}`;
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const manager = new FeedFilterManager('#postGrid');
    manager.init();
});