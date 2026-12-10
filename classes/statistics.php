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
 * Aggregate learner and teacher statistics.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify;

use stdClass;

/**
 * Read-only reporting queries.
 */
class statistics {
    /**
     * Build a learner dashboard and seven-day forecast.
     *
     * @param stdClass $activity Activity record.
     * @param int $userid Learner ID.
     * @param int $now Current timestamp.
     * @return array Dashboard values and forecast rows.
     */
    public static function student_dashboard(stdClass $activity, int $userid, int $now): array {
        global $DB;

        $params = ['deck' => $activity->id, 'userid' => $userid];
        $total = $DB->count_records('recallify_cards', ['recallifyid' => $activity->id, 'suspended' => 0]);
        $studied = $DB->count_records_sql(
            'SELECT COUNT(s.id) FROM {recallify_state} s ' .
            'JOIN {recallify_cards} c ON c.id = s.cardid ' .
            'WHERE c.recallifyid = :deck AND c.suspended = 0 AND s.userid = :userid',
            $params
        );
        $due = $DB->count_records_sql(
            'SELECT COUNT(s.id) FROM {recallify_state} s ' .
            'JOIN {recallify_cards} c ON c.id = s.cardid ' .
            'WHERE c.recallifyid = :deck AND c.suspended = 0 AND s.userid = :userid AND s.due <= :now',
            $params + ['now' => $now]
        );
        $since = $now - 30 * DAYSECS;
        $logparams = $params + ['since' => $since];
        $reviews = $DB->count_records('recallify_logs', [
            'recallifyid' => $activity->id,
            'userid' => $userid,
        ]);
        $reviews30 = $DB->count_records_select(
            'recallify_logs',
            'recallifyid = :deck AND userid = :userid AND reviewedat >= :since',
            $logparams
        );
        $correct30 = $DB->count_records_select(
            'recallify_logs',
            'recallifyid = :deck AND userid = :userid AND reviewedat >= :since AND rating >= 3',
            $logparams
        );

        $forecast = [];
        $start = usergetmidnight($now);
        for ($offset = 0; $offset < 7; $offset++) {
            $from = $start + $offset * DAYSECS;
            $to = $from + DAYSECS;
            $count = $DB->count_records_sql(
                'SELECT COUNT(s.id) FROM {recallify_state} s ' .
                'JOIN {recallify_cards} c ON c.id = s.cardid ' .
                'WHERE c.recallifyid = :deck AND c.suspended = 0 AND s.userid = :userid ' .
                'AND s.due >= :from AND s.due < :to',
                $params + ['from' => $from, 'to' => $to]
            );
            $forecast[] = [
                'label' => userdate($from, get_string('strftimedateshort', 'langconfig')),
                'count' => $count,
                'today' => $offset === 0,
            ];
        }

        return [
            'totalcards' => $total,
            'studiedcards' => $studied,
            'newavailable' => max(0, $total - $studied),
            'due' => $due,
            'reviews' => $reviews,
            'reviews30' => $reviews30,
            'retention' => $reviews30 ? (int)round($correct30 * 100 / $reviews30) : 0,
            'forecast' => $forecast,
        ];
    }

    /**
     * Return a page of learner report rows.
     *
     * @param int $recallifyid Activity ID.
     * @param int $page Zero-based page.
     * @param int $perpage Rows per page.
     * @return array Rows and total count.
     */
    public static function learner_report(int $recallifyid, int $page = 0, int $perpage = 50): array {
        global $DB;

        $subquery = 'SELECT s.userid, COUNT(*) AS studied, SUM(s.lapses) AS lapses, ' .
            'MAX(s.lastreviewed) AS lastreviewed FROM {recallify_state} s ' .
            'JOIN {recallify_cards} c ON c.id = s.cardid WHERE c.recallifyid = :deck GROUP BY s.userid';
        $total = $DB->count_records_sql("SELECT COUNT(*) FROM ({$subquery}) learnerstats", ['deck' => $recallifyid]);
        $reviewquery = 'SELECT l.userid, COUNT(*) AS reviews, ' .
            'SUM(CASE WHEN l.rating >= 3 THEN 1 ELSE 0 END) AS correct ' .
            'FROM {recallify_logs} l WHERE l.recallifyid = :reviewdeck GROUP BY l.userid';
        $namefields = \core_user\fields::for_name()->get_sql('u', false, '', '', false)->selects;
        $sql = "SELECT u.id, {$namefields}, u.email, stats.studied, stats.lapses,
                       stats.lastreviewed, COALESCE(reviews.reviews, 0) AS reviews,
                       COALESCE(reviews.correct, 0) AS correct
                  FROM ({$subquery}) stats
                  JOIN {user} u ON u.id = stats.userid
             LEFT JOIN ({$reviewquery}) reviews ON reviews.userid = u.id
                 WHERE u.deleted = 0
              ORDER BY stats.lastreviewed DESC, u.id ASC";
        $records = $DB->get_records_sql(
            $sql,
            ['deck' => $recallifyid, 'reviewdeck' => $recallifyid],
            $page * $perpage,
            $perpage
        );
        $rows = [];
        foreach ($records as $record) {
            $record->retention = $record->reviews ? (int)round($record->correct * 100 / $record->reviews) : 0;
            $record->fullname = fullname($record);
            $rows[] = $record;
        }

        return ['rows' => $rows, 'total' => $total];
    }
}
