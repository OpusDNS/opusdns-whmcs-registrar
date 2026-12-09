<tr>
    <td class="row-checkbox position-sticky" style="left: 0;">
        <input type="checkbox" x-show="!redirect.protected" :checked="isForwardSelected(redirect)" x-on:click="toggleSelectForward(redirect)" :disabled="forwardsLoading">
    </td>
    <td class="row-source"><span class="d-block fs-12" x-text="redirect.source"></span></td>
    <td class="row-target"><span class="d-block fs-12" x-text="redirect.target"></span></td>
    <td class="row-code"><span x-text="redirect.redirect_code"></span></td>
    <td class="row-status">
        <template x-if="!redirect.protected">
            <span>
                <a href="#" class="badge badge-success" x-show="redirect.enabled" x-on:click.prevent="toggleForward(redirect)" x-tooltip="{$LANG.opusdns.dns_zone.forwards.status.enabled_tooltip}">{$LANG.opusdns.dns_zone.forwards.status.enabled}</a>
                <a href="#" class="badge badge-secondary" x-show="!redirect.enabled" x-cloak x-on:click.prevent="toggleForward(redirect)" x-tooltip="{$LANG.opusdns.dns_zone.forwards.status.disabled_tooltip}">{$LANG.opusdns.dns_zone.forwards.status.disabled}</a>
            </span>
        </template>
        <template x-if="redirect.protected">
            <span>
                <span class="badge badge-success" x-show="redirect.enabled">{$LANG.opusdns.dns_zone.forwards.status.enabled}</span>
                <span class="badge badge-secondary" x-show="!redirect.enabled" x-cloak>{$LANG.opusdns.dns_zone.forwards.status.disabled}</span>
            </span>
        </template>
    </td>
    <td class="row-actions position-sticky" style="right: 0;">
        <div class="btn-group btn-group-sm" x-show="!redirect.protected">
            <button type="button" class="btn btn-outline-secondary btn-sm" x-on:click="openForwardEditModal(redirect)" title="{$LANG.opusdns.dns_zone.forwards.actions.edit}">
                <i class="far fa-pencil-alt fa-sm"></i>
            </button>
            <button type="button" class="btn btn-outline-danger btn-sm" x-on:click="confirmDeleteForward(redirect)" title="{$LANG.opusdns.dns_zone.forwards.actions.delete}">
                <i class="far fa-trash fa-sm"></i>
            </button>
        </div>
        <span x-show="redirect.protected" x-cloak class="text-muted" x-tooltip="{$LANG.opusdns.dns_zone.forwards.protected}">
            <i class="far fa-lock fa-sm"></i>
        </span>
    </td>
</tr>
