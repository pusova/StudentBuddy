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