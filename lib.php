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
 * Activity module integration callbacks.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Describe features supported by the activity.
 *
 * @param string $feature Feature constant.
 * @return mixed True/false for known features, null otherwise.
 */
function recallify_supports($feature) {
    $features = [
        FEATURE_MOD_INTRO => true,
        FEATURE_COMPLETION_TRACKS_VIEWS => true,
        FEATURE_BACKUP_MOODLE2 => true,
        FEATURE_SHOW_DESCRIPTION => true,
        FEATURE_GROUPS => false,
        FEATURE_GROUPINGS => false,
        FEATURE_GRADE_HAS_GRADE => false,
        FEATURE_GRADE_OUTCOMES => false,
        FEATURE_MOD_PURPOSE => MOD_PURPOSE_CONTENT,
    ];

    return $features[$feature] ?? null;
}

/**
 * Add an activity instance.
 *
 * @param stdClass $data Validated activity form data.
 * @param moodleform_mod $mform Activity form.
 * @return int New instance ID.
 */
function recallify_add_instance($data, $mform = null) {
    global $DB;

    // Moodle includes the form in this callback, but no file processing is required.
    unset($mform);
    $now = time();
    $data->timecreated = $now;
    $data->timemodified = $now;
    $data->introformat = (int)($data->introformat ?? FORMAT_HTML);

    return $DB->insert_record('recallify', $data);
}

/**
 * Update an activity instance.
 *
 * @param stdClass $data Validated activity form data.
 * @param moodleform_mod $mform Activity form.
 * @return bool Always true.
 */
function recallify_update_instance($data, $mform = null) {
    global $DB;

    // Moodle includes the form in this callback, but no file processing is required.
    unset($mform);
    $data->id = $data->instance;
    $data->timemodified = time();
    $data->introformat = (int)($data->introformat ?? FORMAT_HTML);

    return $DB->update_record('recallify', $data);
}

/**
 * Delete an activity and all dependent learner data.
 *
 * @param int $id Activity instance ID.
 * @return bool True on success.
 */
function recallify_delete_instance($id) {
    global $DB;

    if (!$DB->record_exists('recallify', ['id' => $id])) {
        return false;
    }

    $transaction = $DB->start_delegated_transaction();
    $DB->delete_records('recallify_logs', ['recallifyid' => $id]);
    $DB->delete_records('recallify_sessions', ['recallifyid' => $id]);
    $cardids = $DB->get_fieldset_select('recallify_cards', 'id', 'recallifyid = ?', [$id]);
    if ($cardids) {
        [$insql, $params] = $DB->get_in_or_equal($cardids, SQL_PARAMS_NAMED);
        $DB->delete_records_select('recallify_state', "cardid {$insql}", $params);
    }
    $DB->delete_records('recallify_cards', ['recallifyid' => $id]);
    $DB->delete_records('recallify', ['id' => $id]);
    $transaction->allow_commit();

    return true;
}
