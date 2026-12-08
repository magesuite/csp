# MageSuite_Csp

## Overview

- Module: `MageSuite_Csp`
- Namespace: `MageSuite\Csp`
- Package: `creativestyle/magesuite-csp`
- GitLab repo: `magesuite/csp`
- Project: reusable MageSuite module
- Depends on:
  - `Magento_Csp`: `CompositePolicyCollector`, `FetchPolicy`, mode `ConfigManager`, `CspNonceProvider`
- Admin config: MageSuite tab, section `magesuite_csp` (groups `report` default scope, `nonce` store scope)
- ACL: `MageSuite_Csp::config` (config), `MageSuite_Csp::report` (report grid, delete, flush)
- Config reader: `Helper/Configuration.php`

## Summary

Extends Magento's Content Security Policy without deployments: adds the media/CDN host to fetch policies, reads extra whitelisted domains (`csp/domain/<directive>`) and script/style hashes (`csp/hash/<directive>`) from configuration, and can expose the CSP nonce as `window.cspNonce` on checkout for GTM Custom HTML tags. It also collects browser CSP violation reports on a frontend endpoint into a deduplicated `csp_report` table with an admin grid, automatic report URI injection and a daily cleanup cron.

## Features

### 1. CDN domain collector (MGS-5270)

- Entry: `Model/Collector/Cdn.php`, item `cdn` (sortOrder 200, `\Proxy`) of `Magento\Csp\Model\CompositePolicyCollector` `collectors`, global `etc/di.xml`
- Logic:
  - takes the host of the current store's media base URL; adds it only when it is a valid domain not contained in the store base URL
  - extends only policies already present among: connect, font, img, script, style, default, media, frame, object-src and form-action

### 2. Domains and hashes from configuration (MGS-5331, MGS-5683)

- Why: whitelist third-party hosts and inline script hashes per project/environment without a deployment
- Entry: `Model/Collector/Database.php` (`database`, sortOrder 300) and `Model/Collector/HashDatabase.php` (`hash_database`, sortOrder 310), same `collectors` argument
- Config: `csp/domain/<directive>` (comma separated hosts), `csp/hash/<directive>` (`sha256|sha384|sha512` + `-` or `:` + hash, separated by commas or whitespace); default scope only, no `system.xml` fields, set via `config:set` or `core_config_data`
- Logic:
  - only directives already present in the collected policies are extended (keys of the merged array are policy IDs)
  - invalid hash tokens are silently skipped
- Gotchas:
  - a hash only takes effect where the directive does not allow `'unsafe-inline'` (e.g. checkout in restricted mode); browsers ignore hashes otherwise

### 3. CSP report endpoint (FZ-217, HAAR-4379)

- Entry: frontend route `csp` (`etc/frontend/routes.xml`), `POST /csp/report` -> `Controller/Report/Index.php` (CSRF validation bypassed via `CsrfAwareActionInterface`)
- Config: `magesuite_csp/report/is_enabled` (default `0`; disabled -> `noroute`), `include_document_uri` (default `1`)
- DB: `csp_report` (`blocked_uri`, `document_uri`, `effective_directive`, `checksum` unique, `created_at`)
- Logic:
  - expects the Reporting API format: a JSON array of `{type: "csp-violation", body: {blockedURL, documentURL, effectiveDirective}}`; responses 201 / 400 (invalid JSON or payload) / 500
  - `Model/ReportRepository::save()` dedupes by sha1 of the lowercased three fields (`Service/ChecksumGenerator.php`); an existing report is returned untouched
  - with `include_document_uri` off the document URI is stored as `""`, so one violation across all pages is a single row
- Gotchas:
  - legacy `report-uri` bodies (`{"csp-report": {...}}`, sent by browsers without Reporting API support) fail validation with 400 and are not stored
  - a recurring violation keeps its first `created_at`, so the cleanup deletes it after N days and it is created again on the next report
  - `Plugin/Magento/Framework/Session/SessionStartChecker/DisableSession.php` (`etc/frontend/di.xml`, sortOrder 10) disables session start for any path containing `csp/report` (MGS-5629) to keep the endpoint cheap

### 4. Automatic report URI (HAAR-4383)

- Entry: `Plugin/Magento/Csp/Model/Mode/ConfigManager/InjectCspReportUri.php`, `afterGetConfigured` on `Magento\Csp\Model\Mode\ConfigManager`, `etc/frontend/di.xml`, sortOrder 10
- Logic:
  - when reporting is enabled and no report URI is configured, returns a new `ModeConfigured` with `<base>/csp/report`; core then renders `report-uri`, `report-to` and the `Report-To` header
- Gotchas:
  - an earlier project attempt plugged `ScopeConfigInterface::getValue()` and looped; keep the plugin on `ConfigManager`

### 5. Report grid and cleanup

- Entry: admin route `csp` (`etc/adminhtml/routes.xml`), menu `MageSuite_Csp::report_menu` under System > Tools, `Controller/Adminhtml/Report/Index.php`, listing `view/adminhtml/ui_component/csp_report_listing.xml` with row action Delete (`Report/Delete`, POST) and button Flush (`Report/Flush`, truncates the table)
- Cron: `csp_remove_old_reports` (`etc/crontab.xml`, daily 00:00) -> `Cron/RemoveOldReports.php` -> `Service/ReportCleaner.php`
- Config: `magesuite_csp/report/delete_older_than`, default `30` days; `<= 0` keeps everything

### 6. window.cspNonce on checkout (MGS-5684)

- Why: GTM Custom HTML tags need the page nonce in CSP restricted mode; core's RequireJS-based nonce template sets it too late
- Entry: `view/frontend/layout/checkout_index_index.xml`, block `csp.nonce.injector` first in `head.additional`, `ifconfig="magesuite_csp/nonce/is_enabled"`, template `view/frontend/templates/nonce/injector.phtml`, view model `ViewModel/NonceInjector.php`
- Config: `magesuite_csp/nonce/is_enabled`, default `0` (kill switch in case of a vulnerability)
- Logic:
  - inline script rendered through `$secureRenderer` with the nonce from `Magento\Csp\Helper\CspNonceProvider`
- Gotchas:
  - checkout only; other pages do not get `window.cspNonce`

## Known inaccuracies

- `Controller/Adminhtml/Report/Flush.php` truncates the table but implements `HttpGetActionInterface` and the grid button is a plain URL (no POST/form key)
- `Controller/Adminhtml/Report/Delete.php` redirects to `*/*/edit` on error, an action that does not exist
- `etc/frontend/routes.xml` names the module `Magesuite_Csp` (wrong case); it works because Magento resolves controllers case-insensitively
- the merge commit of the nonce feature cites branch `MGS-6584`, the ticket is MGS-5684
- composer description mentions only the CDN URL

## Tests

- `Test/Integration/Model/Collector/`: CDN host, domains and hashes from config appear in the CSP header; `Report-To` contains the report URI
- `Test/Integration/Controller/Report/IndexTest.php`: 404 when disabled, report saved, saved without document URI, 400 on invalid payload
- `vendor/bin/phing tests:integration -Dfolder=vendor/creativestyle/magesuite-csp/Test/Integration/` (run as in `mgs-cli`)
- Not covered: admin grid actions, cleanup cron, nonce injector, session skip
