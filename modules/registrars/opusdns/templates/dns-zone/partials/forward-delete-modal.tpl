<div class="modal fade" id="deleteForwardModal" tabindex="-1" role="dialog" aria-labelledby="deleteForwardModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 480px;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteForwardModalLabel">{$LANG.opusdns.dns_zone.forwards.modals.delete.title}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" :disabled="deletingForward">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <p class="mb-3">{$LANG.opusdns.dns_zone.forwards.modals.delete.desc}</p>
                <div>
                    <div class="mb-1">
                        <small class="text-muted d-block">{$LANG.opusdns.dns_zone.forwards.columns.source}</small>
                        <strong x-text="forwardToDelete?.source" class="text-break fs-14"></strong>
                    </div>
                    <div class="mb-1">
                        <small class="text-muted d-block">{$LANG.opusdns.dns_zone.forwards.columns.target}</small>
                        <span x-text="forwardToDelete?.target" class="text-break fs-14"></span>
                    </div>
                    <div>
                        <small class="text-muted d-block">{$LANG.opusdns.dns_zone.forwards.columns.redirect_code}</small>
                        <span class="badge badge-info" x-text="forwardToDelete?.redirect_code"></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" :disabled="deletingForward">{$LANG.opusdns.dns_zone.actions.cancel}</button>
                <button type="button" class="btn btn-danger" x-on:click="deleteForward()" :disabled="deletingForward">
                    <span x-show="!deletingForward">{$LANG.opusdns.dns_zone.forwards.modals.delete.confirm}</span>
                    <span x-show="deletingForward" x-cloak>
                        {include file="modules/registrars/opusdns/templates/partials/spinner.tpl" class="spinner-icon-sm mr-1"}
                        {$LANG.opusdns.dns_zone.forwards.modals.delete.loading}
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>
