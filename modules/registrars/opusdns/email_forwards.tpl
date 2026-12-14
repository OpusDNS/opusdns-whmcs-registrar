<link rel="stylesheet" href="modules/registrars/opusdns/templates/assets/css/opusdns.css?v={$stylesheetVersion}">

{assign var=domainHtml value=$domain|escape}

{include file="modules/registrars/opusdns/templates/notifications.tpl"}

<script>
    let emailForwardsOptions = {
        i18n: {
            notifications: {$LANG.opusdns.email_forwards.notifications|json_encode}
        }
    };
</script>

<div class="email-forwards-management" x-data="emailForwards({$domainid}, {$domain|json_encode|escape}, emailForwardsOptions)">
    <div class="card">
        <div class="p-3">
            {include file="modules/registrars/opusdns/templates/email-forwards/aliases-table.tpl"}
        </div>
    </div>

    {include file="modules/registrars/opusdns/templates/email-forwards/partials/alias-manage-modal.tpl"}
    {include file="modules/registrars/opusdns/templates/email-forwards/partials/alias-delete-modal.tpl"}
    {include file="modules/registrars/opusdns/templates/email-forwards/partials/aliases-delete-modal.tpl"}
    {include file="modules/registrars/opusdns/templates/email-forwards/partials/forward-status-modals.tpl"}
</div>

<script src="modules/registrars/opusdns/templates/assets/js/opusdns.js?v={$scriptVersion}" defer></script>
