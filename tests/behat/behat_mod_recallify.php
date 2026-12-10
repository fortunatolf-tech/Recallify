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
 * Behat steps for Recallify fixtures.
 *
 * @package   mod_recallify
 * @category  test
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// NOTE: no MOODLE_INTERNAL test here, Behat may load this file before config.php.
require_once(__DIR__ . '/../../../../lib/behat/behat_base.php');

use Behat\Gherkin\Node\TableNode;

/**
 * Recallify-specific Behat fixture steps.
 */
class behat_mod_recallify extends behat_base {
    /**
     * Create cards through the same database fields used by the activity.
     *
     * @Given the following Recallify cards exist:
     * @param TableNode $data Card fixture rows.
     */
    public function the_following_recallify_cards_exist(TableNode $data): void {
        global $DB;

        foreach ($data->getHash() as $row) {
            $activity = $DB->get_record('recallify', ['name' => $row['activity']], '*', MUST_EXIST);
            $now = time();
            $DB->insert_record('recallify_cards', (object)[
                'recallifyid' => $activity->id,
                'front' => '<p>' . s($row['front']) . '</p>',
                'frontformat' => FORMAT_HTML,
                'back' => '<p>' . s($row['back']) . '</p>',
                'backformat' => FORMAT_HTML,
                'tags' => $row['tags'] ?? '',
                'sortorder' => (int)($row['sortorder'] ?? 0),
                'suspended' => (int)($row['suspended'] ?? 0),
                'timecreated' => $now,
                'timemodified' => $now,
            ]);
        }
    }
}
