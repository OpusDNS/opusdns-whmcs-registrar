<tr>
    <td class="row-checkbox position-sticky" style="left: 0;">
        <input type="checkbox" :checked="isAliasSelected(alias)" x-on:click="toggleSelectAlias(alias)" :disabled="loading">
    </td>
    <td class="row-source">
        <span class="fs-12" x-text="alias.address"></span>
        <span class="badge badge-info ml-1" x-show="alias.catch_all">{$LANG.opusdns.email_forwards.catch_all}</span>
    </td>
    <td class="row-target">
        <template x-for="destination in alias.forward_to" :key="destination">
            <span class="d-block fs-12" x-text="destination"></span>
        </template>
    </td>
    <td class="row-status">
        <a href="#" class="badge badge-success" x-show="alias.enabled" x-on:click.prevent="toggleForward(alias)" x-tooltip="{$LANG.opusdns.email_forwards.status.enabled_tooltip}">{$LANG.opusdns.email_forwards.status.enabled}</a>
        <a href="#" class="badge badge-secondary" x-show="!alias.enabled" x-cloak x-on:click.prevent="toggleForward(alias)" x-tooltip="{$LANG.opusdns.email_forwards.status.disabled_tooltip}">{$LANG.opusdns.email_forwards.status.disabled}</a>
    </td>
    <td class="row-actions position-sticky" style="right: 0;">
        <div class="btn-group btn-group-sm">
            <button type="button" class="btn btn-outline-secondary btn-sm" x-on:click="openAliasEditModal(alias)" title="{$LANG.opusdns.email_forwards.actions.edit}">
                <i class="far fa-pencil-alt fa-sm"></i>
            </button>
            <button type="button" class="btn btn-outline-danger btn-sm" x-on:click="confirmDeleteAlias(alias)" title="{$LANG.opusdns.email_forwards.actions.delete}">
                <i class="far fa-trash fa-sm"></i>
            </button>
        </div>
    </td>
</tr>
