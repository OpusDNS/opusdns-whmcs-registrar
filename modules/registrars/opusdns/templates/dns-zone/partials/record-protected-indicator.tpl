<button type="button" class="btn btn-outline-info {$class}" x-popover aria-label="{$LANG.opusdns.dns_zone.records.protected.$kind.label}">
    <i class="far fa-lock fa-sm"></i>
    <template>
        <div class="protected-popover">
            <div class="protected-popover-label">{$LANG.opusdns.dns_zone.records.protected.$kind.label}</div>
            <div class="text-muted">{$LANG.opusdns.dns_zone.records.protected.$kind.description}</div>
            <div class="protected-popover-reason">
                <a href="#" x-show="isDomainForwardReason({$reason})" x-on:click.prevent="openForwardsTab()">
                    <span x-text="protectedReasonLabel({$reason})"></span>
                    <i class="far fa-arrow-right fa-sm ml-1"></i>
                </a>
                <span x-show="!isDomainForwardReason({$reason})" x-text="protectedReasonLabel({$reason})"></span>
            </div>
        </div>
    </template>
</button>
