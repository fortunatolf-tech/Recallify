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
 * Full activity backup and restore integration test.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify\backup;

use mod_recallify\study_manager;
use PHPUnit\Framework\Attributes\CoversClass;

defined('MOODLE_INTERNAL') || die();
global $CFG;
require_once($CFG->libdir . '/phpunit/classes/restore_date_testcase.php');

/**
 * Full activity backup and restore integration test.
 */
#[CoversClass(\backup_recallify_activity_task::class)]
#[CoversClass(\restore_recallify_activity_task::class)]
final class backup_restore_test extends \restore_date_testcase {
    /**
     * Cards and learner progress survive identifier remapping.
     */
    public function test_backup_and_restore_with_user_data(): void {
        global $DB;

        $this->resetAfterTest();
        [$course, $activity] = $this->create_course_and_module('recallify', ['name' => 'Original Recallify']);
        $card = $this->getDataGenerator()->get_plugin_generator('mod_recallify')->create_card($activity, [
            'front' => '<p>Original prompt</p>',
            'back' => '<p>Original answer</p>',
        ]);
        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $session = study_manager::start_session($activity->id, $user->id);
        study_manager::review(
            $activity,
            $card->id,
            $user->id,
            $session->id,
            3,
            study_manager::new_token(),
            time()
        );

        $newcourseid = $this->backup_and_restore($course);
        $newactivity = $DB->get_record('recallify', ['course' => $newcourseid], '*', MUST_EXIST);
        $newcard = $DB->get_record('recallify_cards', ['recallifyid' => $newactivity->id], '*', MUST_EXIST);
        $newstate = $DB->get_record('recallify_state', ['cardid' => $newcard->id], '*', MUST_EXIST);
        $newsession = $DB->get_record('recallify_sessions', ['recallifyid' => $newactivity->id], '*', MUST_EXIST);
        $newlog = $DB->get_record('recallify_logs', ['recallifyid' => $newactivity->id], '*', MUST_EXIST);

        $this->assertSame('Original Recallify', $newactivity->name);
        $this->assertSame($card->front, $newcard->front);
        $this->assertSame($user->id, $newstate->userid);
        $this->assertSame($newcard->id, $newlog->cardid);
        $this->assertSame($newsession->id, $newlog->sessionid);
        $this->assertNotSame($card->id, $newcard->id);
        $this->assertNotSame($DB->get_field('recallify_logs', 'uuid', ['cardid' => $card->id]), $newlog->uuid);
    }
}
