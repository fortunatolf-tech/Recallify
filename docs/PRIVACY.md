# Privacy and personal data

## Data stored by Recallify

Recallify stores personal learning data in three tables:

- `recallify_state`: user ID, learning status, scheduling values, ease, interval, due time, repetition and lapse counters, first-seen and last-review timestamps.
- `recallify_sessions`: user ID, activity, start and finish times, answer and successful-recall counters, and approximate answer duration.
- `recallify_logs`: user ID, activity, session, card, self-assessment, before/after scheduling snapshots, answer duration, review timestamp, and idempotency UUID.

Cards and activity settings are course-authored content rather than learner submissions. Teacher reports additionally display identity fields already held by Moodle, including name and email, to authorised users.

Moodle's own event/log subsystem can record activity views and card/review events. Those core records are governed by Moodle's logging and privacy configuration, not by a separate Recallify retention mechanism.

## Network and external processors

The plugin sends no learner data to external services. It uses no analytics, tracking pixels, remote fonts, third-party CDNs, Anki sync service, or external APIs. Personal study data remains in the site's Moodle database unless the site exports or backs it up through normal Moodle operations.

## Privacy API implementation

The provider:

- declares all three learner tables in the privacy metadata registry;
- discovers activity contexts containing states, sessions, or logs for a user;
- discovers users with data in an activity for approved-user-list operations;
- exports sessions, card states, and review history with transformed timestamps and related card text;
- deletes one user's data in approved activity contexts;
- deletes approved user lists in an activity;
- deletes all learner data for an expired activity context while retaining activity settings and authored cards.

Integration tests cover context discovery, user-list discovery, export contents, selected-user deletion, approved-user-list deletion, and whole-context deletion.

## Retention and organisational responsibilities

The site administrator remains responsible for lawful basis, notices, retention schedules, access requests, backup retention, and regional requirements. Before production use:

1. Document Recallify in the site's privacy notice and data inventory.
2. Test an actual export and deletion request through Moodle's privacy interface.
3. Define how long review history and sessions are required for the educational purpose.
4. Include database and Moodle backups in retention and deletion procedures.
5. Restrict `mod/recallify:viewreports` to staff with a legitimate need.
6. Review any future integration or external service before enabling it.

Deleting a card or activity permanently removes associated learner records. Restoring a backup with user data can recreate those records in the restored activity; retention procedures must account for this behaviour.
