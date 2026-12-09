<section>
    <h5 class="mb-3">{$LANG.opusdns.dns_zone.forwards.title}</h5>
    <div class="position-relative">
        <div class="loading-overlay" x-show="forwardsLoading" x-cloak>
            {include file="modules/registrars/opusdns/templates/partials/spinner.tpl" class="text-primary"}
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            {include file="modules/registrars/opusdns/templates/dns-zone/partials/forwards-table-filters.tpl"}
            <div class="ml-2">
                <button type="button" class="btn btn-primary" x-show="selectedForwards.length === 0" x-on:click="openForwardAddModal()" :disabled="forwardsLoading">
                    <i class="far fa-plus fa-sm mr-1"></i> {$LANG.opusdns.dns_zone.forwards.actions.add}
                </button>
                <button type="button" class="btn btn-danger" x-show="selectedForwards.length > 0" x-cloak x-on:click="confirmDeleteForwards()" :disabled="forwardsLoading">
                    <i class="far fa-trash-alt fa-sm mr-1"></i>
                    <span x-text="'{$LANG.opusdns.dns_zone.actions.delete_selected}'.replace('%d', selectedForwards.length)"></span>
                </button>
            </div>
        </div>
        <div class="table-responsive border rounded">
            <table class="table dns-table my-0 py-0">
                {include file="modules/registrars/opusdns/templates/dns-zone/partials/forwards-table-header.tpl"}
                <tbody>
                    <tr x-show="!forwardsLoading && forwardRedirects.length === 0" x-cloak>
                        <td colspan="6" class="text-center py-4 bg-white small">
                            <h6>{$LANG.opusdns.dns_zone.forwards.empty.title}</h6>
                            <p class="text-muted mb-0">{$LANG.opusdns.dns_zone.forwards.empty.desc}</p>
                        </td>
                    </tr>
                    <tr x-show="!forwardsLoading && forwardRedirects.length > 0 && filteredForwardRedirects().length === 0" x-cloak>
                        <td colspan="6" class="text-center py-4 bg-white small">
                            <h6 class="mb-0">{$LANG.opusdns.dns_zone.forwards.empty.no_match}</h6>
                        </td>
                    </tr>
                    <tr x-show="forwardsLoading && forwardRedirects.length === 0" x-cloak>
                        <td colspan="6">&nbsp;</td>
                    </tr>
                    <template x-for="redirect in filteredForwardRedirects()" :key="redirect.source">
                        {include file="modules/registrars/opusdns/templates/dns-zone/partials/forwards-table-row.tpl"}
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</section>
