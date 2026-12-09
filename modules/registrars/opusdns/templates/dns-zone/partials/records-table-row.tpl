<tr>
    <td class="row-checkbox position-sticky" style="left: 0;">
        <span :title="rrsetLockTitle(record)">
            <input type="checkbox" :checked="isSelected(record.id)" x-on:click="toggleSelectRecord(record.id)" :disabled="loading || isRrsetLocked(record)">
        </span>
    </td>
    <td class="row-name"><span x-text="displayName(record.name)"></span></td>
    <td class="row-ttl"><span x-text="record.ttl"></span></td>
    <td class="row-type"><span class="badge badge-primary" x-text="record.type"></span></td>
    <td class="row-value">
        <template x-for="rec in record.records" :key="rec.rdata">
            <span class="d-flex align-items-center fs-14" :class="{ 'text-muted': rec.protected }">
                <template x-if="rec.protected && !record.protected">
                    {include file="modules/registrars/opusdns/templates/dns-zone/partials/record-protected-indicator.tpl" kind="record" reason="rec.protected_reason" class="btn-sm protected-indicator-inline mr-2"}
                </template>
                <span x-text="rec.rdata"></span>
            </span>
        </template>
    </td>
    <td class="row-actions position-sticky" style="right: 0;">
        <template x-if="record.protected">
            <div class="btn-group btn-group-sm">
                {include file="modules/registrars/opusdns/templates/dns-zone/partials/record-protected-indicator.tpl" kind="rrset" reason="rrsetLockReason(record)" class="btn-sm"}
                <button type="button" class="btn btn-outline-danger btn-sm" title="{$LANG.opusdns.dns_zone.actions.delete}" disabled>
                    <i class="far fa-trash fa-sm"></i>
                </button>
            </div>
        </template>
        <template x-if="!record.protected">
            <div class="btn-group btn-group-sm">
                <button type="button" class="btn btn-outline-secondary btn-sm" x-on:click="openRrsetUpdateModal(record)" title="{$LANG.opusdns.dns_zone.actions.edit}">
                    <i class="far fa-pencil-alt fa-sm"></i>
                </button>
                <button type="button" class="btn btn-outline-danger btn-sm" x-on:click="confirmDeleteRrset(record)" title="{$LANG.opusdns.dns_zone.actions.delete}" :disabled="isRrsetLocked(record)">
                    <i class="far fa-trash fa-sm"></i>
                </button>
            </div>
        </template>
    </td>
</tr>
