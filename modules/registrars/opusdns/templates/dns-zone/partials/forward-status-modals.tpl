<div class="modal fade" id="enableForwardModal" tabindex="-1" role="dialog" aria-labelledby="enableForwardModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 480px;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="enableForwardModalLabel">{$LANG.opusdns.dns_zone.forwards.modals.enable.title}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" :disabled="togglingForward">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <p class="mb-3">{$LANG.opusdns.dns_zone.forwards.modals.enable.desc}</p>
                <small class="text-muted d-block">{$LANG.opusdns.dns_zone.forwards.fields.hostname.label}</small>
                <strong x-text="forwardToToggle?.hostname" class="text-break fs-14"></strong>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" :disabled="togglingForward">{$LANG.opusdns.dns_zone.actions.cancel}</button>
                <button type="button" class="btn btn-success" x-on:click="confirmToggleForward(true)" :disabled="togglingForward">
                    <span x-show="!togglingForward">{$LANG.opusdns.dns_zone.forwards.modals.enable.confirm}</span>
                    <span x-show="togglingForward" x-cloak>
                        {include file="modules/registrars/opusdns/templates/partials/spinner.tpl" class="spinner-icon-sm mr-1"}
                        {$LANG.opusdns.dns_zone.forwards.modals.enable.loading}
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="disableForwardModal" tabindex="-1" role="dialog" aria-labelledby="disableForwardModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 480px;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="disableForwardModalLabel">{$LANG.opusdns.dns_zone.forwards.modals.disable.title}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" :disabled="togglingForward">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <p class="mb-3">{$LANG.opusdns.dns_zone.forwards.modals.disable.desc}</p>
                <small class="text-muted d-block">{$LANG.opusdns.dns_zone.forwards.fields.hostname.label}</small>
                <strong x-text="forwardToToggle?.hostname" class="text-break fs-14"></strong>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" :disabled="togglingForward">{$LANG.opusdns.dns_zone.actions.cancel}</button>
                <button type="button" class="btn btn-danger" x-on:click="confirmToggleForward(false)" :disabled="togglingForward">
                    <span x-show="!togglingForward">{$LANG.opusdns.dns_zone.forwards.modals.disable.confirm}</span>
                    <span x-show="togglingForward" x-cloak>
                        {include file="modules/registrars/opusdns/templates/partials/spinner.tpl" class="spinner-icon-sm mr-1"}
                        {$LANG.opusdns.dns_zone.forwards.modals.disable.loading}
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>
