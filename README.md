# Recallify for Moodle

Recallify is an original Moodle activity module for teacher-authored flashcards and per-learner spaced practice. It provides a complete study workflow without external services, JavaScript frameworks, bundled runtime libraries, or user tracking.

**Component:** `mod_recallify`
**Release:** `0.1.0-beta`
**Supported Moodle branches:** 4.5–5.3
**License:** GNU GPL v3 or later

## Features

- Create, edit, search, suspend, and delete rich-text study cards with optional tags.
- Study with concealed answers and Again, Hard, Good, and Easy self-assessments.
- Use an independently designed steps-and-ease scheduler with daily limits, bounded intervals, relearning, lapse counts, and deterministic load spreading.
- Persist progress by Moodle user so learners can continue in different browsers and devices connected to the same site.
- Resume server-owned study sessions and safely retry answers through unique idempotency tokens.
- Review personal totals, 30-day successful recall, due cards, and a seven-day forecast.
- Give teachers paginated, aggregate learner reports without exposing card answers.
- Export and delete learner data through Moodle's Privacy API.
- Back up and restore cards, scheduling state, sessions, and review history with identifier remapping.
- Use English or Brazilian Portuguese interfaces in the GitHub source and full release. The Marketplace submission ZIP contains English only; translations are submitted through AMOS after approval.

Recallify does **not** import or export Anki packages, implement Anki synchronization, or claim FSRS, SM-2, or Anki scheduling compatibility. No Anki source code, translations, visual assets, protocols, or brand identity are included.

## Installation

For Moodle 4.5, extract the `recallify` directory to `mod/recallify`. For Moodle 5.1 and later, extract it to `public/mod/recallify`. Then run the Moodle upgrade from Site administration or the command line.

See the [Brazilian Portuguese installation and configuration guide](docs/INSTALL.pt_BR.md) for prerequisites, settings, permissions, upgrade, and removal instructions.

## Distribution packages

- The **GitHub full package** retains `lang/en` and `lang/pt_br` for production installations that need Brazilian Portuguese.
- The **Marketplace package** contains `lang/en` only, as required by the current submission guidelines. It is built separately and does not remove or modify translations in the source tree or full package.

## Documentation

- [Architecture](docs/ARCHITECTURE.md)
- [Scheduling algorithm](docs/ALGORITHM.md)
- [Security model](docs/SECURITY.md)
- [Privacy and personal data](docs/PRIVACY.md)
- [Validation report](docs/VALIDATION.md)
- [Marketplace listing draft and original screenshots](docs/MARKETPLACE.md)
- [Marketplace submission checklist](docs/SUBMISSION.md)
- [Requirements baseline and official references](docs/REQUIREMENTS.md)
- [Licensing and intellectual-property review](docs/LEGAL.md)

## Capabilities

The module defines separate capabilities for adding activities, viewing an activity, studying, managing cards, and viewing learner reports. Administrators can override these permissions using Moodle's normal role system.

## Privacy and network behaviour

Learner scheduling state, review history, and study sessions remain in the Moodle database. The plugin makes no runtime requests to third-party services and includes no analytics or remote assets. Privacy metadata, export, single-user deletion, approved-user-list deletion, and whole-activity deletion are implemented and covered by integration tests.

## Project status

This is a beta engineering release validated locally on Moodle 4.5.16+ and Moodle 5.3.2 with MariaDB. The Moodle 5.3.2 suite also passed on MySQL 8.4.13 and PostgreSQL 17.12: each database run completed 26 tests and 80,090 assertions. SQL Server, production concurrency and intermediate Moodle branches have not received runtime validation. On Moodle 5.3, both Behat journeys passed in headless Chrome: 2 scenarios and 42 steps. Manual browser journeys were also performed. Read the validation report before production deployment.

Marketplace submission, commercial terms, publisher metadata, final screenshots, support commitments, and legal approval remain publisher responsibilities. Local validation does not imply Moodle Marketplace acceptance or endorsement.

## Copyright and license

Copyright (c) 2026 Fortuna.

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version. See [LICENSE](LICENSE).
