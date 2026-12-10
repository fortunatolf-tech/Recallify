# Recallify scheduling algorithm

## Scope

Recallify uses an independently designed steps-and-ease scheduler. It is not a reproduction of Anki, FSRS, SM-2, or any third-party implementation, and no scheduling compatibility is claimed. The domain service is pure PHP: it receives a state, rating, timestamp, and settings and returns a new state without database or output access.

## State model

Each card/user pair has one persistent state:

- `NEW`: never studied;
- `LEARNING`: progressing through minute-based steps;
- `REVIEW`: graduated to day-based intervals;
- `RELEARNING`: a review card that failed and returned to the first step.

The state also stores step index, ease, interval in days, due timestamp, repetitions, lapses, first-seen time, and last-review time. Initial ease is `2.50`; all calculated ease values are clamped to `[1.30, 2.80]` and rounded to two decimals. Maximum interval is clamped to `[1, 36500]` days.

## Elapsed time

For review cards, let:

- `I` be the previous interval in days;
- `E = max(0, floor((now - lastreviewed) / 86400))` be whole elapsed days;
- `B = max(1, I, E)` be the interval base;
- `F` be the current ease.

Using `E` prevents an overdue card from advancing only by its original short interval. Learning steps use seconds; graduated intervals use fixed 86,400-second days rather than calendar-day boundaries.

## Rating transitions

### Again

- A new or learning card enters `LEARNING`; a review card enters `RELEARNING`.
- Step and interval become zero and due time is `now + steps[0] × 60` seconds.
- For a review card, ease becomes `F - 0.20` and lapses increase by one.

### Hard

For a review card:

- interval becomes `round(B × 1.20)` days;
- ease becomes `F - 0.15`;
- state remains `REVIEW`.

For other states, the card remains `LEARNING` at the current valid step and repeats after `max(1, ceil(step / 2))` minutes.

### Good

For a review card, interval becomes `round(B × F)` days.

For a relearning card, it returns to `REVIEW` with a one-day interval.

For other learning states, Good advances to the next configured step. If no step remains, the card graduates to `REVIEW` with a one-day interval.

### Easy

- A new, learning, or relearning card graduates immediately to `REVIEW` with a four-day interval.
- A review card receives interval `round(B × F × 1.30)` days.
- Ease becomes `F + 0.15`.

After every rating, bounds are applied. Every card in `REVIEW` receives a minimum interval of one day and due time `now + interval × 86400`.

## Deterministic interval spreading

Actual review writes enable a deterministic ±5% adjustment for intervals longer than one day:

1. Compute `crc32(stateid + ':' + repetitions + ':' + rating)`.
2. Select an integer percentage from `-5` through `5` using the hash modulo 11.
3. Calculate `round(interval × (1 + percentage / 100))`.
4. Clamp the result to one day and the configured maximum.

There is no unseeded randomness. Identical state and rating inputs produce the same adjustment. Button previews omit this adjustment and therefore display the unfuzzed estimate.

## Queue and persistence rules

- Due cards take priority over unseen cards; due time, display order, and card ID provide deterministic ordering.
- New cards are introduced only while the learner is below the activity's per-day limit.
- All answers count toward the daily review limit.
- The server rechecks card ownership, suspension, due time, and daily limits during the transactional write.
- A unique answer UUID makes retries and double-clicks idempotent.
- Card/state/session records are locked using the active Moodle database driver's supported mechanism.

The automated integration suite, including transaction and record-locking paths, passed on MariaDB 11.4.14, MySQL 8.4.13 and PostgreSQL 17.12. No production concurrency or lock-contention test was performed; SQL Server and each intended production environment still require specific validation.
