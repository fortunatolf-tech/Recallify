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
 * Server-backed study session.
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
require_capability('mod/recallify:review', $context);
$activity->cmid = $cm->id;

$action = optional_param('action', '', PARAM_ALPHAEXT);
$sessionid = optional_param('session', 0, PARAM_INT);
if (in_array($action, ['start', 'finish', 'reveal', 'rate'], true) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    throw new moodle_exception('invalidaccess');
}

if ($action === 'start') {
    require_sesskey();
    $session = \mod_recallify\study_manager::start_session($activity->id, $USER->id);
    redirect(new moodle_url('/mod/recallify/study.php', ['id' => $cm->id, 'session' => $session->id]));
}
if ($action === 'finish') {
    require_sesskey();
    \mod_recallify\study_manager::finish_session($sessionid, $activity->id, $USER->id);
    redirect(
        new moodle_url('/mod/recallify/view.php', ['id' => $cm->id]),
        get_string('sessionfinished', 'mod_recallify'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}
if ($action === 'rate') {
    require_sesskey();
    $cardid = required_param('cardid', PARAM_INT);
    $rating = required_param('rating', PARAM_INT);
    $token = required_param('token', PARAM_ALPHANUMEXT);
    $presented = required_param('presented', PARAM_INT);
    \mod_recallify\study_manager::review(
        $activity,
        $cardid,
        $USER->id,
        $sessionid,
        $rating,
        $token,
        time(),
        max(0, time() - $presented)
    );
    redirect(
        new moodle_url('/mod/recallify/study.php', ['id' => $cm->id, 'session' => $sessionid]),
        get_string('answerrecorded', 'mod_recallify'),
        0,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

if (!$sessionid) {
    $PAGE->set_url('/mod/recallify/study.php', ['id' => $cm->id]);
    $PAGE->set_context($context);
    $PAGE->set_title(get_string('study', 'mod_recallify'));
    $PAGE->set_heading(format_string($course->fullname));
    echo $OUTPUT->header();
    echo $OUTPUT->heading(format_string($activity->name));
    echo $OUTPUT->single_button(new moodle_url('/mod/recallify/study.php', [
        'id' => $cm->id,
        'action' => 'start',
        'sesskey' => sesskey(),
    ]), get_string('startsession', 'mod_recallify'), 'post');
    echo $OUTPUT->footer();
    exit;
}

$session = \mod_recallify\study_manager::get_session($sessionid, $activity->id, $USER->id);
$revealed = false;
$card = null;
$token = '';
if ($action === 'reveal') {
    require_sesskey();
    $cardid = required_param('cardid', PARAM_INT);
    $card = $DB->get_record('recallify_cards', [
        'id' => $cardid,
        'recallifyid' => $activity->id,
        'suspended' => 0,
    ], '*', MUST_EXIST);
    $expected = \mod_recallify\study_manager::next_card($activity, $USER->id, time());
    if (!$expected || (int)$expected->id !== (int)$card->id) {
        throw new moodle_exception('invalidcard', 'mod_recallify');
    }
    $revealed = true;
    $token = \mod_recallify\study_manager::new_token();
} else {
    $card = \mod_recallify\study_manager::next_card($activity, $USER->id, time());
}

$PAGE->set_url('/mod/recallify/study.php', ['id' => $cm->id, 'session' => $sessionid]);
$PAGE->set_context($context);
$PAGE->set_title(get_string('study', 'mod_recallify'));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->requires->css('/mod/recallify/styles.css');

$renderer = $PAGE->get_renderer('mod_recallify');
echo $OUTPUT->header();
echo $OUTPUT->heading(format_string($activity->name));
echo $renderer->study($activity, $cm, $session, $card, $revealed, $token);
echo $OUTPUT->footer();
