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
 * Scheduler unit tests.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify;

use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Unit tests for the scheduler.
 */
#[CoversClass(scheduler::class)]
final class scheduler_test extends \advanced_testcase {
    /** Fixed timestamp used for deterministic schedules. */
    private const NOW = 1767225600;
    /** Scheduler settings shared by deterministic tests. */
    private const SETTINGS = ['learningsteps' => '1,10', 'maxinterval' => 3650, 'fuzz' => false];

    /**
     * Good advances an unseen card to the second learning step.
     */
    public function test_new_good_advances_step(): void {
        $state = scheduler::schedule(scheduler::initial_state(), 3, self::NOW, self::SETTINGS);
        $this->assertSame(scheduler::STATE_LEARNING, $state->status);
        $this->assertSame(1, $state->step);
        $this->assertSame(self::NOW + 600, $state->due);
        $this->assertSame(1, $state->reps);
        $this->assertSame(self::NOW, $state->firstseen);
    }

    /**
     * A second Good graduates the card for one day.
     */
    public function test_learning_good_graduates(): void {
        $initial = scheduler::initial_state();
        $initial->status = scheduler::STATE_LEARNING;
        $initial->step = 1;
        $state = scheduler::schedule($initial, 3, self::NOW, self::SETTINGS);
        $this->assertSame(scheduler::STATE_REVIEW, $state->status);
        $this->assertSame(1, $state->intervaldays);
        $this->assertSame(self::NOW + DAYSECS, $state->due);
    }

    /**
     * Easy immediately graduates an unseen card.
     */
    public function test_new_easy_graduates(): void {
        $state = scheduler::schedule(scheduler::initial_state(), 4, self::NOW, self::SETTINGS);
        $this->assertSame(scheduler::STATE_REVIEW, $state->status);
        $this->assertSame(4, $state->intervaldays);
        $this->assertEquals(2.65, $state->ease);
    }

    /**
     * Review ratings produce distinct bounded intervals.
     */
    public function test_review_ratings(): void {
        $initial = scheduler::initial_state();
        $initial->status = scheduler::STATE_REVIEW;
        $initial->intervaldays = 10;
        $initial->lastreviewed = self::NOW - 10 * DAYSECS;

        $again = scheduler::schedule($initial, 1, self::NOW, self::SETTINGS);
        $hard = scheduler::schedule($initial, 2, self::NOW, self::SETTINGS);
        $good = scheduler::schedule($initial, 3, self::NOW, self::SETTINGS);
        $easy = scheduler::schedule($initial, 4, self::NOW, self::SETTINGS);

        $this->assertSame(scheduler::STATE_RELEARNING, $again->status);
        $this->assertSame(1, $again->lapses);
        $this->assertEquals(2.30, $again->ease);
        $this->assertSame(12, $hard->intervaldays);
        $this->assertSame(25, $good->intervaldays);
        $this->assertSame(33, $easy->intervaldays);
        $this->assertGreaterThan($hard->intervaldays, $good->intervaldays);
        $this->assertGreaterThan($good->intervaldays, $easy->intervaldays);
    }

    /**
     * Elapsed days are credited when a review is late.
     */
    public function test_overdue_review_uses_elapsed_time(): void {
        $initial = scheduler::initial_state();
        $initial->status = scheduler::STATE_REVIEW;
        $initial->intervaldays = 2;
        $initial->lastreviewed = self::NOW - 20 * DAYSECS;
        $state = scheduler::schedule($initial, 3, self::NOW, self::SETTINGS);
        $this->assertSame(50, $state->intervaldays);
    }

    /**
     * Ease and interval remain bounded over many failures and successes.
     */
    public function test_long_horizon_bounds(): void {
        $state = scheduler::initial_state();
        $now = self::NOW;
        for ($index = 0; $index < 10000; $index++) {
            $rating = $index % 7 === 0 ? 1 : 4;
            $state = scheduler::schedule($state, $rating, $now, self::SETTINGS);
            $this->assertGreaterThanOrEqual(1.30, $state->ease);
            $this->assertLessThanOrEqual(2.80, $state->ease);
            $this->assertLessThanOrEqual(3650, $state->intervaldays);
            $this->assertGreaterThanOrEqual($now, $state->due);
            $now = $state->due;
        }
    }

    /**
     * Fuzz is deterministic and never changes the state type.
     */
    public function test_deterministic_fuzz(): void {
        $initial = scheduler::initial_state();
        $initial->id = 42;
        $initial->status = scheduler::STATE_REVIEW;
        $initial->intervaldays = 100;
        $settings = self::SETTINGS + ['fuzz' => true];
        $first = scheduler::schedule($initial, 3, self::NOW, $settings);
        $second = scheduler::schedule($initial, 3, self::NOW, $settings);
        $this->assertSame($first->intervaldays, $second->intervaldays);
        $this->assertGreaterThanOrEqual((int)round(100 * 2.50 * 0.95), $first->intervaldays);
        $this->assertLessThanOrEqual((int)round(100 * 2.50 * 1.05), $first->intervaldays);
    }

    /**
     * Invalid ratings are rejected.
     */
    public function test_invalid_rating_rejected(): void {
        $this->expectException(\invalid_parameter_exception::class);
        scheduler::schedule(scheduler::initial_state(), 5, self::NOW, self::SETTINGS);
    }

    /**
     * Input state remains immutable.
     */
    public function test_input_is_not_mutated(): void {
        $initial = scheduler::initial_state();
        $before = clone $initial;
        scheduler::schedule($initial, 3, self::NOW, self::SETTINGS);
        $this->assertEquals($before, $initial);
    }
}
