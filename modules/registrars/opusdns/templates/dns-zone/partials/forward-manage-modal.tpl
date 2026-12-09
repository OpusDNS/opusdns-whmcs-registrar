<div class="modal fade" id="forwardManageModal" tabindex="-1" role="dialog" aria-labelledby="forwardManageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form x-on:submit.prevent="saveForward()">
                <div class="modal-header">
                    <h5 class="modal-title" id="forwardManageModalLabel">
                        <span x-text="editingForward ? '{$LANG.opusdns.dns_zone.forwards.modals.manage.edit_title}' : '{$LANG.opusdns.dns_zone.forwards.modals.manage.add_title}'"></span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" :disabled="savingForward">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="max-height: 80vh; overflow-y: auto; overflow-x: hidden;">
                    <template x-if="forwardFormError">
                        <div class="alert alert-danger d-flex align-items-center">
                            <span x-text="forwardFormError"></span>
                        </div>
                    </template>

                    <div class="text-uppercase small text-muted mb-2">{$LANG.opusdns.dns_zone.forwards.fields.source.legend}</div>
                    <div class="form-group">
                        <label for="forward-name">{$LANG.opusdns.dns_zone.forwards.fields.hostname.label}</label>
                        <div class="input-group">
                            <select id="forward-request-protocol" x-model="forwardForm.request_protocol" x-on:change="onForwardRequestProtocolChange()" class="custom-select forward-protocol-select" aria-label="{$LANG.opusdns.dns_zone.forwards.fields.protocol.label}" :disabled="editingForward !== null">
                                <option :value="FORWARD_PROTOCOLS.HTTP">http://</option>
                                <option :value="FORWARD_PROTOCOLS.HTTPS">https://</option>
                            </select>
                            <input type="text" id="forward-name" x-model="forwardForm.name" placeholder="{$LANG.opusdns.dns_zone.forwards.fields.hostname.placeholder}" class="form-control" :disabled="editingForward !== null">
                            <div class="input-group-append">
                                <span class="input-group-text" x-text="'.' + domainName"></span>
                            </div>
                        </div>
                        <small class="form-text text-muted">{$LANG.opusdns.dns_zone.forwards.fields.hostname.help}</small>
                    </div>
                    <div class="form-group">
                        <label for="forward-request-path">{$LANG.opusdns.dns_zone.forwards.fields.path.label}</label>
                        <input type="text" id="forward-request-path" x-model="forwardForm.request_path" placeholder="{$LANG.opusdns.dns_zone.forwards.fields.path.placeholder}" class="form-control">
                        <small class="form-text text-muted">{$LANG.opusdns.dns_zone.forwards.fields.path.source_help}</small>
                    </div>

                    <div class="text-uppercase small text-muted mt-4 mb-2">{$LANG.opusdns.dns_zone.forwards.fields.destination.legend}</div>
                    <div class="form-group">
                        <label for="forward-target-hostname">{$LANG.opusdns.dns_zone.forwards.fields.hostname.label}</label>
                        <div class="input-group">
                            <select id="forward-target-protocol" x-model="forwardForm.target_protocol" :disabled="isForwardTargetProtocolLocked()" class="custom-select forward-protocol-select" aria-label="{$LANG.opusdns.dns_zone.forwards.fields.protocol.label}">
                                <option :value="FORWARD_PROTOCOLS.HTTP">http://</option>
                                <option :value="FORWARD_PROTOCOLS.HTTPS">https://</option>
                            </select>
                            <input type="text" id="forward-target-hostname" x-model="forwardForm.target_hostname" placeholder="{$LANG.opusdns.dns_zone.forwards.fields.domain.placeholder}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="forward-target-path">{$LANG.opusdns.dns_zone.forwards.fields.path.label}</label>
                        <input type="text" id="forward-target-path" x-model="forwardForm.target_path" placeholder="{$LANG.opusdns.dns_zone.forwards.fields.path.placeholder}" class="form-control">
                        <small class="form-text text-muted">{$LANG.opusdns.dns_zone.forwards.fields.path.target_help}</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="forward-redirect-code">{$LANG.opusdns.dns_zone.forwards.fields.type.label}</label>
                                <select id="forward-redirect-code" x-model.number="forwardForm.redirect_code" class="form-control">
                                    <option value="301">{$LANG.opusdns.dns_zone.forwards.fields.type.options.301}</option>
                                    <option value="302">{$LANG.opusdns.dns_zone.forwards.fields.type.options.302}</option>
                                    <option value="307">{$LANG.opusdns.dns_zone.forwards.fields.type.options.307}</option>
                                    <option value="308">{$LANG.opusdns.dns_zone.forwards.fields.type.options.308}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" x-show="editingForward === null">
                        <label class="d-block">{$LANG.opusdns.dns_zone.forwards.fields.enabled.label}</label>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="forward-enabled" :checked="isForwardEnabledInForm()" x-on:change="forwardForm.enabled = $event.target.checked" :disabled="isForwardStatusLocked()">
                            <label class="custom-control-label" for="forward-enabled" x-text="isForwardEnabledInForm() ? '{$LANG.opusdns.dns_zone.forwards.status.enabled}' : '{$LANG.opusdns.dns_zone.forwards.status.disabled}'"></label>
                        </div>
                        <small class="form-text text-muted" x-show="!isForwardStatusLocked()">{$LANG.opusdns.dns_zone.forwards.fields.enabled.help}</small>
                        <small class="form-text text-muted" x-show="isForwardStatusLocked()" x-cloak>{$LANG.opusdns.dns_zone.forwards.fields.enabled.existing_help}</small>
                    </div>

                    <div class="bg-light rounded p-3">
                        <div class="text-uppercase small text-muted mb-2">{$LANG.opusdns.dns_zone.forwards.fields.preview.label}</div>
                        <div class="d-flex flex-column flex-md-row align-items-md-center">
                            <span class="fs-14 text-break flex-fill" x-text="forwardSourceUrl()"></span>
                            <span class="badge badge-primary mx-md-3 my-2 my-md-0 align-self-start align-self-md-center" x-text="forwardForm.redirect_code"></span>
                            <span class="fs-14 text-break flex-fill" x-text="forwardTargetUrl()"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" :disabled="savingForward">
                        {$LANG.opusdns.dns_zone.actions.cancel}
                    </button>
                    <button type="submit" :disabled="savingForward" class="btn btn-primary">
                        <span x-show="savingForward" x-cloak>
                            {include file="modules/registrars/opusdns/templates/partials/spinner.tpl" class="spinner-icon-sm mr-1"}
                            {$LANG.opusdns.dns_zone.forwards.modals.manage.saving}
                        </span>
                        <span x-show="!savingForward" x-text="editingForward ? '{$LANG.opusdns.dns_zone.forwards.modals.manage.update}' : '{$LANG.opusdns.dns_zone.forwards.modals.manage.add}'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
