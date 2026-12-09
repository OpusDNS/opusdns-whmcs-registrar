<div class="modal fade" id="deleteForwardsModal" tabindex="-1" role="dialog" aria-labelledby="deleteForwardsModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 480px;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteForwardsModalLabel">{$LANG.opusdns.dns_zone.forwards.modals.delete_selected.title}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" :disabled="deletingForward">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p x-text="'{$LANG.opusdns.dns_zone.forwards.modals.delete_selected.desc}'.replace('%d', selectedForwards.length)"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" :disabled="deletingForward">{$LANG.opusdns.dns_zone.actions.cancel}</button>
                <button type="button" class="btn btn-danger" x-on:click="deleteForwards()" :disabled="deletingForward">
                    <span x-show="!deletingForward">{$LANG.opusdns.dns_zone.forwards.modals.delete_selected.confirm}</span>
                    <span x-show="deletingForward" x-cloak>
                        {include file="modules/registrars/opusdns/templates/partials/spinner.tpl" class="spinner-icon-sm mr-1"}
                        {$LANG.opusdns.dns_zone.forwards.modals.delete_selected.loading}
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>
