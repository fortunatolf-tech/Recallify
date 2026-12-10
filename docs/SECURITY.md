# Security model

## Authentication and authorization

Every entry point loads Moodle, resolves the activity and course module, calls `require_login()`, and checks the relevant capability. Card management and reports use separate capabilities from studying. Availability restrictions and course visibility remain under Moodle's access control.

Learner state, sessions, and review logs are always queried with the current Moodle user ID. Session lookup and completion verify both activity and owner. Card writes verify that the card belongs to the requested activity.

## Request integrity

- Start, reveal, rate, finish, create, update, suspend, and delete actions require POST and a valid Moodle sesskey.
- State-changing actions sent by GET are rejected.
- Numeric inputs use Moodle parameter types; ratings and scheduler states are bounded.
- A card cannot be answered before its server-side due time or beyond daily limits.
- Browser-supplied answer duration is capped to `[0, 3600]` seconds and is only an approximate metric, not trusted proof of effort.

## Cross-site scripting and output

Teacher-authored prompt and answer HTML is rendered with Moodle `format_text()` and the activity context. File embedding is disabled in the card editor. Plain-text management previews use `html_to_text()` and Mustache's escaped variables.

An integration test submits a prompt containing a `<script>` element and an image `onerror` handler and asserts that the rendered study HTML contains neither executable payload. This is a targeted regression test, not a substitute for a full security audit.

## Transaction safety and replay resistance

Review creation runs in a delegated database transaction. Session, card, and state records are locked using a driver-specific implementation. The unique card/user index keeps progress unified and the unique review UUID prevents duplicate submissions.

UUID lookup is repeated after session locking to handle a competing request. Replaying the same token returns the already persisted state without adding another log or session counter. A token belonging to another user or activity is rejected.

## Database and reporting boundaries

Queries use Moodle DML parameter binding and table-name abstraction. Management and teacher reports are paginated. Queue and report queries have supporting indexes. Reports contain aggregate progress and identity fields but no card prompt or answer content.

The package contains no runtime JavaScript, remote requests, external fonts, trackers, web services, or third-party runtime libraries.

## Local security validation

Manual browser checks covered:

- learner access denied to card management, editing, and reports;
- cross-user session access rejected;
- start and finish operations rejected by GET or without a sesskey;
- duplicate answer submission producing one history row and one session counter;
- answer concealed until reveal;
- server-side review limits and card due times covered by integration tests.

The development sites run Moodle `DEBUG_DEVELOPER`; rejected requests can therefore produce HTTP 500 exception pages with development details. Production sites must use Moodle's recommended production debugging settings.

## Remaining assurance work

The automated Moodle 5.3.2 integration suite passed on MariaDB 11.4.14, MySQL 8.4.13 and PostgreSQL 17.12, including transaction and record-locking paths. This is not a production concurrency or lock-contention test. This release has not received an independent penetration test, formal accessibility audit, production concurrency test, or runtime validation on SQL Server. Physical keyboard-only navigation still requires a manual assistive-technology and keyboard pass. Security issues should be reported privately through the publisher's future security-contact channel rather than a public issue containing exploit details.
