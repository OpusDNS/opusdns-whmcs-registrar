<thead>
    <tr>
        <th class="col-checkbox position-sticky" style="left: 0;">
            <input type="checkbox" :checked="allForwardsSelected()" :indeterminate="someForwardsSelected()" x-on:click="toggleSelectAllForwards()" :disabled="forwardsLoading || selectableForwards().length === 0">
        </th>
        <th class="col-source sortable" x-on:click="doForwardsSort('source')">
            {$LANG.opusdns.dns_zone.forwards.columns.source}
            <span x-html="getForwardsSortIcon('source')"></span>
        </th>
        <th class="col-target sortable" x-on:click="doForwardsSort('target')">
            {$LANG.opusdns.dns_zone.forwards.columns.target}
            <span x-html="getForwardsSortIcon('target')"></span>
        </th>
        <th class="col-code sortable" x-on:click="doForwardsSort('redirect_code')">
            {$LANG.opusdns.dns_zone.forwards.columns.redirect_code}
            <span x-html="getForwardsSortIcon('redirect_code')"></span>
        </th>
        <th class="col-status sortable" x-on:click="doForwardsSort('enabled')">
            {$LANG.opusdns.dns_zone.forwards.columns.enabled}
            <span x-html="getForwardsSortIcon('enabled')"></span>
        </th>
        <th class="col-actions position-sticky" style="right: 0;"></th>
    </tr>
</thead>
