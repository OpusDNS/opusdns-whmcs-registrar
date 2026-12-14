<div class="modal fade" id="emailForwardAliasManageModal" tabindex="-1" role="dialog" aria-labelledby="emailForwardAliasManageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form x-on:submit.prevent="saveAlias()">
                <div class="modal-header">
                    <h5 class="modal-title" id="emailForwardAliasManageModalLabel">
                        <span x-text="editingAlias ? '{$LANG.opusdns.email_forwards.modals.manage.edit_title}' : '{$LANG.opusdns.email_forwards.modals.manage.add_title}'"></span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="{$LANG.opusdns.email_forwards.actions.cancel}" :disabled="saving">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="max-height: 80vh; overflow-y: auto; overflow-x: hidden;">
                    <template x-if="formError">
                        <div class="alert alert-danger d-flex align-items-center">
                            <span x-text="formError"></span>
                        </div>
                    </template>

                    <div class="form-group">
                        <label for="email-forward-alias">{$LANG.opusdns.email_forwards.fields.address.label}</label>
                        <div class="input-group">
                            <select id="email-forward-alias-mode" x-model="aliasForm.catch_all" x-on:change="onCatchAllChange()" class="custom-select email-forward-mode-select" aria-label="{$LANG.opusdns.email_forwards.fields.address.mode_label}" :disabled="editingAlias !== null">
                                <option value="0">{$LANG.opusdns.email_forwards.fields.address.modes.exact}</option>
                                <option value="1">{$LANG.opusdns.email_forwards.fields.address.modes.catch_all}</option>
                            </select>
                            <input type="text" id="email-forward-alias" x-model="aliasForm.alias" placeholder="{$LANG.opusdns.email_forwards.fields.address.placeholder}" class="form-control" autocomplete="off" :disabled="editingAlias !== null || isCatchAllForm()">
                            <div class="input-group-append">
                                <span class="input-group-text" x-text="'@' + formHostname()"></span>
                            </div>
                        </div>
                        <small class="form-text text-muted" x-show="!isCatchAllForm()">{$LANG.opusdns.email_forwards.fields.address.exact_help}</small>
                        <small class="form-text text-muted" x-show="isCatchAllForm()" x-cloak>{$LANG.opusdns.email_forwards.fields.address.catch_all_help}</small>
                    </div>

                    <div class="form-group">
                        <label for="email-forward-subdomain">{$LANG.opusdns.email_forwards.fields.subdomain.label}</label>
                        <div class="input-group">
                            <input type="text" id="email-forward-subdomain" x-model="aliasForm.subdomain" placeholder="{$LANG.opusdns.email_forwards.fields.subdomain.placeholder}" class="form-control" autocomplete="off" :disabled="editingAlias !== null">
                            <div class="input-group-append">
                                <span class="input-group-text" x-text="'.' + domainName"></span>
                            </div>
                        </div>
                        <small class="form-text text-muted">{$LANG.opusdns.email_forwards.fields.subdomain.help}</small>
                    </div>

                    <div class="form-group">
                        <label for="email-forward-destination-0">{$LANG.opusdns.email_forwards.fields.forward_to.label}</label>
                        <template x-for="(destination, destinationIndex) in aliasForm.forward_to" :key="destinationIndex">
                            <div class="input-group mb-2">
                                <input type="email" :id="'email-forward-destination-' + destinationIndex" x-model="aliasForm.forward_to[destinationIndex]" placeholder="{$LANG.opusdns.email_forwards.fields.forward_to.placeholder}" class="form-control" autocomplete="email">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-danger" x-on:click="removeDestination(destinationIndex)" :disabled="aliasForm.forward_to.length === 1" title="{$LANG.opusdns.email_forwards.fields.forward_to.remove}">
                                        <i class="far fa-trash fa-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                        <button type="button" class="btn btn-outline-secondary btn-sm" x-on:click="addDestination()">
                            <i class="far fa-plus fa-sm mr-1"></i> {$LANG.opusdns.email_forwards.fields.forward_to.add}
                        </button>
                        <small class="form-text text-muted">{$LANG.opusdns.email_forwards.fields.forward_to.help}</small>
                    </div>

                    <div class="form-group mb-0" x-show="editingAlias === null">
                        <label class="d-block">{$LANG.opusdns.email_forwards.fields.enabled.label}</label>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="email-forward-enabled" :checked="isEnabledInForm()" x-on:change="aliasForm.enabled = $event.target.checked" :disabled="isStatusLocked()">
                            <label class="custom-control-label" for="email-forward-enabled" x-text="isEnabledInForm() ? '{$LANG.opusdns.email_forwards.status.enabled}' : '{$LANG.opusdns.email_forwards.status.disabled}'"></label>
                        </div>
                        <small class="form-text text-muted" x-show="!isStatusLocked()">{$LANG.opusdns.email_forwards.fields.enabled.help}</small>
                        <small class="form-text text-muted" x-show="isStatusLocked()" x-cloak>{$LANG.opusdns.email_forwards.fields.enabled.existing_help}</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" :disabled="saving">
                        {$LANG.opusdns.email_forwards.actions.cancel}
                    </button>
                    <button type="submit" :disabled="saving" class="btn btn-primary">
                        <span x-show="saving" x-cloak>
                            {include file="modules/registrars/opusdns/templates/partials/spinner.tpl" class="spinner-icon-sm mr-1"}
                            {$LANG.opusdns.email_forwards.modals.manage.saving}
                        </span>
                        <span x-show="!saving" x-text="editingAlias ? '{$LANG.opusdns.email_forwards.modals.manage.update}' : '{$LANG.opusdns.email_forwards.modals.manage.add}'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
