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
 * Recallify activity restore task.
 *
 * @package   mod_recallify
 * @category  backup
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/recallify/backup/moodle2/restore_recallify_stepslib.php');

/**
 * Restores one Recallify activity and its optional learner data.
 */
class restore_recallify_activity_task extends restore_activity_task {
    /**
     * No plugin-specific restore settings are required.
     */
    protected function define_my_settings() {
    }

    /**
     * Add the Recallify XML restore step.
     */
    protected function define_my_steps() {
        $this->add_step(new restore_recallify_activity_structure_step('recallify_structure', 'recallify.xml'));
    }

    /**
     * Declare HTML fields requiring link decoding.
     *
     * @return array HTML fields requiring link decoding.
     */
    public static function define_decode_contents() {
        return [
            new restore_decode_content('recallify', ['intro'], 'recallify'),
            new restore_decode_content('recallify_cards', ['front', 'back'], 'recallify_card'),
        ];
    }

    /**
     * Declare portable activity links.
     *
     * @return array Portable activity-link decoding rules.
     */
    public static function define_decode_rules() {
        return [
            new restore_decode_rule('RECALLIFYVIEWBYID', '/mod/recallify/view.php?id=$1', 'course_module'),
            new restore_decode_rule('RECALLIFYINDEX', '/mod/recallify/index.php?id=$1', 'course'),
        ];
    }

    /**
     * Declare legacy activity log rules.
     *
     * @return array Legacy activity log restoration rules.
     */
    public static function define_restore_log_rules() {
        return [
            new restore_log_rule('recallify', 'add', 'view.php?id={course_module}', '{recallify}'),
            new restore_log_rule('recallify', 'update', 'view.php?id={course_module}', '{recallify}'),
            new restore_log_rule('recallify', 'view', 'view.php?id={course_module}', '{recallify}'),
        ];
    }

    /**
     * Declare legacy course-level log rules.
     *
     * @return array Legacy course-level log restoration rules.
     */
    public static function define_restore_log_rules_for_course() {
        return [new restore_log_rule('recallify', 'view all', 'index.php?id={course}', null)];
    }
}
