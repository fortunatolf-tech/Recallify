# Recallify — Moodle Marketplace listing draft

**Status:** Prepared on 2026-12-10; not submitted.
**Purpose:** Draft public copy and release metadata for publisher review. This document does not imply Marketplace approval, certification, partnership, or legal clearance.

The public listing copy below is in English. Editorial notes and unresolved publisher fields are separated from copy intended for publication.

## 1. Technical metadata

| Field | Prepared value |
|---|---|
| Display name | **Recallify** |
| Optional subtitle | **Spaced repetition flashcards** |
| Plugin type | Activity module |
| Component | `mod_recallify` |
| Installation directory | `recallify` |
| Repository name | Current: `Recallify`. **PENDING:** migrate to the guideline convention `moodle-mod_recallify` and update public URLs |
| Release | `0.1.0-beta` |
| Version | `2026121000` |
| Maturity | Beta |
| Minimum Moodle version | Moodle 4.5, build `2024100700` |
| Declared Moodle branches | 4.5–5.3 |
| Runtime-validated versions | Moodle 4.5.16+ with MariaDB; Moodle 5.3.2 with MariaDB 11.4.14, MySQL 8.4.13 and PostgreSQL 17.12 |
| Licence | GNU General Public License v3 or later |
| Additional plugin dependencies | None |
| Third-party runtime services | None |

Declared branch support is not a claim that every intermediate release or database driver has received runtime testing. See the validation boundaries below.

## 2. Short description

Create and study teacher-authored flashcards with per-learner spaced repetition, server-backed progress and privacy-friendly reports—without external services.

## 3. Full description

### Overview

Recallify adds spaced-repetition flashcard activities to Moodle courses. Teachers author and organise study cards, while learners review concealed answers, assess their recall and build an individual study schedule. Progress is stored against each Moodle user, allowing learners to continue across browsers and devices connected to the same site.

Recallify runs within Moodle and does not require an external account, subscription, API key or third-party runtime service.

### Features

- Create, edit, search, suspend and delete rich-text flashcards with optional tags.
- Reveal answers on demand and rate recall as Again, Hard, Good or Easy.
- Schedule reviews with an original steps-and-ease algorithm, daily limits, bounded intervals, relearning, lapse counts and deterministic load spreading.
- Preserve per-learner scheduling state, review history and resumable server-owned study sessions.
- Retry review submissions safely with unique idempotency tokens.
- View personal totals, due cards, 30-day successful recall and a seven-day review forecast.
- Give teachers paginated, aggregate learner reports without revealing card answers.
- Export and delete learner data through Moodle's Privacy API.
- Back up and restore cards, scheduling state, sessions and review history with identifier remapping.
- Use an English interface in the Marketplace package; additional translations are managed through Moodle's AMOS after approval.

### How it works

1. A teacher adds a Recallify activity to a course and creates study cards.
2. A learner starts a study session and sees the prompt with the answer concealed.
3. After revealing the answer, the learner selects Again, Hard, Good or Easy.
4. Recallify records the review and calculates that learner's next due time.
5. The learner can resume progress later; authorised teachers can review aggregate performance.

The scheduler is an independently designed implementation. Recallify does not import or export Anki packages, implement Anki synchronisation, or claim compatibility with Anki, FSRS or SM-2. It includes no Anki source code, translations, protocols, visual assets or brand identity.

### Privacy and data storage

Card content, learner scheduling state, review history and study sessions are stored in the Moodle site's database. Recallify makes no runtime requests to third-party services and includes no analytics, remote assets or user-tracking service.

Privacy metadata, data export, single-user deletion, approved-user-list deletion and whole-activity deletion are implemented and covered by integration tests. Site administrators remain responsible for their Moodle privacy configuration, retention policies and legal obligations.

### Requirements and installation

- Moodle 4.5–5.3, subject to the validation boundaries below.
- A PHP and database environment supported by the selected Moodle release.
- Standard Moodle activity-module installation; no Composer step or additional plugin is required.

