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
 * Recallify activity backup task.
 *
 * @package   mod_recallify
 * @category  backup
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/recallify/backup/moodle2/backup_recallify_stepslib.php');

/**
 * Defines the single activity backup step and link encoding.
 */
class backup_recallify_activity_task extends backup_activity_task {
    /**
     * No plugin-specific backup settings are required.
     */
    protected function define_my_settings() {
    }

    /**
     * Add the Recallify XML structure step.
     */
    protected function define_my_steps() {
        $this->add_step(new backup_recallify_activity_structure_step('recallify_structure', 'recallify.xml'));
    }

    /**
     * Encode internal activity links stored in HTML fields.
     *
     * @param string $content HTML content.
     * @return string Content with portable backup tokens.
     */
    public static function encode_content_links($content) {
        global $CFG;

        $base = preg_quote($CFG->wwwroot, '/');
        $search = '/(' . $base . '\/mod\/recallify\/index.php\?id=)([0-9]+)/';
        $content = preg_replace($search, '$@RECALLIFYINDEX*$2@$', $content);
        $search = '/(' . $base . '\/mod\/recallify\/view.php\?id=)([0-9]+)/';
        return preg_replace($search, '$@RECALLIFYVIEWBYID*$2@$', $content);
    }
}
