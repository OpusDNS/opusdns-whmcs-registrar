<div class="filter-item filter-search" style="min-width: 280px;">
    <div class="input-group">
        <input type="text" class="form-control" placeholder="{$LANG.opusdns.dns_zone.forwards.filters.search_placeholder}" x-model="forwardsSearchQuery" :disabled="forwardsLoading" :class="{ 'rounded-right': !forwardsSearchQuery }">
        <div class="input-group-append" x-show="forwardsSearchQuery" x-cloak>
            <button type="button" class="btn btn-outline-secondary" x-on:click="forwardsSearchQuery = ''" title="Clear" :disabled="forwardsLoading">
                <i class="far fa-times"></i>
            </button>
        </div>
    </div>
</div>