For Moodle 4.5, extract the `recallify` directory to `mod/recallify`. For Moodle 5.1 and later, extract it to `public/mod/recallify`. Then run the Moodle upgrade from Site administration or the command line.

The package includes installation, configuration, architecture, scheduling, security, privacy, validation and licensing documentation.

### Validation

Release `0.1.0-beta` received the following local engineering validation:

- Moodle 5.3.2: 26 PHPUnit tests and 80,090 assertions passed on each of MariaDB 11.4.14, MySQL 8.4.13 and PostgreSQL 17.12.
- Moodle 4.5.16+: 26 PHPUnit tests and 80,090 assertions passed on MariaDB 11.4.14.
- Moodle 5.3.2: 2 Behat scenarios and 42 steps passed in headless Chrome.
- PHP syntax and Moodle coding-style checks passed for all 39 PHP files.
- Plugin structure, CSS, Gherkin, upgrade savepoints, Mustache rendering and HTML checks completed successfully, subject to the documented tooling notes.

The full validation report also records manual browser journeys, security checks, read-path microbenchmarks and unresolved limitations.

### Validation boundaries

This is a beta release validated locally on MariaDB, MySQL and PostgreSQL as listed above. Runtime testing has not been completed for SQL Server, every intermediate Moodle branch, production concurrency, multiple browsers, keyboard-only navigation or assistive technologies. These boundaries must be addressed or disclosed before production use; local testing is not a production SLA or Marketplace approval.

### Support

**PUBLISHER TO COMPLETE:** supply the public documentation, issue-tracker, support and security-contact URLs. Define support scope, supported channels, response-time commitments and maintenance policy before publication. Do not publish an SLA that has not been approved by the publisher.

### Licence

Recallify is free software distributed under the GNU General Public License, version 3 or (at your option) any later version. The complete licence text and copyright notices are included in the package.

## 4. Publisher-only fields

Do not paste these placeholders into the public listing. Replace every pending value and verify the resulting URL or commitment before submission.

| Required publisher input | Current status |
|---|---|
| Legal publisher / copyright owner | **PENDING** — confirm whether the provisional `2026 Fortuna` notice is correct |
| Public source repository URL | https://github.com/fortunatolf-tech/Recallify |
| Public issue-tracker URL | https://github.com/fortunatolf-tech/Recallify/issues |
| Public documentation URL | https://github.com/fortunatolf-tech/Recallify/blob/main/README.md |
| Support URL and contact | **PENDING** |
| Responsible disclosure / security contact | **PENDING** |
| Support scope and response times | **PENDING** |
| Free or paid listing | **PENDING — publisher decision**; the current release is fully usable without payment and therefore fits the Marketplace definition of a free plugin |
| Publisher country of registration | **PENDING** — Brazil was not present in the paid-flow country list on 2026-12-10; a publisher registered only in Brazil cannot use the paid flow |
| Price, currency and billing/renewal period | **PENDING — publisher decision; paid flow only** |
| Trial, refund and cancellation terms | **PENDING — publisher decision; paid flow only** |
| Tax, payment and consumer terms | **PENDING — confirm directly with Marketplace and professional advisers; paid flow requires Stripe Connect** |
| Screenshots and captions | **PREPARED** — four reviewed Marketplace derivatives are 480 px wide in `docs/screenshots/marketplace`; the original 1440 × 1000 captures remain preserved in `docs/screenshots` |
| Publisher account acceptance and submission | **PENDING — not authorised by this draft** |

No price, trial, renewal, refund, support or maintenance commitment has been selected on the publisher's behalf.

## 5. Prepared screenshots and captions

Four original screenshots were captured from Moodle 5.3.2 on 2026-12-10 at 1440 × 1000 pixels. They use fictional demonstration users, original biology cards and non-routable example email addresses. No credentials, session tokens, personal data or third-party visual assets are included. The originals remain in `docs/screenshots`. Reviewed Marketplace derivatives, cropped to the functional areas and resized to 480 pixels wide, are in `docs/screenshots/marketplace` and are the versions intended for upload.

### 1. Card management

