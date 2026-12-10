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
 * Activity dashboard.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

$id = required_param('id', PARAM_INT);
$cm = get_coursemodule_from_id('recallify', $id, 0, false, MUST_EXIST);
$course = get_course($cm->course);
$activity = $DB->get_record('recallify', ['id' => $cm->instance], '*', MUST_EXIST);

require_login($course, true, $cm);
$context = context_module::instance($cm->id);
require_capability('mod/recallify:view', $context);

$activity->cmid = $cm->id;
$completion = new completion_info($course);
$completion->set_module_viewed($cm);
\mod_recallify\event\course_module_viewed::create([
    'objectid' => $activity->id,
    'context' => $context,
])->trigger();

$PAGE->set_url('/mod/recallify/view.php', ['id' => $cm->id]);
$PAGE->set_title(format_string($activity->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($context);
$PAGE->requires->css('/mod/recallify/styles.css');

$canreview = has_capability('mod/recallify:review', $context);
$stats = $canreview ? \mod_recallify\statistics::student_dashboard($activity, $USER->id, time()) : [
    'totalcards' => $DB->count_records('recallify_cards', ['recallifyid' => $activity->id, 'suspended' => 0]),
    'studiedcards' => 0,
    'newavailable' => 0,
    'due' => 0,
    'reviews' => 0,
    'reviews30' => 0,
    'retention' => 0,
    'forecast' => [],
];

$renderer = $PAGE->get_renderer('mod_recallify');
echo $OUTPUT->header();
echo format_module_intro('recallify', $activity, $cm->id);
echo $renderer->dashboard(
    $cm,
    $stats,
    has_capability('mod/recallify:managecards', $context),
    $canreview,
    has_capability('mod/recallify:viewreports', $context)
);
echo $OUTPUT->footer();
