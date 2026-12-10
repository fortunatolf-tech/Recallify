<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Study sessions, queues and idempotent review persistence.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify;

use context_module;
use stdClass;

/**
 * Coordinates learner-owned study data.
 */
class study_manager {
    /**
     * Start or resume an active session.
     *
     * @param int $recallifyid Activity ID.
     * @param int $userid Learner ID.
     * @return stdClass Session record.
     */
    public static function start_session(int $recallifyid, int $userid): stdClass {
        global $DB;

        $transaction = $DB->start_delegated_transaction();
        // The activity row serialises concurrent session creation for this deck.
        db_lock::record('recallify', ['id' => $recallifyid], MUST_EXIST);
        $existing = $DB->get_record('recallify_sessions', [
            'recallifyid' => $recallifyid,
            'userid' => $userid,
            'finishedat' => 0,
        ], '*', IGNORE_MULTIPLE);
        if ($existing) {
            $transaction->allow_commit();
            return $existing;
        }

        $session = (object)[
            'recallifyid' => $recallifyid,
            'userid' => $userid,
            'startedat' => time(),
            'finishedat' => 0,
            'reviews' => 0,
            'correct' => 0,
            'duration' => 0,
        ];
        $session->id = $DB->insert_record('recallify_sessions', $session);
        $transaction->allow_commit();
        return $session;
    }

    /**
     * Finish a learner-owned session.
     *
     * @param int $sessionid Session ID.
     * @param int $recallifyid Activity ID.
     * @param int $userid Learner ID.
     * @return stdClass Updated session.
     */
    public static function finish_session(int $sessionid, int $recallifyid, int $userid): stdClass {
        global $DB;

        $transaction = $DB->start_delegated_transaction();
        $session = db_lock::record('recallify_sessions', ['id' => $sessionid]);
        if (!$session || (int)$session->recallifyid !== $recallifyid || (int)$session->userid !== $userid) {
            throw new \moodle_exception('invalidsession', 'mod_recallify');
        }
        if ($session->finishedat) {
            $transaction->allow_commit();
            return $session;
        }
        $session->finishedat = time();
        $DB->update_record('recallify_sessions', $session);
        $transaction->allow_commit();
        return $session;
    }

    /**
     * Return a session if the learner owns it.
     *
     * @param int $sessionid Session ID.
     * @param int $recallifyid Activity ID.
     * @param int $userid Learner ID.
     * @return stdClass Session record.
     */
    public static function get_session(int $sessionid, int $recallifyid, int $userid): stdClass {
        global $DB;

        $session = $DB->get_record('recallify_sessions', [
            'id' => $sessionid,
            'recallifyid' => $recallifyid,
            'userid' => $userid,
        ]);
        if (!$session || $session->finishedat) {
            throw new \moodle_exception('invalidsession', 'mod_recallify');
        }
        return $session;
    }

    /**
     * Select the next due card, then an unseen card within daily limits.
     *
     * @param stdClass $activity Activity record.
     * @param int $userid Learner ID.
     * @param int $now Current timestamp.
     * @return stdClass|null Card record or null.
     */
    public static function next_card(stdClass $activity, int $userid, int $now): ?stdClass {
        global $DB;

        $daystart = usergetmidnight($now);
        $reviews = $DB->count_records_select(
            'recallify_logs',
            'recallifyid = :deck AND userid = :userid AND reviewedat >= :daystart',
            ['deck' => $activity->id, 'userid' => $userid, 'daystart' => $daystart]
        );
        if ($reviews >= (int)$activity->reviewsperday) {
            return null;
        }

        $newtoday = $DB->count_records_select(
            'recallify_state',
            'userid = :userid AND firstseen >= :daystart AND cardid IN ' .
            '(SELECT id FROM {recallify_cards} WHERE recallifyid = :deck)',
            ['userid' => $userid, 'daystart' => $daystart, 'deck' => $activity->id]
        );
        $canintroduce = $newtoday < (int)$activity->newperday ? 1 : 0;

        $sql = "SELECT c.*
                  FROM {recallify_cards} c
             LEFT JOIN {recallify_state} s ON s.cardid = c.id AND s.userid = :userid
                 WHERE c.recallifyid = :deck
                   AND c.suspended = 0
                   AND ((s.id IS NOT NULL AND s.due <= :now)
                        OR (s.id IS NULL AND :canintroduce = 1))
              ORDER BY CASE WHEN s.id IS NULL THEN 1 ELSE 0 END,
                       s.due ASC, c.sortorder ASC, c.id ASC";
        $cards = $DB->get_records_sql($sql, [
            'userid' => $userid,
            'deck' => $activity->id,
            'now' => $now,
            'canintroduce' => $canintroduce,
        ], 0, 1);

        return $cards ? reset($cards) : null;
    }

