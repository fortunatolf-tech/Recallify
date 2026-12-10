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
 * List Recallify activities in a course.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

$courseid = required_param('id', PARAM_INT);
$course = get_course($courseid);
require_login($course);
$PAGE->set_url('/mod/recallify/index.php', ['id' => $courseid]);
$PAGE->set_pagelayout('incourse');
$PAGE->set_title(get_string('modulenameplural', 'mod_recallify'));
$PAGE->set_heading(format_string($course->fullname));

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('modulenameplural', 'mod_recallify'));
$activities = get_all_instances_in_course('recallify', $course);
if (!$activities) {
    echo $OUTPUT->notification(get_string('nocards', 'mod_recallify'), 'info');
} else {
    $table = new html_table();
    $table->head = [get_string('name'), get_string('totalcards', 'mod_recallify')];
    foreach ($activities as $activity) {
        $cm = get_coursemodule_from_instance('recallify', $activity->id, $courseid);
        $url = new moodle_url('/mod/recallify/view.php', ['id' => $cm->id]);
        $count = $DB->count_records('recallify_cards', ['recallifyid' => $activity->id]);
        $table->data[] = [html_writer::link($url, format_string($activity->name)), $count];
    }
    echo html_writer::table($table);
}
echo $OUTPUT->footer();
