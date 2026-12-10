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
| Repository name | `Recallify` (publisher-selected) |
| Release | `0.1.0-beta` |
| Version | `2026121000` |
| Maturity | Beta |
| Minimum Moodle version | Moodle 4.5, build `2024100700` |
| Declared Moodle branches | 4.5–5.3 |
| Runtime-validated versions | Moodle 4.5.16+ and Moodle 5.3.2, using MariaDB |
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
- Use English or Brazilian Portuguese interfaces.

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

- Moodle 5.3.2: 26 PHPUnit tests and 80,090 assertions passed.
- Moodle 4.5.16+: 26 PHPUnit tests and 80,090 assertions passed.
- Moodle 5.3.2: 2 Behat scenarios and 42 steps passed in headless Chrome.
- PHP syntax and Moodle coding-style checks passed for all 39 PHP files.
- Plugin structure, CSS, Gherkin, upgrade savepoints, Mustache rendering and HTML checks completed successfully, subject to the documented tooling notes.

The full validation report also records manual browser journeys, security checks, read-path microbenchmarks and unresolved limitations.

### Validation boundaries

This is a beta release validated locally with MariaDB. Runtime testing has not been completed for PostgreSQL, MySQL or SQL Server, every intermediate Moodle branch, production concurrency, multiple browsers, keyboard-only navigation or assistive technologies. These boundaries must be addressed or disclosed before production use; local testing is not a production SLA or Marketplace approval.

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
| Free or paid listing | **PENDING — publisher decision** |
| Price, currency and billing/renewal period | **PENDING — publisher decision** |
| Trial, refund and cancellation terms | **PENDING — publisher decision** |
| Tax, payment and consumer terms | **PENDING — confirm directly with Marketplace and professional advisers** |
| Screenshots and captions | **PREPARED** — four original 1440 × 1000 captures are included in `docs/screenshots`; publisher must confirm current media specifications and upload them |
| Publisher account acceptance and submission | **PENDING — not authorised by this draft** |

No price, trial, renewal, refund, support or maintenance commitment has been selected on the publisher's behalf.

## 5. Prepared screenshots and captions

Four original screenshots were captured from Moodle 5.3.2 on 2026-12-10 at 1440 × 1000 pixels. They use fictional demonstration users, original biology cards and non-routable example email addresses. No credentials, session tokens, personal data or third-party visual assets are included. The publisher must confirm current Marketplace media specifications before uploading them.

### 1. Card management

**Caption:** Teachers can create, search and organise rich-text flashcards, with tags and per-card edit and delete actions.

![Recallify card management showing five original biology flashcards, tags, search and teacher actions](screenshots/01-card-management.png)

### 2. Study session

**Caption:** Learners reveal each answer and self-assess recall as Again, Hard, Good or Easy, with the next review interval shown on every option.

![Recallify study session with a revealed answer and Again, Hard, Good and Easy rating buttons](screenshots/02-study-session.png)

### 3. Learner dashboard

**Caption:** A personal dashboard summarises total, due, new and studied cards, recent recall and the seven-day review forecast.

![Recallify learner dashboard with study statistics and a seven-day review forecast](screenshots/03-learner-dashboard.png)

### 4. Teacher report

**Caption:** Authorised teachers can compare aggregate learner activity, successful recall, lapses and recent review dates without exposing card answers.

![Recallify teacher report with aggregate statistics for fictional demonstration users](screenshots/04-teacher-report.png)

## 6. Reviewer and release notes

The following notes may be adapted for the submission form's reviewer field, if available:

- The ZIP contains only the `recallify` plugin directory; Moodle, runtimes, development tools and environment credentials are excluded.
- The repository root must contain `version.php`, `lib.php`, `classes`, `lang` and the other plugin files directly, rather than an extra parent directory.
- No external service, paid dependency, demo credential or network access is required to exercise the core workflow.
- Automated coverage includes scheduling boundaries, card CRUD, session ownership, idempotency, privacy export/deletion, backup/restore remapping and output filtering.
- MariaDB was used for runtime validation. Other database drivers and intermediate supported branches remain validation gaps, not asserted passes.
- Read `docs/VALIDATION.md`, `docs/SECURITY.md`, `docs/PRIVACY.md` and `docs/LEGAL.md` before review or production deployment.

Record the final ZIP checksum and tag in the publisher's release record after all screenshots, metadata and repository decisions are complete.

## 7. Form-mapping limitation and official references

The current official guideline link was identified as:

- Moodle Marketplace Plugin Submission Guidelines: https://moodle.atlassian.net/wiki/external/ODRhYjAyNTY4NDVmNGJlNjljN2ViMzkwYzdmYmIwMGI

On 2026-12-10, the public fetch returned the Confluence shell without readable guideline content, and the authenticated Marketplace submission form was not accessed. Consequently, this draft does **not** invent required fields, character limits, media dimensions or commercial form options. The publisher must map this content to the actual form and resolve any additional requirements at submission time.

Supplemental references:

- Moodle Marketplace: https://marketplace.moodle.com/
- Moodle Developer Resources — legacy contribution checklist: https://moodledev.io/general/community/plugincontribution/checklist

The legacy checklist is explicitly marked by Moodle as unsuitable as the current process for new submissions. It was used only to organise common metadata categories, not represented as the current Marketplace approval procedure.