    /**
     * Record one answer atomically and idempotently.
     *
     * @param stdClass $activity Activity record.
     * @param int $cardid Card ID.
     * @param int $userid Learner ID.
     * @param int $sessionid Session ID.
     * @param int $rating Answer rating.
     * @param string $uuid Unique answer token.
     * @param int $now Answer timestamp.
     * @param int $duration Client-reported seconds, capped at one hour.
     * @return stdClass Persisted state.
     */
    public static function review(
        stdClass $activity,
        int $cardid,
        int $userid,
        int $sessionid,
        int $rating,
        string $uuid,
        int $now,
        int $duration = 0
    ): stdClass {
        global $DB;

        if (!preg_match('/^[a-f0-9-]{16,36}$/', $uuid)) {
            throw new \moodle_exception('invalidrating', 'mod_recallify');
        }

        $transaction = $DB->start_delegated_transaction();
        $existingstate = self::existing_review_state($activity->id, $userid, $uuid);
        if ($existingstate) {
            $transaction->allow_commit();
            return $existingstate;
        }

        $session = self::locked_session($sessionid, $activity->id, $userid);
        // Another request may have committed the same token while this one waited.
        $existingstate = self::existing_review_state($activity->id, $userid, $uuid);
        if ($existingstate) {
            $transaction->allow_commit();
            return $existingstate;
        }

        self::locked_card($cardid, $activity->id);
        $state = db_lock::record('recallify_state', ['cardid' => $cardid, 'userid' => $userid]);
        self::assert_review_allowed($activity, $userid, $state, $now);
        if (!$state) {
            $state = scheduler::initial_state($now);
            $state->cardid = $cardid;
            $state->userid = $userid;
        }
        $previous = clone $state;
        $updated = scheduler::schedule($state, $rating, $now, [
            'learningsteps' => $activity->learningsteps,
            'maxinterval' => $activity->maxinterval,
            'fuzz' => true,
        ]);
        $updated->cardid = $cardid;
        $updated->userid = $userid;
        $updated->timecreated = $state->timecreated ?: $now;
        $updated = self::persist_state($state, $updated);

        $log = (object)[
            'uuid' => $uuid,
            'sessionid' => $sessionid,
            'cardid' => $cardid,
            'recallifyid' => $activity->id,
            'userid' => $userid,
            'rating' => $rating,
            'previousstatus' => $previous->status,
            'newstatus' => $updated->status,
            'previousinterval' => $previous->intervaldays,
            'newinterval' => $updated->intervaldays,
            'previousease' => $previous->ease,
            'newease' => $updated->ease,
            'duration' => max(0, min(3600, $duration)),
            'reviewedat' => $now,
        ];
        $DB->insert_record('recallify_logs', $log);

        $session->reviews++;
        $session->correct += $rating >= scheduler::RATING_GOOD ? 1 : 0;
        $session->duration += $log->duration;
        $DB->update_record('recallify_sessions', $session);
        $transaction->allow_commit();

        \mod_recallify\event\card_reviewed::create([
            'objectid' => $cardid,
            'context' => context_module::instance($activity->cmid),
            'relateduserid' => $userid,
            'other' => ['rating' => $rating, 'recallifyid' => $activity->id],
        ])->trigger();

        return $updated;
    }

