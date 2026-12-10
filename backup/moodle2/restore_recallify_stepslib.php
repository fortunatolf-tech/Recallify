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
 * Recallify restore structure and identifier remapping.
 *
 * @package   mod_recallify
 * @category  backup
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Restores activity content and optionally all learner progress.
 *
 * The class name is required by Moodle's restore callback convention.
 */
class restore_recallify_activity_structure_step extends restore_activity_structure_step {
    /**
     * Define restore XML paths.
     *
     * @return array Restore paths.
     */
    protected function define_structure() {
        $paths = [
            new restore_path_element('recallify', '/activity/recallify'),
            new restore_path_element('recallify_card', '/activity/recallify/cards/card'),
        ];
        if ($this->get_setting_value('userinfo')) {
            $paths[] = new restore_path_element('recallify_state', '/activity/recallify/cards/card/states/state');
            $paths[] = new restore_path_element('recallify_session', '/activity/recallify/sessions/session');
            $paths[] = new restore_path_element('recallify_log', '/activity/recallify/logs/log');
        }
        return $this->prepare_activity_structure($paths);
    }

    /**
     * Restore the activity record.
     *
     * @param array $data Activity values.
     */
    protected function process_recallify($data) {
        global $DB;

        $data = (object)$data;
        $data->course = $this->get_courseid();
        $newitemid = $DB->insert_record('recallify', $data);
        $this->apply_activity_instance($newitemid);
    }

    /**
     * Restore a card and map its identifier.
     *
     * @param array $data Card values.
     */
    protected function process_recallify_card($data) {
        global $DB;

        $data = (object)$data;
        $oldid = $data->id;
        $data->recallifyid = $this->get_new_parentid('recallify');
        $newitemid = $DB->insert_record('recallify_cards', $data);
        $this->set_mapping('recallify_card', $oldid, $newitemid);
    }

    /**
     * Restore a learner's scheduling state.
     *
     * @param array $data Scheduling state values.
     */
    protected function process_recallify_state($data) {
        global $DB;

        $data = (object)$data;
        $data->cardid = $this->get_mappingid('recallify_card', $data->cardid);
        $data->userid = $this->get_mappingid('user', $data->userid);
        $DB->insert_record('recallify_state', $data);
    }

    /**
     * Restore a learner's study session.
     *
     * @param array $data Study session values.
     */
    protected function process_recallify_session($data) {
        global $DB;

        $data = (object)$data;
        $oldid = $data->id;
        $data->recallifyid = $this->get_new_parentid('recallify');
        $data->userid = $this->get_mappingid('user', $data->userid);
        $newitemid = $DB->insert_record('recallify_sessions', $data);
        $this->set_mapping('recallify_session', $oldid, $newitemid);
    }

    /**
     * Restore a review and prevent duplicate idempotency keys.
     *
     * @param array $data Review history values.
     */
    protected function process_recallify_log($data) {
        global $DB;

        $data = (object)$data;
        $data->sessionid = $this->get_mappingid('recallify_session', $data->sessionid);
        $data->cardid = $this->get_mappingid('recallify_card', $data->cardid);
        $data->recallifyid = $this->get_new_parentid('recallify');
        $data->userid = $this->get_mappingid('user', $data->userid);
        // A second restore on the same site must not collide with the global idempotency key.
        if ($DB->record_exists('recallify_logs', ['uuid' => $data->uuid])) {
            $data->uuid = \mod_recallify\study_manager::new_token();
        }
        $DB->insert_record('recallify_logs', $data);
    }

    /**
     * Restore activity introduction files.
     */
    protected function after_execute() {
        $this->add_related_files('mod_recallify', 'intro', null);
    }
}
