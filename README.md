## About OpusDNS

OpusDNS is a domain registrar providing domain registration and management services.

## Requirements

- WHMCS running on PHP 8.1 or newer
- An OpusDNS API key

## Installation

1. Download the latest release from the [Releases page](https://github.com/OpusDNS/opusdns-whmcs-registrar/releases)
2. Extract the zip file
3. Upload the `modules` folder to your WHMCS root directory
4. The module files should be located at: `<whmcs_root>/modules/registrars/opusdns/`

The module talks to the API through the [OpusDNS PHP client](https://github.com/OpusDNS/opusdns-php-client),
which ships inside the module at `modules/registrars/opusdns/vendor/`. To update it, run `composer update`
in `modules/registrars/opusdns/` and commit the `vendor/` directory together with `composer.lock`.

### Custom Domain Fields (required for TLDs like `.music`)

Some TLDs supported by OpusDNS require additional checkout fields — for example, `.music`
requires a registrant attestation. WHMCS loads these only from a single global path:
`<whmcs_root>/resources/domains/additionalfields.php`.

The module ships a ready-to-use shim at `resources/domains/additionalfields.php` that pulls
in the field definitions bundled with the module. To enable:

- **If you don't already have a `<whmcs_root>/resources/domains/additionalfields.php`:** copy
  the shim from the release into place.
- **If you already have one** (other registrar modules may have added entries to it): add the
  guarded include from the shim to the top of your existing file:

  ```php
  $opusdnsAdditionalFields = __DIR__ . '/../../modules/registrars/opusdns/additionalfields.php';
  if (file_exists($opusdnsAdditionalFields)) {
      include $opusdnsAdditionalFields;
  }
  ```

Without this step, customers cannot satisfy TLD-specific requirements at checkout and the
module will reject `.music` registrations with a clear error message.

## Activating the Module

To activate the OpusDNS registrar module:

1. Go to **Setup > Products/Services > Domain Registrars**
2. Locate **OpusDNS** in the list
3. Click **Activate**

## Configuration

To configure the module:

1. Enter your **API Key**
2. Check **Test Mode** to use the sandbox environment
3. Click **Save Changes**

## DNS Management

Your clients can manage the DNS of their domains from the client area: DNS records, domain forwards, DNSSEC and
nameservers, all on one page.

The page is tied to the **DNS Management** domain addon that is built into WHMCS. A client sees it only for domains
that have this addon, so you decide which TLDs offer it and what it costs.

### Offering DNS Management for a TLD

1. Go to **Configuration > System Settings > Domain Pricing**
2. Check **DNS Management** in the row of every TLD that should offer it
3. Set the price under **Domain Addons** on the same page. Leave it at 0 to offer DNS Management for free
4. Click **Save Changes**

To check **DNS Management** for all TLDs that use the OpusDNS registrar at once, run this query on your WHMCS database
instead of step 2:

```sql
UPDATE tbldomainpricing SET dnsmanagement = 1 WHERE autoreg = 'opusdns';
```

From then on, clients can add DNS Management when they order a domain with that TLD. For a domain they already own,
they can add it from the **Addons** page of the domain in the client area.

### Turning it on for existing domains

For a single domain, open the domain in the admin area, check **DNS Management** and click **Save Changes**.

For all domains that use the OpusDNS registrar at once, run this query on your WHMCS database:

```sql
UPDATE tbldomains SET dnsmanagement = 1 WHERE registrar = 'opusdns';
```

The query only turns the addon on. It does not change what the domains cost, so clients are not charged for the
addon when these domains renew.

### What your clients see

A domain with the addon shows **DNS Management** in its menu in the client area. The link opens the DNS zone page.

A domain that is registered with the addon gets its DNS zone right away. If a domain has no DNS zone yet, the page
says so and the client creates it with one click.

## Email Forwarding

Your clients can forward email sent to addresses at their domains to other mailboxes, for example `info@example.com`
to a private address. They can also set up a catch-all that forwards every address without a forward of its own.

The page is tied to the **Email Forwarding** domain addon that is built into WHMCS. A client sees it only for domains
that have this addon. It does not need the DNS Management addon.

### Offering Email Forwarding for a TLD

1. Go to **Configuration > System Settings > Domain Pricing**
2. Check **Email Forwarding** in the row of every TLD that should offer it
3. Set the price under **Domain Addons** on the same page. Leave it at 0 to offer Email Forwarding for free
4. Click **Save Changes**

To check **Email Forwarding** for all TLDs that use the OpusDNS registrar at once, run this query on your WHMCS
database instead of step 2:

```sql
UPDATE tbldomainpricing SET emailforwarding = 1 WHERE autoreg = 'opusdns';
```

From then on, clients can add Email Forwarding when they order a domain with that TLD. For a domain they already own,
they can add it from the **Addons** page of the domain in the client area.

### Turning it on for existing domains

For a single domain, open the domain in the admin area, check **Email Forwarding** and click **Save Changes**.

For all domains that use the OpusDNS registrar at once, run this query on your WHMCS database:

```sql
UPDATE tbldomains SET emailforwarding = 1 WHERE registrar = 'opusdns';
```

The query only turns the addon on. It does not change what the domains cost, so clients are not charged for the
addon when these domains renew.

### What your clients see

A domain with the addon shows **Email Forwarding** in its menu in the client area. The link opens the email
forwarding page.

Email forwarding needs a DNS zone at OpusDNS, because the mail records of the domain live there. A domain that is
registered with the addon gets its zone right away. For any other domain, the zone is created with the first email
forward.

Forwarding only works while the domain uses the OpusDNS nameservers of its zone. The page shows a warning, with the
nameservers to use, when the domain points somewhere else.

## Module Log

To log the module's API calls, turn on **Configuration > System Logs > Module Log**.

## Supported Features

- Domain Registration
- Domain Renewal
- Domain Transfer
- Nameserver Management
- Registrar Lock
- DNS Zone Management ([setup](#dns-management))
- Domain Forwarding
- Email Forwarding ([setup](#email-forwarding))
- DNSSEC Management
- EPP Code Retrieval
- Domain Deletion
- Domain Availability Checks
- Domain Suggestions
- Domain Expiration Date Sync
- Domain Event Processing ([multiple WHMCS installs](#multiple-whmcs-installs))
- TLD & Pricing Sync
- Premium Domains
- Module Logging

## Multiple WHMCS Installs

Domain events are shared across an OpusDNS organization and are not visible to its sub-organizations or parent. For
WHMCS installs with different clients and domains, use a sub-organization for each install, with its own API key and
the domains of that install.

## License

This project is licensed under the [MIT License](LICENSE).

## Support

- **Documentation:** [developers.opusdns.com](https://developers.opusdns.com)
- **Issues:** [GitHub Issues](https://github.com/OpusDNS/opusdns-whmcs-registrar/issues)
- **Email:** support@opusdns.com
