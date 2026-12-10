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
 * Paginated card management.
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
require_capability('mod/recallify:managecards', $context);

$search = trim(optional_param('search', '', PARAM_NOTAGS));
$page = optional_param('page', 0, PARAM_INT);
$perpage = 50;

if (optional_param('action', '', PARAM_ALPHA) === 'delete') {
    require_sesskey();
    $cardid = required_param('cardid', PARAM_INT);
    $returnurl = new moodle_url('/mod/recallify/manage.php', ['id' => $cm->id]);
    $deleteurl = new moodle_url('/mod/recallify/manage.php', [
        'id' => $cm->id,
        'cardid' => $cardid,
        'action' => 'delete',
        'confirm' => 1,
        'sesskey' => sesskey(),
    ]);
    if (optional_param('confirm', 0, PARAM_BOOL)) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new moodle_exception('invalidaccess');
        }
        \mod_recallify\card_manager::delete($cardid, $cm);
        redirect(
            $returnurl,
            get_string('carddeleted', 'mod_recallify'),
            null,
            \core\output\notification::NOTIFY_SUCCESS
        );
    }
    $PAGE->set_url('/mod/recallify/manage.php', ['id' => $cm->id, 'cardid' => $cardid]);
    $PAGE->set_context($context);
    $PAGE->set_title(get_string('delete'));
    $PAGE->set_heading(format_string($course->fullname));
    $continue = new single_button($deleteurl, get_string('delete'), 'post');
    echo $OUTPUT->header();
    echo $OUTPUT->confirm(get_string('confirmdeletecard', 'mod_recallify'), $continue, $returnurl);
    echo $OUTPUT->footer();
    exit;
}

$conditions = ['recallifyid = :deck'];
$params = ['deck' => $activity->id];
if ($search !== '') {
    $conditions[] = '(' . $DB->sql_like('front', ':front', false) . ' OR ' .
        $DB->sql_like('back', ':back', false) . ' OR ' . $DB->sql_like('tags', ':tags', false) . ')';
    $needle = '%' . $DB->sql_like_escape($search) . '%';
    $params += ['front' => $needle, 'back' => $needle, 'tags' => $needle];
}
$where = implode(' AND ', $conditions);
$total = $DB->count_records_select('recallify_cards', $where, $params);
$page = min(max(0, $page), max(0, (int)ceil($total / $perpage) - 1));
$cards = $DB->get_records_select(
    'recallify_cards',
    $where,
    $params,
    'sortorder ASC, id ASC',
    '*',
    $page * $perpage,
    $perpage
);

$PAGE->set_url('/mod/recallify/manage.php', ['id' => $cm->id, 'search' => $search, 'page' => $page]);
$PAGE->set_context($context);
$PAGE->set_title(get_string('managecards', 'mod_recallify'));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->requires->css('/mod/recallify/styles.css');

$renderer = $PAGE->get_renderer('mod_recallify');
echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('managecards', 'mod_recallify'));
echo $renderer->card_list($cm, $cards, $search);
echo $OUTPUT->paging_bar($total, $page, $perpage, $PAGE->url);
echo $OUTPUT->footer();
