# Marketplace submission checklist

This checklist prepares an engineering package; it does not submit the plugin or predict Marketplace approval.

## Completed in this package

- [x] Component and directory name are consistently `mod_recallify` / `recallify`.
- [x] `version.php` declares release `0.1.0-beta`, `MATURITY_BETA`, Moodle requirement, and supported branches 405–503.
- [x] Required activity files, install schema, capabilities, language strings, and callbacks are present.
- [x] Source is licensed GNU GPL v3 or later and the full GPL v3 text is included.
- [x] English and Brazilian Portuguese interfaces remain in the GitHub source and full package. The separately built Marketplace ZIP contains English only, without modifying the source tree.
- [x] Installation, configuration, privacy, security, architecture, algorithm, validation, and provenance documents are included.
- [x] No third-party runtime library or external asset is bundled, so no third-party library metadata is required for the current package.
- [x] Original SVG icon, Mustache example contexts, backup/restore, Privacy API, and automated tests are included.
- [x] Local validation results and unexecuted checks are disclosed in `docs/VALIDATION.md`.
- [x] Both included Behat scenarios passed in headless Chrome on Moodle 5.3.2: 2 scenarios and 42 steps.
- [x] The Moodle 5.3.2 suite passed on MariaDB 11.4.14, MySQL 8.4.13 and PostgreSQL 17.12: 26 tests and 80,090 assertions on each database.
- [x] Draft English Marketplace metadata and public listing copy are prepared in `docs/MARKETPLACE.md`; no form was submitted.
- [x] Four original 1440 × 1000 screenshots remain preserved in `docs/screenshots`. Reviewed 480-pixel-wide Marketplace derivatives are in `docs/screenshots/marketplace`, with English captions in `docs/MARKETPLACE.md`.
- [x] Public source repository and release tag: https://github.com/fortunatolf-tech/Recallify and `0.1.0-beta`.
- [x] Source, public documentation and issue-tracker URLs are recorded in `docs/MARKETPLACE.md`.
- [x] No claim of Anki compatibility, Moodle endorsement, certification, or Marketplace acceptance is made.

## Publisher decisions still required

- [ ] Confirm the legal copyright owner and replace the provisional `2026 Fortuna` notice if necessary.
- [ ] Supply accurate support and security-contact URLs.
- [ ] Add a responsible disclosure policy and define support scope, response times, refunds, and commercial terms.
- [ ] Upload the prepared 480-pixel-wide screenshots through the publisher account and verify their appearance in the Marketplace preview.
- [ ] Confirm current Marketplace pricing, payment, tax, consumer, and commercial-listing terms directly with the platform.
- [ ] Review the latest Marketplace policies and maintained-release requirements at submission time.
- [ ] Run the package on the exact target Moodle/database combinations not already validated, including SQL Server if intended, intermediate supported branches and production concurrency.
- [ ] Complete keyboard-only and assistive-technology testing and address any findings.
- [ ] Consider an independent security review and legal review before commercial distribution.
- [ ] Validate a clean installation, upgrade path, backup, restore, privacy export, and deletion from the packaged ZIP.
- [ ] Submit through the publisher account and respond to reviewer findings; retain evidence of the submitted checksum.

## GPL and commercial distribution

GPL v3-or-later permits charging for distribution, hosting, support, or services, but recipients retain GPL rights. Do not add restrictions that conflict with those rights. The plugin ZIP does not contain Moodle itself or Anki code.

The intellectual-property record in `docs/LEGAL.md` is an engineering provenance review, not a legal opinion. Publication requires the publisher's own ownership confirmation and, where appropriate, jurisdiction-specific legal advice.
