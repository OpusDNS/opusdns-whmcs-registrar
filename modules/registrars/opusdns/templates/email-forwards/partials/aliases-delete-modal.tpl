<div class="modal fade" id="deleteEmailForwardAliasesModal" tabindex="-1" role="dialog" aria-labelledby="deleteEmailForwardAliasesModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 480px;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteEmailForwardAliasesModalLabel">{$LANG.opusdns.email_forwards.modals.delete_selected.title}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="{$LANG.opusdns.email_forwards.actions.cancel}" :disabled="deleting">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p x-text="'{$LANG.opusdns.email_forwards.modals.delete_selected.desc}'.replace('%d', selectedAddresses.length)"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" :disabled="deleting">{$LANG.opusdns.email_forwards.actions.cancel}</button>
                <button type="button" class="btn btn-danger" x-on:click="deleteAliases()" :disabled="deleting">
                    <span x-show="!deleting">{$LANG.opusdns.email_forwards.modals.delete_selected.confirm}</span>
                    <span x-show="deleting" x-cloak>
                        {include file="modules/registrars/opusdns/templates/partials/spinner.tpl" class="spinner-icon-sm mr-1"}
                        {$LANG.opusdns.email_forwards.modals.delete_selected.loading}
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>
