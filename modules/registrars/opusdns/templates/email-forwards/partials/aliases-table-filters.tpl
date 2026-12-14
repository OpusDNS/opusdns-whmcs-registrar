<div class="filter-item filter-search" style="min-width: 280px;">
    <div class="input-group">
        <input type="text" class="form-control" placeholder="{$LANG.opusdns.email_forwards.filters.search_placeholder}" x-model="searchQuery" :disabled="loading" :class="{ 'rounded-right': !searchQuery }">
        <div class="input-group-append" x-show="searchQuery" x-cloak>
            <button type="button" class="btn btn-outline-secondary" x-on:click="searchQuery = ''" title="{$LANG.opusdns.email_forwards.filters.clear}" :disabled="loading">
                <i class="far fa-times"></i>
            </button>
        </div>
    </div>
</div>
