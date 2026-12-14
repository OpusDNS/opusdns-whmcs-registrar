<thead>
    <tr>
        <th class="col-checkbox position-sticky" style="left: 0;">
            <input type="checkbox" :checked="allAliasesSelected()" :indeterminate="someAliasesSelected()" x-on:click="toggleSelectAllAliases()" :disabled="loading || filteredAliases().length === 0">
        </th>
        <th class="col-source sortable" x-on:click="doSort('address')">
            {$LANG.opusdns.email_forwards.columns.address}
            <span x-html="getSortIcon('address')"></span>
        </th>
        <th class="col-target sortable" x-on:click="doSort('target')">
            {$LANG.opusdns.email_forwards.columns.target}
            <span x-html="getSortIcon('target')"></span>
        </th>
        <th class="col-status sortable" x-on:click="doSort('enabled')">
            {$LANG.opusdns.email_forwards.columns.enabled}
            <span x-html="getSortIcon('enabled')"></span>
        </th>
        <th class="col-actions position-sticky" style="right: 0;"></th>
    </tr>
</thead>
