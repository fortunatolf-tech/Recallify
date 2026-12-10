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
 * Create or edit a card.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/formslib.php');
require_once(__DIR__ . '/lib.php');

$id = required_param('id', PARAM_INT);
$cardid = optional_param('cardid', 0, PARAM_INT);
$cm = get_coursemodule_from_id('recallify', $id, 0, false, MUST_EXIST);
$course = get_course($cm->course);
$activity = $DB->get_record('recallify', ['id' => $cm->instance], '*', MUST_EXIST);

require_login($course, true, $cm);
$context = context_module::instance($cm->id);
require_capability('mod/recallify:managecards', $context);

$returnurl = new moodle_url('/mod/recallify/manage.php', ['id' => $cm->id]);
$pageurl = new moodle_url('/mod/recallify/card.php', ['id' => $cm->id, 'cardid' => $cardid]);
$form = new \mod_recallify\form\card_form($pageurl, ['context' => $context]);

$card = null;
if ($cardid) {
    $card = $DB->get_record('recallify_cards', ['id' => $cardid], '*', MUST_EXIST);
    if ((int)$card->recallifyid !== (int)$activity->id) {
        throw new moodle_exception('invalidcard', 'mod_recallify');
    }
    $card->front_editor = ['text' => $card->front, 'format' => $card->frontformat];
    $card->back_editor = ['text' => $card->back, 'format' => $card->backformat];
    $card->cardid = $card->id;
    $card->id = $cm->id;
    $form->set_data($card);
} else {
    $form->set_data(['id' => $cm->id, 'cardid' => 0, 'frontformat' => FORMAT_HTML, 'backformat' => FORMAT_HTML]);
}

if ($form->is_cancelled()) {
    redirect($returnurl);
}

if ($data = $form->get_data()) {
    $data->recallifyid = $activity->id;
    $data->front = $data->front_editor['text'];
    $data->frontformat = $data->front_editor['format'];
    $data->back = $data->back_editor['text'];
    $data->backformat = $data->back_editor['format'];
    $data->suspended = !empty($data->suspended) ? 1 : 0;
    $data->tags = clean_text($data->tags, PARAM_NOTAGS);

    if ($data->cardid) {
        $data->id = $data->cardid;
        \mod_recallify\card_manager::update($data, $cm);
        redirect($returnurl, get_string('cardupdated', 'mod_recallify'), null, \core\output\notification::NOTIFY_SUCCESS);
    }
    \mod_recallify\card_manager::create($data, $cm);
    redirect($returnurl, get_string('cardcreated', 'mod_recallify'), null, \core\output\notification::NOTIFY_SUCCESS);
}

$PAGE->set_url($pageurl);
$PAGE->set_context($context);
$PAGE->set_title(get_string($cardid ? 'editcard' : 'addcard', 'mod_recallify'));
$PAGE->set_heading(format_string($course->fullname));

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string($cardid ? 'editcard' : 'addcard', 'mod_recallify'));
$form->display();
echo $OUTPUT->footer();
