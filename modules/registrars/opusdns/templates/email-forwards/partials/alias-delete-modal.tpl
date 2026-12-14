<div class="modal fade" id="deleteEmailForwardAliasModal" tabindex="-1" role="dialog" aria-labelledby="deleteEmailForwardAliasModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 480px;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteEmailForwardAliasModalLabel">{$LANG.opusdns.email_forwards.modals.delete.title}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="{$LANG.opusdns.email_forwards.actions.cancel}" :disabled="deleting">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <p class="mb-3">{$LANG.opusdns.email_forwards.modals.delete.desc}</p>
                <div class="mb-1">
                    <small class="text-muted d-block">{$LANG.opusdns.email_forwards.columns.address}</small>
                    <strong x-text="aliasToDelete?.address" class="text-break fs-14"></strong>
                </div>
                <div>
                    <small class="text-muted d-block">{$LANG.opusdns.email_forwards.columns.target}</small>
                    <span x-text="aliasToDelete?.target" class="text-break fs-14"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" :disabled="deleting">{$LANG.opusdns.email_forwards.actions.cancel}</button>
                <button type="button" class="btn btn-danger" x-on:click="deleteAlias()" :disabled="deleting">
                    <span x-show="!deleting">{$LANG.opusdns.email_forwards.modals.delete.confirm}</span>
                    <span x-show="deleting" x-cloak>
                        {include file="modules/registrars/opusdns/templates/partials/spinner.tpl" class="spinner-icon-sm mr-1"}
                        {$LANG.opusdns.email_forwards.modals.delete.loading}
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>
