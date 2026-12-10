# Changelog

## 0.1.0-beta — 2026-12-10

### Added

- Moodle activity module supporting Moodle 4.5–5.3 and PHP 8.1 syntax.
- Rich-text card authoring, editing, search, tags, suspension, deletion, and pagination.
- Original steps-and-ease spaced-practice scheduler with Again, Hard, Good, and Easy ratings.
- Per-user progress, server-owned sessions, daily limits, due-card enforcement, and idempotent review submission.
- Learner dashboard, seven-day forecast, and aggregate paginated teacher reports.
- Privacy API metadata, export, user-list discovery, and deletion workflows.
- Moodle 2 backup and restore with optional learner data and full identifier remapping.
- English and Brazilian Portuguese language packs and an original SVG icon.
- PHPUnit integration and long-horizon scheduler tests, output-safety tests, and specified Behat journeys.
- Installation, algorithm, security, privacy, validation, licensing, and submission documentation.
- Draft English Marketplace metadata, public listing copy, reviewer notes, and four reviewed original screenshots with captions.
- Learner-report regression coverage for complete name fields and aggregate metrics.

### Fixed

- Preserve the course-module ID when editing a card so the update returns to the correct activity.
- Supply all Moodle name fields in the teacher report query so `fullname()` works with developer debugging enabled.
- Load the Behat context correctly before Moodle bootstrap and import the table fixture type.

### Validated

- 2 Behat scenarios and 42 browser steps passed on Moodle 5.3.2 with headless Chrome 158.
- 26 tests and 80,090 assertions passed on Moodle 4.5.16+ / PHP 8.3.37.
- 26 tests and 80,090 assertions passed on Moodle 5.3.2 / PHP 8.4.28.
- PHP lint, Moodle coding style, plugin structure, CSS, Gherkin, upgrade savepoints, Mustache rendering, and HTML validation completed.
- Manual teacher and learner browser journeys completed on both Moodle versions, including authorization, CSRF, idempotency, mobile layout, and study workflow checks.

See `docs/VALIDATION.md` for evidence, benchmark measurements, intentional static-analysis exceptions, and unexecuted checks.
