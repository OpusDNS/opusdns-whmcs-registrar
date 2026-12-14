<div class="modal fade" id="enableEmailForwardModal" tabindex="-1" role="dialog" aria-labelledby="enableEmailForwardModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 480px;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="enableEmailForwardModalLabel">{$LANG.opusdns.email_forwards.modals.enable.title}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="{$LANG.opusdns.email_forwards.actions.cancel}" :disabled="toggling">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <p class="mb-3">{$LANG.opusdns.email_forwards.modals.enable.desc}</p>
                <small class="text-muted d-block">{$LANG.opusdns.email_forwards.fields.hostname.label}</small>
                <strong x-text="forwardToToggle?.hostname" class="text-break fs-14"></strong>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" :disabled="toggling">{$LANG.opusdns.email_forwards.actions.cancel}</button>
                <button type="button" class="btn btn-success" x-on:click="confirmToggleForward(true)" :disabled="toggling">
                    <span x-show="!toggling">{$LANG.opusdns.email_forwards.modals.enable.confirm}</span>
                    <span x-show="toggling" x-cloak>
                        {include file="modules/registrars/opusdns/templates/partials/spinner.tpl" class="spinner-icon-sm mr-1"}
                        {$LANG.opusdns.email_forwards.modals.enable.loading}
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="disableEmailForwardModal" tabindex="-1" role="dialog" aria-labelledby="disableEmailForwardModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 480px;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="disableEmailForwardModalLabel">{$LANG.opusdns.email_forwards.modals.disable.title}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="{$LANG.opusdns.email_forwards.actions.cancel}" :disabled="toggling">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <p class="mb-3">{$LANG.opusdns.email_forwards.modals.disable.desc}</p>
                <small class="text-muted d-block">{$LANG.opusdns.email_forwards.fields.hostname.label}</small>
                <strong x-text="forwardToToggle?.hostname" class="text-break fs-14"></strong>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" :disabled="toggling">{$LANG.opusdns.email_forwards.actions.cancel}</button>
                <button type="button" class="btn btn-danger" x-on:click="confirmToggleForward(false)" :disabled="toggling">
                    <span x-show="!toggling">{$LANG.opusdns.email_forwards.modals.disable.confirm}</span>
                    <span x-show="toggling" x-cloak>
                        {include file="modules/registrars/opusdns/templates/partials/spinner.tpl" class="spinner-icon-sm mr-1"}
                        {$LANG.opusdns.email_forwards.modals.disable.loading}
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>
