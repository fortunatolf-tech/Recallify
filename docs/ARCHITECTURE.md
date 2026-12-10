# Recallify architecture

## Purpose and boundaries

Recallify is an original Moodle activity module for teacher-authored flashcards and per-student spaced practice. It does not contain Anki source code, translations, images, trademarks, database schemas, protocol code, or bundled third-party libraries. Its scheduler is an independently written ease-and-steps implementation; it is not advertised as FSRS, SM-2, or Anki-compatible.

The component name is `mod_recallify`; the install directory is `mod/recallify` (Moodle 4.5) or `public/mod/recallify` (Moodle 5.1+).

## Runtime model

- **Activity (`recallify`)**: course-owned deck configuration, including daily new-card and review limits, learning steps, and maximum interval.
- **Card (`recallify_cards`)**: teacher-authored front/back HTML, optional tags, display order, and suspension flag. Cards belong to exactly one activity.
- **State (`recallify_state`)**: one row per card and user. Stores new/learning/review/relearning state, ease factor, interval, step, due time, counters, and first/last review timestamps. The unique card/user index prevents split progress across devices.
- **Review log (`recallify_logs`)**: append-only answer history. A client-generated UUID has a unique index and makes answer submission idempotent. Before/after snapshots make reports auditable.
- **Study session (`recallify_sessions`)**: groups logs into a server-owned session for progress display and session summaries.

Moodle remains responsible for authentication, enrolment, capabilities, contexts, sesskeys, database portability, output escaping, text filtering, logging, backup, privacy requests, and course integration.

## Scheduler contract

`mod_recallify\scheduler` is a pure domain service. Given a state, a rating (Again/Hard/Good/Easy), a timestamp, and activity settings, it returns a new state without database or output access. This makes boundary and long-horizon behaviour deterministic in PHPUnit.

- New and failed cards use configurable minute-based learning steps.
- Good advances a learning step or graduates the card.
- Easy graduates immediately with a small ease increase.
- Review intervals respond to rating, previous interval, elapsed time, and bounded ease.
- Again increments lapses and enters relearning.
- Optional deterministic fuzz spreads future load without unseeded randomness.
- Interval, ease, due time, ratings, and state values are validated and bounded.

## Request safety and consistency

Every state-changing route uses POST, `require_sesskey()`, login, the relevant activity capability, and object-to-activity verification. Answer processing locks the card/state/session inside a database transaction. UUID uniqueness makes browser retries and double-clicks harmless. Students can read and mutate only their own state and sessions; teachers require separate capabilities for cards and aggregate reports.

## Reporting and scale

Queues use indexed `(recallifyid, suspended)` and `(userid, due)` lookups. Management is paginated. Student summaries use aggregate SQL and a seven-day forecast. Teacher reports are paginated and contain no answer content. No runtime remote service, tracking pixel, external font, JavaScript framework, or third-party tracker is used.

## Privacy and lifecycle

The privacy provider declares all user tables, exports states/logs/sessions per module context, supports single-user and approved-user-list deletion, and deletes all learner data for an expired module context. Backup includes cards and optional user data; restore remaps activity/card/user IDs. Activity deletion removes dependent records in an explicit order.

## Validation layers

1. Pure scheduler unit tests, including invalid input and multi-year bounds.
2. Moodle integration tests for CRUD, capabilities, queue isolation, idempotency, reporting, privacy, and activity deletion.
3. Behat journeys specified for teacher card creation and student review; syntax is linted, but execution requires a configured browser driver.
4. PHP lint, Moodle coding style, PHP Mess Detector, Mustache, HTML, and CSS checks.
5. Manual localhost journeys on Moodle 4.5 LTS and 5.3 LTS with authorization, output-safety, and responsive-layout checks.
6. Repeatable seeded read-path microbenchmark with recorded timings and database query counts.

Executed results, benchmark measurements, intentional static-analysis exceptions, and unexecuted checks are recorded in `docs/VALIDATION.md`.
