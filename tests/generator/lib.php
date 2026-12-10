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
 * PHPUnit data generator.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Creates Recallify activities and cards for tests.
 */
class mod_recallify_generator extends testing_module_generator {
    /**
     * Apply activity defaults.
     *
     * @param array|stdClass|null $record Activity values.
     * @param array|null $options Module options.
     * @return stdClass Created activity.
     */
    public function create_instance($record = null, ?array $options = null) {
        $record = (object)(array)$record;
        foreach (
            [
            'newperday' => 20,
            'reviewsperday' => 200,
            'learningsteps' => '1,10',
            'maxinterval' => 3650,
            ] as $field => $default
        ) {
            if (!isset($record->{$field})) {
                $record->{$field} = $default;
            }
        }
        return parent::create_instance($record, $options);
    }

    /**
     * Create a test card.
     *
     * @param stdClass $activity Parent activity.
     * @param array $values Card overrides.
     * @return stdClass Card record.
     */
    public function create_card($activity, array $values = []) {
        global $DB;

        static $sequence = 0;
        $sequence++;
        $now = time();
        $card = (object)($values + [
            'recallifyid' => $activity->id,
            'front' => '<p>Original test prompt ' . $sequence . '</p>',
            'frontformat' => FORMAT_HTML,
            'back' => '<p>Original test answer ' . $sequence . '</p>',
            'backformat' => FORMAT_HTML,
            'tags' => 'test',
            'sortorder' => $sequence,
            'suspended' => 0,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);
        $card->id = $DB->insert_record('recallify_cards', $card);
        return $card;
    }
}
