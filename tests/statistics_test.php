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
 * Learner statistics integration tests.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify;

use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Integration tests for learner statistics.
 */
#[CoversClass(statistics::class)]
final class statistics_test extends \advanced_testcase {
    /**
     * The teacher report supplies every name field required by fullname().
     */
    public function test_learner_report_includes_fullname_and_metrics(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('recallify', ['course' => $course->id]);
        $card = $this->getDataGenerator()->get_plugin_generator('mod_recallify')->create_card($activity);
        $student = $this->getDataGenerator()->create_user([
            'firstname' => 'Grace',
            'lastname' => 'Hopper',
            'email' => 'grace@example.invalid',
        ]);
        $this->getDataGenerator()->enrol_user($student->id, $course->id, 'student');
        $session = study_manager::start_session($activity->id, $student->id);
        study_manager::review(
            $activity,
            $card->id,
            $student->id,
            $session->id,
            3,
            study_manager::new_token(),
            time(),
            8
        );

        $report = statistics::learner_report($activity->id);
        $this->assertSame(1, $report['total']);
        $this->assertCount(1, $report['rows']);
        $row = reset($report['rows']);
        $completeuser = $DB->get_record('user', ['id' => $student->id], '*', MUST_EXIST);
        $this->assertSame(fullname($completeuser), $row->fullname);
        $this->assertSame('grace@example.invalid', $row->email);
        $this->assertSame(1, (int)$row->studied);
        $this->assertSame(1, (int)$row->reviews);
        $this->assertSame(100, $row->retention);
    }
}