**Caption:** Teachers can create, search and organise rich-text flashcards, with tags and per-card edit and delete actions.

![Recallify card management showing five original biology flashcards, tags, search and teacher actions](screenshots/marketplace/01-card-management.png)

### 2. Study session

**Caption:** Learners reveal each answer and self-assess recall as Again, Hard, Good or Easy, with the next review interval shown on every option.

![Recallify study session with a revealed answer and Again, Hard, Good and Easy rating buttons](screenshots/marketplace/02-study-session.png)

### 3. Learner dashboard

**Caption:** A personal dashboard summarises total, due, new and studied cards, recent recall and the seven-day review forecast.

![Recallify learner dashboard with study statistics and a seven-day review forecast](screenshots/marketplace/03-learner-dashboard.png)

### 4. Teacher report

**Caption:** Authorised teachers can compare aggregate learner activity, successful recall, lapses and recent review dates without exposing card answers.

![Recallify teacher report with aggregate statistics for fictional demonstration users](screenshots/marketplace/04-teacher-report.png)

## 6. Reviewer and release notes

The following notes may be adapted for the submission form's reviewer field, if available:

- The ZIP contains only the `recallify` plugin directory; Moodle, runtimes, development tools and environment credentials are excluded.
- The repository root must contain `version.php`, `lib.php`, `classes`, `lang` and the other plugin files directly, rather than an extra parent directory.
- No external service, paid dependency, demo credential or network access is required to exercise the core workflow.
- Automated coverage includes scheduling boundaries, card CRUD, session ownership, idempotency, privacy export/deletion, backup/restore remapping and output filtering.
- MariaDB, MySQL and PostgreSQL passed the documented Moodle 5.3.2 integration suite. SQL Server, intermediate supported branches and production concurrency remain validation gaps, not asserted passes.
- Read `docs/VALIDATION.md`, `docs/SECURITY.md`, `docs/PRIVACY.md` and `docs/LEGAL.md` before review or production deployment.

Record the final ZIP checksum and tag in the publisher's release record after all screenshots, metadata and repository decisions are complete.

## 7. Authenticated form mapping and official limits

On 2026-12-10, the authenticated Marketplace submission flow and the current official documentation were inspected. No ZIP was uploaded, no declaration checkbox was selected, no listing was submitted and no publication occurred.

Observed flow:

1. Choose **Free plugin** or **Paid plugin**. A free plugin must be fully usable without payment to the provider and cannot have paid tiers, upgrades or provider-paid functionality.
2. The paid flow requires a country of registration supported by the Marketplace and Stripe Connect. Brazil was not present in the displayed country list. The page states that a publisher whose country is not listed cannot sell plugins but can still submit a free plugin.
3. The free flow opens at `plugins/submit/step1?type=free` and requires the plugin ZIP plus the declaration that the publisher has read the Plugin Submission Guidelines.
4. The next stages shown by the form are **Add details & submit**, **Track & update** and **Review passed**. The details form was not opened because the package requires the corrections listed below before upload.

Current official page and media specifications:

- Short description: up to **270 characters**; plugin cards show only the first **119 characters** before truncation. The prepared short description is 159 characters.
- Full description: up to **7,000 characters**, with rich-text support. The prepared Markdown draft is 4,852 characters including markup (approximately 4,720 plain-text characters).
- Screenshots: at least **128 px wide** and recommended not to exceed **480 px wide**. The four 1440 × 1000 originals therefore need clear Marketplace derivatives no more than 480 px wide.
- Screenshots must accurately represent the current version, be readable and avoid empty states, repetition, personal data, confidential data and misleading information.
- The submitter becomes the lead maintainer. Submission starts archive validation and Moodle plugin CI checks, followed by manual review. Passing review does not publish automatically and does not confirm ownership or correct licensing.

Official references read during this review:

- Plugin Submission Guidelines (updated 17 November 2026): https://moodle.atlassian.net/wiki/external/ODRhYjAyNTY4NDVmNGJlNjljN2ViMzkwYzdmYmIwMGI
- Quick guide to listing a plugin (updated 21 October 2026): https://moodle.atlassian.net/wiki/external/MzFlM2RkYjM3ZDVhNDgyMGJmYjA2ZjIyMzQ1NDRlYmY
- Submit a plugin (updated 17 November 2026): https://moodle.atlassian.net/wiki/external/MTA2NzQ5NWI0YmVmNDMxMWEzZWEyZjBjM2JmYzcyMDY
- Set up and publish your plugin page (updated 12 August 2026): https://moodle.atlassian.net/wiki/external/OTE4YmM3MDlmM2ZjNDczMGFlNzRlZGM0YTlmNGVlNDU
- Maintained Moodle releases: https://moodledev.io/general/releases

## 8. Pre-submission gap review

| Requirement | Observed Recallify status | Required action |
|---|---|---|
| Repository naming convention `moodle-{plugintype}_{pluginname}` | The public repository is named `Recallify` | Rename or migrate to `moodle-mod_recallify`; update source, issue, documentation and Release URLs, then verify redirects and public downloads |
| Only English strings in the submitted plugin; other translations through AMOS after approval | **RESOLVED LOCALLY** — the source and full GitHub package retain `lang/en` and `lang/pt_br`; the separate Marketplace build contains `lang/en` only | Use `recallify-0.1.0-beta-marketplace.zip` for submission and the full `recallify-0.1.0-beta.zip` for Brazilian Portuguese production installations; submit translations through AMOS after approval |
| Cross-database compatibility | **RESOLVED LOCALLY for MariaDB, MySQL and PostgreSQL** — the Moodle 5.3.2 suite passed on MariaDB 11.4.14, MySQL 8.4.13 and PostgreSQL 17.12, with 26 tests and 80,090 assertions on each | Preserve the validation report and disclose that SQL Server, intermediate Moodle branches and production concurrency were not tested; test the exact production environment before deployment |
| Public accessible issue tracker | `https://github.com/fortunatolf-tech/Recallify/issues` was publicly accessible on 2026-12-10 | Keep it public and update the URL if the repository is renamed |
| At least one currently maintained Moodle version | Moodle 4.5 is security-supported and Moodle 5.3 is a current stable LTS; local tests passed on 4.5.16+ and 5.3.2 | Preserve accurate compatibility declarations and disclose the actual tested point releases |
| Screenshot guidance | **RESOLVED LOCALLY** — four original 1440 × 1000 screenshots are preserved; four cropped, visually reviewed 480-pixel-wide derivatives and captions are prepared | Upload the files from `docs/screenshots/marketplace`; recheck their appearance in the Marketplace preview before publication |
| Description limits | Short and full drafts are within the documented limits | Preserve the main value proposition in the first 119 characters and recheck limits after final edits |
| Copyright and publisher identity | The provisional `2026 Fortuna` notice is not yet confirmed | Confirm the legal copyright owner and make `@copyright` and licence notices consistent before submission |
| Support and responsible disclosure | Support scope, response commitments, support contact and security contact remain unresolved | Define and publish only commitments and channels the publisher will maintain |
| Legal and policy responsibility | Original-code documentation is prepared, but no legal clearance or Marketplace approval is implied | Publisher must review the Provider Terms, Product Scope Policy, trademark rules and third-party rights before submission |

The guidelines explicitly list a missing public issue tracker, undocumented PostgreSQL incompatibility, namespace collisions, security non-compliance, missing required Privacy API implementation, missing activity backup/restore, external provider payment requirements, impermissible copyright use and certain product-scope or trademark issues as approval blockers. Recallify already implements Privacy API and activity backup/restore, but those implementations and the other code-level requirements remain subject to the Marketplace's own automated and manual review.

Do not upload the existing public Release ZIP as the Marketplace candidate. The separate English-only Marketplace package addresses the language requirement locally, and the database and screenshot items are resolved as documented above. The repository name, legal publisher, support/security contacts and commercial model remain unresolved. Regenerate and verify the final release record after those decisions, and obtain explicit publisher authorisation before submission.
