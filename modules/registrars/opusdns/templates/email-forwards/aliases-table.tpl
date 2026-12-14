<section>
    <h5 class="mb-1">{$LANG.opusdns.email_forwards.title}</h5>
    <p class="text-muted small mb-3">{$LANG.opusdns.email_forwards.description|replace:'%s':$domainHtml}</p>
    <div class="alert alert-warning small" x-show="!delegated" x-cloak>
        <i class="fas fa-exclamation-triangle mr-1"></i>
        {$LANG.opusdns.email_forwards.delegation_warning}
        <strong x-text="nameservers.join(', ')"></strong>
    </div>
    <div class="position-relative">
        <div class="loading-overlay" x-show="loading" x-cloak>
            {include file="modules/registrars/opusdns/templates/partials/spinner.tpl" class="text-primary"}
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            {include file="modules/registrars/opusdns/templates/email-forwards/partials/aliases-table-filters.tpl"}
            <div class="ml-2">
                <button type="button" class="btn btn-primary" x-show="selectedAddresses.length === 0" x-on:click="openAliasAddModal()" :disabled="loading">
                    <i class="far fa-plus fa-sm mr-1"></i> {$LANG.opusdns.email_forwards.actions.add}
                </button>
                <button type="button" class="btn btn-danger" x-show="selectedAddresses.length > 0" x-cloak x-on:click="confirmDeleteAliases()" :disabled="loading">
                    <i class="far fa-trash-alt fa-sm mr-1"></i>
                    <span x-text="'{$LANG.opusdns.email_forwards.actions.delete_selected}'.replace('%d', selectedAddresses.length)"></span>
                </button>
            </div>
        </div>
        <div class="table-responsive border rounded">
            <table class="table dns-table my-0 py-0">
                {include file="modules/registrars/opusdns/templates/email-forwards/partials/aliases-table-header.tpl"}
                <tbody>
                    <tr x-show="!loading && aliases.length === 0" x-cloak>
                        <td colspan="5" class="text-center py-4 bg-white small">
                            <h6>{$LANG.opusdns.email_forwards.empty.title}</h6>
                            <p class="text-muted mb-0">{$LANG.opusdns.email_forwards.empty.desc}</p>
                        </td>
                    </tr>
                    <tr x-show="!loading && aliases.length > 0 && filteredAliases().length === 0" x-cloak>
                        <td colspan="5" class="text-center py-4 bg-white small">
                            <h6 class="mb-0">{$LANG.opusdns.email_forwards.empty.no_match}</h6>
                        </td>
                    </tr>
                    <tr x-show="loading && aliases.length === 0">
                        <td colspan="5">&nbsp;</td>
                    </tr>
                    <template x-for="alias in filteredAliases()" :key="alias.address">
                        {include file="modules/registrars/opusdns/templates/email-forwards/partials/aliases-table-row.tpl"}
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</section>
