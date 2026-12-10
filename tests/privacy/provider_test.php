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
 * Privacy provider integration tests.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify\privacy;

use context_module;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use mod_recallify\study_manager;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Privacy provider integration tests.
 */
#[CoversClass(provider::class)]
final class provider_test extends \core_privacy\tests\provider_testcase {
    /**
     * Create two learners with independent progress on one card.
     *
     * @return array Activity, context and users.
     */
    private function fixtures(): array {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $activity = $generator->create_module('recallify', ['course' => $course->id]);
        $card = $generator->get_plugin_generator('mod_recallify')->create_card($activity);
        $user1 = $generator->create_user();
        $user2 = $generator->create_user();
        $generator->enrol_user($user1->id, $course->id, 'student');
        $generator->enrol_user($user2->id, $course->id, 'student');
        foreach ([$user1, $user2] as $user) {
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
        }
        return [$activity, context_module::instance($activity->cmid), $card, $user1, $user2];
    }

    /**
     * Context discovery and user-list discovery return only learners with data.
     */
    public function test_context_and_user_discovery(): void {
        [, $context, , $user1, $user2] = $this->fixtures();
        $other = $this->getDataGenerator()->create_user();

        $this->assertEqualsCanonicalizing(
            [$context->id],
            provider::get_contexts_for_userid($user1->id)->get_contextids()
        );
        $this->assertCount(0, provider::get_contexts_for_userid($other->id)->get_contextids());

        $users = new userlist($context, 'mod_recallify');
        provider::get_users_in_context($users);
        $this->assertEqualsCanonicalizing([$user1->id, $user2->id], $users->get_userids());
    }

    /**
     * Export includes all three categories of personal study data.
     */
    public function test_export_user_data(): void {
        [, $context, $card, $user1] = $this->fixtures();
        writer::reset();
        provider::export_user_data(new approved_contextlist($user1, 'mod_recallify', [$context->id]));
        $data = writer::with_context($context)->get_data([]);

        $this->assertNotEmpty($data);
        $this->assertCount(1, $data->sessions);
        $this->assertCount(1, $data->cardstates);
        $this->assertCount(1, $data->reviews);
        $this->assertSame($user1->id, $data->reviews[0]['userid']);
        $this->assertSame($card->front, $data->cardstates[0]['front']);
    }

    /**
     * Single-user and user-list deletion preserve other learners and cards.
     */
    public function test_delete_selected_user_data(): void {
        global $DB;

        [$activity, $context, $card, $user1, $user2] = $this->fixtures();
        provider::delete_data_for_user(new approved_contextlist($user1, 'mod_recallify', [$context->id]));
        $this->assertSame(0, $DB->count_records('recallify_logs', ['userid' => $user1->id]));
        $this->assertSame(0, $DB->count_records('recallify_state', ['userid' => $user1->id]));
        $this->assertSame(0, $DB->count_records('recallify_sessions', ['userid' => $user1->id]));
        $this->assertSame(1, $DB->count_records('recallify_logs', ['userid' => $user2->id]));
        $this->assertTrue($DB->record_exists('recallify_cards', ['id' => $card->id]));

        $session = study_manager::start_session($activity->id, $user1->id);
        study_manager::review(
            $activity,
            $card->id,
            $user1->id,
            $session->id,
            3,
            study_manager::new_token(),
            time()
        );
        provider::delete_data_for_users(new approved_userlist($context, 'mod_recallify', [$user1->id]));
        $this->assertSame(0, $DB->count_records('recallify_logs', ['userid' => $user1->id]));
        $this->assertSame(1, $DB->count_records('recallify_logs', ['userid' => $user2->id]));
    }

    /**
     * Context deletion removes learner data but retains the authored activity.
     */
    public function test_delete_all_users_in_context(): void {
        global $DB;

        [$activity, $context, $card] = $this->fixtures();
        provider::delete_data_for_all_users_in_context($context);
        $this->assertSame(0, $DB->count_records('recallify_logs', ['recallifyid' => $activity->id]));
        $this->assertSame(0, $DB->count_records('recallify_sessions', ['recallifyid' => $activity->id]));
        $this->assertSame(0, $DB->count_records('recallify_state', ['cardid' => $card->id]));
        $this->assertTrue($DB->record_exists('recallify', ['id' => $activity->id]));
        $this->assertTrue($DB->record_exists('recallify_cards', ['id' => $card->id]));
    }
}
