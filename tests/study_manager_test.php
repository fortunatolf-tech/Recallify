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
 * Study persistence integration tests.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify;

use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Integration tests for study persistence.
 */
#[CoversClass(study_manager::class)]
#[CoversClass(card_manager::class)]
final class study_manager_test extends \advanced_testcase {
    /**
     * Create an activity with one card and two enrolled learners.
     *
     * @return array Fixtures.
     */
    private function fixtures(): array {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('recallify', ['course' => $course->id]);
        $activity->cmid = $DB->get_field(
            'course_modules',
            'id',
            ['module' => $DB->get_field('modules', 'id', ['name' => 'recallify']), 'instance' => $activity->id]
        );
        $card = $this->getDataGenerator()->get_plugin_generator('mod_recallify')->create_card($activity);
        $student1 = $this->getDataGenerator()->create_user();
        $student2 = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($student1->id, $course->id, 'student');
        $this->getDataGenerator()->enrol_user($student2->id, $course->id, 'student');
        return [$course, $activity, $card, $student1, $student2];
    }

    /**
     * Repeated UUIDs do not duplicate reviews or alter counters.
     */
    public function test_review_is_idempotent(): void {
        global $DB;

        [, $activity, $card, $student] = $this->fixtures();
        $session = study_manager::start_session($activity->id, $student->id);
        $token = study_manager::new_token();
        $now = time();
        $first = study_manager::review($activity, $card->id, $student->id, $session->id, 3, $token, $now, 12);
        $second = study_manager::review($activity, $card->id, $student->id, $session->id, 4, $token, $now + 60, 20);

        $this->assertEquals($first, $second);
        $this->assertSame(1, $DB->count_records('recallify_logs', ['userid' => $student->id]));
        $this->assertSame(1, (int)$DB->get_field('recallify_sessions', 'reviews', ['id' => $session->id]));
        $this->assertSame(12, (int)$DB->get_field('recallify_sessions', 'duration', ['id' => $session->id]));
    }

    /**
     * One learner's schedule cannot be read through another learner's queue.
     */
    public function test_progress_is_isolated_by_user(): void {
        global $DB;

        [, $activity, $card, $student1, $student2] = $this->fixtures();
        $session1 = study_manager::start_session($activity->id, $student1->id);
        $session2 = study_manager::start_session($activity->id, $student2->id);
        study_manager::review(
            $activity,
            $card->id,
            $student1->id,
            $session1->id,
            4,
            study_manager::new_token(),
            time()
        );

        $this->assertSame(1, $DB->count_records('recallify_state', ['userid' => $student1->id]));
        $this->assertSame(0, $DB->count_records('recallify_state', ['userid' => $student2->id]));
        $next = study_manager::next_card($activity, $student2->id, time());
        $this->assertSame((int)$card->id, (int)$next->id);
        $this->assertNotSame($session1->id, $session2->id);
    }

    /**
     * A zero new-card limit suppresses unseen cards.
     */
    public function test_daily_new_limit(): void {
        [, $activity, , $student] = $this->fixtures();
        $activity->newperday = 0;
        $this->assertNull(study_manager::next_card($activity, $student->id, time()));
    }

    /**
     * Suspended cards cannot be answered.
     */
    public function test_suspended_card_cannot_be_reviewed(): void {
        global $DB;

        [, $activity, $card, $student] = $this->fixtures();
        $DB->set_field('recallify_cards', 'suspended', 1, ['id' => $card->id]);
        $session = study_manager::start_session($activity->id, $student->id);
        $this->expectException(\moodle_exception::class);
        study_manager::review(
            $activity,
            $card->id,
            $student->id,
            $session->id,
            3,
            study_manager::new_token(),
            time()
        );
    }

    /**
     * A learner cannot finish another learner's session.
     */
    public function test_session_ownership_is_enforced(): void {
        [, $activity, , $student1, $student2] = $this->fixtures();
        $session = study_manager::start_session($activity->id, $student1->id);
        $this->expectException(\moodle_exception::class);
        study_manager::finish_session($session->id, $activity->id, $student2->id);
    }

    /**
     * Server-side review limits cannot be bypassed with crafted requests.
     */
    public function test_daily_review_limit_is_enforced_on_write(): void {
        [, $activity, $card, $student] = $this->fixtures();
        $activity->reviewsperday = 1;
        $session = study_manager::start_session($activity->id, $student->id);
        $now = time();
        study_manager::review(
            $activity,
            $card->id,
            $student->id,
            $session->id,
            3,
            study_manager::new_token(),
            $now
        );
        $other = $this->getDataGenerator()->get_plugin_generator('mod_recallify')->create_card($activity);

        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('reviewlimit', 'mod_recallify'));
        study_manager::review(
            $activity,
            $other->id,
            $student->id,
            $session->id,
            3,
            study_manager::new_token(),
            $now + 5
        );
    }

    /**
     * A known session does not permit answering a card before its due time.
     */
    public function test_future_card_cannot_be_reviewed(): void {
        global $DB;

        [, $activity, $card, $student] = $this->fixtures();
        $session = study_manager::start_session($activity->id, $student->id);
        $now = time();
        study_manager::review(
            $activity,
            $card->id,
            $student->id,
            $session->id,
            3,
            study_manager::new_token(),
            $now
        );

        try {
            study_manager::review(
                $activity,
                $card->id,
                $student->id,
                $session->id,
                3,
                study_manager::new_token(),
                $now + 1
            );
            $this->fail('An early review should have been rejected.');
        } catch (\moodle_exception $exception) {
            $this->assertSame(get_string('invalidcard', 'mod_recallify'), $exception->getMessage());
        }
        $this->assertSame(1, $DB->count_records('recallify_logs', ['userid' => $student->id]));
    }

    /**
     * A zero new-card limit is also checked when persisting an answer.
     */
    public function test_new_card_limit_is_enforced_on_write(): void {
        [, $activity, $card, $student] = $this->fixtures();
        $activity->newperday = 0;
        $session = study_manager::start_session($activity->id, $student->id);

        $this->expectException(\moodle_exception::class);
        study_manager::review(
            $activity,
            $card->id,
            $student->id,
            $session->id,
            3,
            study_manager::new_token(),
            time()
        );
    }

    /**
     * Reading another learner's session returns the public invalid-session error.
     */
    public function test_session_read_ownership_uses_public_error(): void {
        [, $activity, , $student1, $student2] = $this->fixtures();
        $session = study_manager::start_session($activity->id, $student1->id);

        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('invalidsession', 'mod_recallify'));
        study_manager::get_session($session->id, $activity->id, $student2->id);
    }

    /**
     * Activity deletion removes dependent records in key-safe order.
     */
    public function test_delete_instance_cascades(): void {
        global $DB;

        [, $activity, $card, $student] = $this->fixtures();
        $session = study_manager::start_session($activity->id, $student->id);
        study_manager::review(
            $activity,
            $card->id,
            $student->id,
            $session->id,
            3,
            study_manager::new_token(),
            time()
        );

        $this->assertTrue(recallify_delete_instance($activity->id));
        $this->assertSame(0, $DB->count_records('recallify_logs', ['recallifyid' => $activity->id]));
        $this->assertSame(0, $DB->count_records('recallify_sessions', ['recallifyid' => $activity->id]));
        $this->assertSame(0, $DB->count_records('recallify_state', ['cardid' => $card->id]));
        $this->assertSame(0, $DB->count_records('recallify_cards', ['recallifyid' => $activity->id]));
    }
}