    /**
     * Lock a card and verify that it can be reviewed in this activity.
     *
     * @param int $cardid Card ID.
     * @param int $recallifyid Activity ID.
     * @return stdClass Locked card.
     */
    private static function locked_card(int $cardid, int $recallifyid): stdClass {
        $card = db_lock::record('recallify_cards', ['id' => $cardid]);
        if (!$card || (int)$card->recallifyid !== $recallifyid || $card->suspended) {
            throw new \moodle_exception('invalidcard', 'mod_recallify');
        }
        return $card;
    }

    /**
     * Insert or update the learner's scheduling state.
     *
     * @param stdClass $previous Previous state.
     * @param stdClass $updated Calculated state.
     * @return stdClass Persisted state including its ID.
     */
    private static function persist_state(stdClass $previous, stdClass $updated): stdClass {
        global $DB;

        if ($previous->id) {
            $updated->id = $previous->id;
            $DB->update_record('recallify_state', $updated);
            return $updated;
        }

        $updated->id = $DB->insert_record('recallify_state', $updated);
        return $updated;
    }

    /**
     * Return the state already recorded for an idempotency token.
     *
     * @param int $recallifyid Activity ID.
     * @param int $userid Learner ID.
     * @param string $uuid Unique answer token.
     * @return stdClass|null Existing state, or null for a new token.
     */
    private static function existing_review_state(int $recallifyid, int $userid, string $uuid): ?stdClass {
        global $DB;

        $existing = $DB->get_record('recallify_logs', ['uuid' => $uuid]);
        if (!$existing) {
            return null;
        }
        if ((int)$existing->userid !== $userid || (int)$existing->recallifyid !== $recallifyid) {
            throw new \moodle_exception('invalidsession', 'mod_recallify');
        }
        return $DB->get_record(
            'recallify_state',
            ['cardid' => $existing->cardid, 'userid' => $userid],
            '*',
            MUST_EXIST
        );
    }

    /**
     * Enforce availability and daily limits at the persistence boundary.
     *
     * @param stdClass $activity Activity record.
     * @param int $userid Learner ID.
     * @param stdClass|false $state Existing state, if any.
     * @param int $now Answer timestamp.
     */
    private static function assert_review_allowed(stdClass $activity, int $userid, $state, int $now): void {
        global $DB;

        $daystart = usergetmidnight($now);
        $reviews = $DB->count_records_select(
            'recallify_logs',
            'recallifyid = :deck AND userid = :userid AND reviewedat >= :daystart',
            ['deck' => $activity->id, 'userid' => $userid, 'daystart' => $daystart]
        );
        if ($reviews >= (int)$activity->reviewsperday) {
            throw new \moodle_exception('reviewlimit', 'mod_recallify');
        }
        if ($state && (int)$state->due > $now) {
            throw new \moodle_exception('invalidcard', 'mod_recallify');
        }
        if (!$state) {
            $newtoday = $DB->count_records_select(
                'recallify_state',
                'userid = :userid AND firstseen >= :daystart AND cardid IN ' .
                '(SELECT id FROM {recallify_cards} WHERE recallifyid = :deck)',
                ['userid' => $userid, 'daystart' => $daystart, 'deck' => $activity->id]
            );
            if ($newtoday >= (int)$activity->newperday) {
                throw new \moodle_exception('invalidcard', 'mod_recallify');
            }
        }
    }

    /**
     * Generate a random answer token without an external dependency.
     *
     * @return string UUID-shaped token.
     */
    public static function new_token(): string {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        $hex = bin2hex($bytes);
        return substr($hex, 0, 8) . '-' . substr($hex, 8, 4) . '-' . substr($hex, 12, 4) . '-' .
            substr($hex, 16, 4) . '-' . substr($hex, 20, 12);
    }

    /**
     * Fetch and lock a valid active session.
     *
     * @param int $sessionid Session ID.
     * @param int $recallifyid Activity ID.
     * @param int $userid Learner ID.
     * @return stdClass Locked session.
     */
    private static function locked_session(int $sessionid, int $recallifyid, int $userid): stdClass {
        $session = db_lock::record('recallify_sessions', ['id' => $sessionid]);
        if (
            !$session || (int)$session->recallifyid !== $recallifyid ||
                (int)$session->userid !== $userid || $session->finishedat
        ) {
            throw new \moodle_exception('invalidsession', 'mod_recallify');
        }
        return $session;
    }
}
