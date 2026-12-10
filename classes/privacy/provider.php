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
 * Privacy API for learner-owned scheduling data.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify\privacy;

use context;
use context_module;
use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\helper;
use core_privacy\local\request\transform;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Describes, exports and deletes personal study records.
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Describe every database table containing personal data.
     *
     * @param collection $items Metadata collection.
     * @return collection Updated collection.
     */
    public static function get_metadata(collection $items): collection {
        $items->add_database_table('recallify_state', [
            'userid' => 'privacy:metadata:recallify_state:userid',
            'status' => 'privacy:metadata:recallify_state:status',
            'due' => 'privacy:metadata:recallify_state:due',
            'firstseen' => 'privacy:metadata:recallify_state:firstseen',
            'lastreviewed' => 'privacy:metadata:recallify_state:lastreviewed',
        ], 'privacy:metadata:recallify_state');
        $items->add_database_table('recallify_sessions', [
            'userid' => 'privacy:metadata:recallify_sessions:userid',
            'startedat' => 'privacy:metadata:recallify_sessions:startedat',
            'finishedat' => 'privacy:metadata:recallify_sessions:finishedat',
            'reviews' => 'privacy:metadata:recallify_sessions:reviews',
            'duration' => 'privacy:metadata:recallify_sessions:duration',
        ], 'privacy:metadata:recallify_sessions');
        $items->add_database_table('recallify_logs', [
            'userid' => 'privacy:metadata:recallify_logs:userid',
            'rating' => 'privacy:metadata:recallify_logs:rating',
            'duration' => 'privacy:metadata:recallify_logs:duration',
            'reviewedat' => 'privacy:metadata:recallify_logs:reviewedat',
        ], 'privacy:metadata:recallify_logs');
        return $items;
    }

    /**
     * Find activity contexts containing any of a user's study data.
     *
     * @param int $userid User ID.
     * @return contextlist Context list.
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $sql = 'SELECT c.id FROM {context} c
                  JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel1
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modname1
                  JOIN {recallify_logs} l ON l.recallifyid = cm.instance
                 WHERE l.userid = :loguserid
                 UNION
                SELECT c.id FROM {context} c
                  JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel2
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modname2
                  JOIN {recallify_sessions} s ON s.recallifyid = cm.instance
                 WHERE s.userid = :sessionuserid
                 UNION
                SELECT c.id FROM {context} c
                  JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel3
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modname3
                  JOIN {recallify_cards} card ON card.recallifyid = cm.instance
                  JOIN {recallify_state} st ON st.cardid = card.id
                 WHERE st.userid = :stateuserid';
        $contextlist = new contextlist();
        $contextlist->add_from_sql($sql, [
            'contextlevel1' => CONTEXT_MODULE,
            'contextlevel2' => CONTEXT_MODULE,
            'contextlevel3' => CONTEXT_MODULE,
            'modname1' => 'recallify',
            'modname2' => 'recallify',
            'modname3' => 'recallify',
            'loguserid' => $userid,
            'sessionuserid' => $userid,
            'stateuserid' => $userid,
        ]);
        return $contextlist;
    }

    /**
     * Find users with study data in an activity context.
     *
     * @param userlist $userlist User list to populate.
     */
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();
        if (!$context instanceof context_module) {
            return;
        }
        $sql = 'SELECT l.userid FROM {recallify_logs} l WHERE l.recallifyid = :logdeck
                 UNION
                SELECT s.userid FROM {recallify_sessions} s WHERE s.recallifyid = :sessiondeck
                 UNION
                SELECT st.userid FROM {recallify_state} st
                  JOIN {recallify_cards} card ON card.id = st.cardid
                 WHERE card.recallifyid = :statedeck';
        $params = [
            'logdeck' => $context->instanceid,
            'sessiondeck' => $context->instanceid,
            'statedeck' => $context->instanceid,
        ];
        // The context instance ID is the course-module ID, so resolve the activity.
        $cm = get_coursemodule_from_id('recallify', $context->instanceid);
        if (!$cm) {
            return;
        }
        $params = ['logdeck' => $cm->instance, 'sessiondeck' => $cm->instance, 'statedeck' => $cm->instance];
        $userlist->add_from_sql('userid', $sql, $params);
    }

    /**
     * Export states, sessions and answer history for approved activities.
     *
     * @param approved_contextlist $contextlist Approved contexts.
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;

        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if (!$context instanceof context_module) {
                continue;
            }
            $cm = get_coursemodule_from_id('recallify', $context->instanceid);
            if (!$cm) {
                continue;
            }
            $deckid = $cm->instance;
            $sessions = $DB->get_records(
                'recallify_sessions',
                ['recallifyid' => $deckid, 'userid' => $userid],
                'startedat ASC, id ASC'
            );
            $states = $DB->get_records_sql(
                'SELECT st.*, card.front, card.back, card.frontformat, card.backformat
                   FROM {recallify_state} st
                   JOIN {recallify_cards} card ON card.id = st.cardid
                  WHERE card.recallifyid = :deck AND st.userid = :userid
               ORDER BY card.sortorder ASC, card.id ASC',
                ['deck' => $deckid, 'userid' => $userid]
            );
            $logs = $DB->get_records(
                'recallify_logs',
                ['recallifyid' => $deckid, 'userid' => $userid],
                'reviewedat ASC, id ASC'
            );

            $export = (object)[
                'sessions' => array_map(fn($record) => self::export_session($record), array_values($sessions)),
                'cardstates' => array_map(fn($record) => self::export_state($record), array_values($states)),
                'reviews' => array_map(fn($record) => self::export_log($record), array_values($logs)),
            ];
            $contextdata = helper::get_context_data($context, $contextlist->get_user());
            $writer = writer::with_context($context);
            $writer->export_data([], (object)array_merge((array)$contextdata, (array)$export));
            helper::export_context_files($context, $contextlist->get_user());
        }
    }

    /**
     * Delete all learner data without deleting cards or activity settings.
     *
     * @param context $context Activity context.
     */
    public static function delete_data_for_all_users_in_context(context $context) {
        global $DB;

        if (!$context instanceof context_module) {
            return;
        }
        $cm = get_coursemodule_from_id('recallify', $context->instanceid);
        if (!$cm) {
            return;
        }
        $transaction = $DB->start_delegated_transaction();
        $DB->delete_records('recallify_logs', ['recallifyid' => $cm->instance]);
        $DB->delete_records_select(
            'recallify_state',
            'cardid IN (SELECT id FROM {recallify_cards} WHERE recallifyid = :deck)',
            ['deck' => $cm->instance]
        );
        $DB->delete_records('recallify_sessions', ['recallifyid' => $cm->instance]);
        $transaction->allow_commit();
    }

    /**
     * Delete one learner's data in each approved activity.
     *
     * @param approved_contextlist $contextlist Approved contexts.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if (!$context instanceof context_module) {
                continue;
            }
            $cm = get_coursemodule_from_id('recallify', $context->instanceid);
            if ($cm) {
                self::delete_users_in_activity($cm->instance, [$userid]);
            }
        }
    }

    /**
     * Delete the approved learners' data in one activity.
     *
     * @param approved_userlist $userlist Approved users and context.
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        $context = $userlist->get_context();
        if (!$context instanceof context_module) {
            return;
        }
        $cm = get_coursemodule_from_id('recallify', $context->instanceid);
        $userids = $userlist->get_userids();
        if ($cm && $userids) {
            self::delete_users_in_activity($cm->instance, $userids);
        }
    }

    /**
     * Remove selected users' records in foreign-key-safe order.
     *
     * @param int $deckid Activity ID.
     * @param array $userids Moodle user IDs.
     */
    private static function delete_users_in_activity(int $deckid, array $userids): void {
        global $DB;

        [$usersql, $userparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
        $transaction = $DB->start_delegated_transaction();
        $DB->delete_records_select(
            'recallify_logs',
            "recallifyid = :deck AND userid {$usersql}",
            ['deck' => $deckid] + $userparams
        );
        $DB->delete_records_select(
            'recallify_state',
            "userid {$usersql} AND cardid IN (SELECT id FROM {recallify_cards} WHERE recallifyid = :deck)",
            $userparams + ['deck' => $deckid]
        );
        $DB->delete_records_select(
            'recallify_sessions',
            "recallifyid = :deck AND userid {$usersql}",
            ['deck' => $deckid] + $userparams
        );
        $transaction->allow_commit();
    }

    /**
     * Convert session timestamps for export.
     *
     * @param \stdClass $record Session record.
     * @return array Export values.
     */
    private static function export_session(\stdClass $record): array {
        $record->startedat = transform::datetime($record->startedat);
        $record->finishedat = $record->finishedat ? transform::datetime($record->finishedat) : null;
        return (array)$record;
    }

    /**
     * Convert scheduling-state timestamps for export.
     *
     * @param \stdClass $record State record.
     * @return array Export values.
     */
    private static function export_state(\stdClass $record): array {
        foreach (['due', 'firstseen', 'lastreviewed', 'timecreated', 'timemodified'] as $field) {
            $record->{$field} = $record->{$field} ? transform::datetime($record->{$field}) : null;
        }
        return (array)$record;
    }

    /**
     * Convert a review timestamp for export.
     *
     * @param \stdClass $record Review record.
     * @return array Export values.
     */
    private static function export_log(\stdClass $record): array {
        $record->reviewedat = transform::datetime($record->reviewedat);
        return (array)$record;
    }
}
