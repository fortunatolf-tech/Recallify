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
 * Card persistence service.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify;

use context_module;
use stdClass;

/**
 * Creates, edits and deletes activity-owned cards.
 */
class card_manager {
    /**
     * Create a card.
     *
     * @param stdClass $data Validated card data.
     * @param stdClass $cm Course module record.
     * @return int New card ID.
     */
    public static function create(stdClass $data, stdClass $cm): int {
        global $DB;

        $now = time();
        $data->timecreated = $now;
        $data->timemodified = $now;
        $data->sortorder = ((int)$DB->get_field(
            'recallify_cards',
            'MAX(sortorder)',
            ['recallifyid' => $data->recallifyid]
        )) + 1;
        $data->id = $DB->insert_record('recallify_cards', $data);

        $event = \mod_recallify\event\card_created::create([
            'objectid' => $data->id,
            'context' => context_module::instance($cm->id),
            'other' => ['recallifyid' => $data->recallifyid],
        ]);
        $event->trigger();

        return $data->id;
    }

    /**
     * Update a card after ownership verification.
     *
     * @param stdClass $data Validated card data including ID.
     * @param stdClass $cm Course module record.
     * @return bool Always true.
     */
    public static function update(stdClass $data, stdClass $cm): bool {
        global $DB;

        $card = $DB->get_record('recallify_cards', ['id' => $data->id], '*', MUST_EXIST);
        if ((int)$card->recallifyid !== (int)$cm->instance) {
            throw new \moodle_exception('invalidcard', 'mod_recallify');
        }
        $data->recallifyid = $card->recallifyid;
        $data->sortorder = $card->sortorder;
        $data->timecreated = $card->timecreated;
        $data->timemodified = time();
        $DB->update_record('recallify_cards', $data);

        \mod_recallify\event\card_updated::create([
            'objectid' => $data->id,
            'context' => context_module::instance($cm->id),
            'other' => ['recallifyid' => $card->recallifyid],
        ])->trigger();

        return true;
    }

    /**
     * Delete a card and its dependent learning data.
     *
     * @param int $cardid Card ID.
     * @param stdClass $cm Course module record.
     * @return bool Always true.
     */
    public static function delete(int $cardid, stdClass $cm): bool {
        global $DB;

        $transaction = $DB->start_delegated_transaction();
        $card = db_lock::record('recallify_cards', ['id' => $cardid]);
        if (!$card || (int)$card->recallifyid !== (int)$cm->instance) {
            throw new \moodle_exception('invalidcard', 'mod_recallify');
        }
        $DB->delete_records('recallify_logs', ['cardid' => $cardid]);
        $DB->delete_records('recallify_state', ['cardid' => $cardid]);
        $DB->delete_records('recallify_cards', ['id' => $cardid]);
        $transaction->allow_commit();

        \mod_recallify\event\card_deleted::create([
            'objectid' => $cardid,
            'context' => context_module::instance($cm->id),
            'other' => ['recallifyid' => $card->recallifyid],
        ])->trigger();

        return true;
    }
}
