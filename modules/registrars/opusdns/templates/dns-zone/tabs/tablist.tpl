<ul class="nav nav-tabs dns-zone-tabs" role="tablist">
    <li class="nav-item">
        <a class="nav-link" :class="{ 'active': activeTab === 'records' }" href="#" x-on:click.prevent="activeTab = 'records'" :aria-selected="activeTab === 'records'" role="tab" :tabindex="activeTab === 'records' ? 0 : -1">
            <i class="far fa-list mr-1"></i>
            <span class="d-none d-sm-inline">{$LANG.opusdns.dns_zone.tabs.records}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" :class="{ 'active': activeTab === 'forwards', 'disabled': !zone }" href="#" x-on:click.prevent="zone && (activeTab = 'forwards')" :aria-selected="activeTab === 'forwards'" role="tab" :tabindex="activeTab === 'forwards' ? 0 : -1">
            <i class="far fa-share mr-1"></i>
            <span class="d-none d-sm-inline">{$LANG.opusdns.dns_zone.tabs.forwards}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" :class="{ 'active': activeTab === 'dnssec', 'disabled': !zone }" href="#" x-on:click.prevent="zone && (activeTab = 'dnssec')" :aria-selected="activeTab === 'dnssec'" role="tab" :tabindex="activeTab === 'dnssec' ? 0 : -1">
            <i class="far fa-shield-alt mr-1"></i>
            <span class="d-none d-sm-inline">{$LANG.opusdns.dns_zone.tabs.dnssec}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" :class="{ 'active': activeTab === 'nameservers', 'disabled': !zone }" href="#" x-on:click.prevent="zone && (activeTab = 'nameservers')" :aria-selected="activeTab === 'nameservers'" role="tab" :tabindex="activeTab === 'nameservers' ? 0 : -1">
            <i class="far fa-server mr-1"></i>
            <span class="d-none d-sm-inline">{$LANG.opusdns.dns_zone.tabs.nameservers}</span>
        </a>
    </li>
</ul>