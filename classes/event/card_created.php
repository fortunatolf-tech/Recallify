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
 * Card created event.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify\event;

/**
 * Triggered after a teacher creates a card.
 */
class card_created extends \core\event\base {
    /**
     * Set event metadata.
     */
    protected function init() {
        $this->data['crud'] = 'c';
        $this->data['edulevel'] = self::LEVEL_TEACHING;
        $this->data['objecttable'] = 'recallify_cards';
    }

    /**
     * Get the localised event name.
     *
     * @return string Event name.
     */
    public static function get_name() {
        return get_string('eventcardcreated', 'mod_recallify');
    }

    /**
     * Get a human-readable description.
     *
     * @return string Description.
     */
    public function get_description() {
        return "The user with id '{$this->userid}' created the Recallify card with id '{$this->objectid}'.";
    }

    /**
     * Get the related card URL.
     *
     * @return \moodle_url Card URL.
     */
    public function get_url() {
        return new \moodle_url('/mod/recallify/card.php', ['id' => $this->contextinstanceid, 'cardid' => $this->objectid]);
    }
}
