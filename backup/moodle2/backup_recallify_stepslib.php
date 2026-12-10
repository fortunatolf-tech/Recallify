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
 * Recallify backup XML structure.
 *
 * @package   mod_recallify
 * @category  backup
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Describes activity, cards and optional learner data.
 */
class backup_recallify_activity_structure_step extends backup_activity_structure_step {
    /**
     * Define the backup XML tree.
     *
     * @return backup_nested_element Activity structure.
     */
    protected function define_structure() {
        $userinfo = $this->get_setting_value('userinfo');

        $recallify = new backup_nested_element('recallify', ['id'], [
            'name', 'intro', 'introformat', 'newperday', 'reviewsperday', 'learningsteps',
            'maxinterval', 'timecreated', 'timemodified',
        ]);
        $cards = new backup_nested_element('cards');
        $card = new backup_nested_element('card', ['id'], [
            'recallifyid', 'front', 'frontformat', 'back', 'backformat', 'tags', 'sortorder',
            'suspended', 'timecreated', 'timemodified',
        ]);
        $states = new backup_nested_element('states');
        $state = new backup_nested_element('state', ['id'], [
            'cardid', 'userid', 'status', 'step', 'ease', 'intervaldays', 'due', 'reps', 'lapses',
            'firstseen', 'lastreviewed', 'timecreated', 'timemodified',
        ]);
        $sessions = new backup_nested_element('sessions');
        $session = new backup_nested_element('session', ['id'], [
            'recallifyid', 'userid', 'startedat', 'finishedat', 'reviews', 'correct', 'duration',
        ]);
        $logs = new backup_nested_element('logs');
        $log = new backup_nested_element('log', ['id'], [
            'uuid', 'sessionid', 'cardid', 'recallifyid', 'userid', 'rating', 'previousstatus',
            'newstatus', 'previousinterval', 'newinterval', 'previousease', 'newease', 'duration', 'reviewedat',
        ]);

        $recallify->add_child($cards);
        $cards->add_child($card);
        $card->add_child($states);
        $states->add_child($state);
        $recallify->add_child($sessions);
        $sessions->add_child($session);
        $recallify->add_child($logs);
        $logs->add_child($log);

        $recallify->set_source_table('recallify', ['id' => backup::VAR_ACTIVITYID]);
        $card->set_source_table('recallify_cards', ['recallifyid' => backup::VAR_PARENTID], 'id ASC');
        if ($userinfo) {
            $state->set_source_table('recallify_state', ['cardid' => backup::VAR_PARENTID], 'id ASC');
            $session->set_source_table('recallify_sessions', ['recallifyid' => backup::VAR_ACTIVITYID], 'id ASC');
            $log->set_source_table('recallify_logs', ['recallifyid' => backup::VAR_ACTIVITYID], 'id ASC');
        }

        $state->annotate_ids('user', 'userid');
        $session->annotate_ids('user', 'userid');
        $log->annotate_ids('user', 'userid');
        $recallify->annotate_files('mod_recallify', 'intro', null);

        return $this->prepare_activity_structure($recallify);
    }
}
