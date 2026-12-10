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
 * Pure spaced-practice scheduling service.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify;

use stdClass;

/**
 * Independently implemented ease-and-steps scheduler.
 *
 * This class contains no Anki or FSRS code and makes no compatibility claim.
 */
class scheduler {
    /** Card has never been studied. */
    public const STATE_NEW = 0;
    /** Card is progressing through initial learning steps. */
    public const STATE_LEARNING = 1;
    /** Card has graduated to day-based reviews. */
    public const STATE_REVIEW = 2;
    /** A lapsed card is being learned again. */
    public const STATE_RELEARNING = 3;

    /** Recall failed. */
    public const RATING_AGAIN = 1;
    /** Recall succeeded with substantial difficulty. */
    public const RATING_HARD = 2;
    /** Recall succeeded with normal effort. */
    public const RATING_GOOD = 3;
    /** Recall was immediate and confident. */
    public const RATING_EASY = 4;

    /** Lower bound for the ease multiplier. */
    private const MIN_EASE = 1.30;
    /** Upper bound for the ease multiplier. */
    private const MAX_EASE = 2.80;
    /** Number of seconds in a scheduling day. */
    private const DAY = 86400;

    /**
     * Create a valid unseen state.
     *
     * @param int $now Creation timestamp, or zero when assigned later.
     * @return stdClass Initial state.
     */
    public static function initial_state(int $now = 0): stdClass {
        return (object)[
            'id' => 0,
            'cardid' => 0,
            'userid' => 0,
            'status' => self::STATE_NEW,
            'step' => 0,
            'ease' => 2.50,
            'intervaldays' => 0,
            'due' => $now,
            'reps' => 0,
            'lapses' => 0,
            'firstseen' => 0,
            'lastreviewed' => 0,
            'timecreated' => $now,
            'timemodified' => $now,
        ];
    }

    /**
     * Calculate the state produced by one answer.
     *
     * @param stdClass $state Current state.
     * @param int $rating Rating from 1 (Again) to 4 (Easy).
     * @param int $now Answer timestamp.
     * @param array $settings Learningsteps, maxinterval and optional fuzz flag.
     * @return stdClass New state; the input object is not modified.
     */
    public static function schedule(stdClass $state, int $rating, int $now, array $settings): stdClass {
        self::validate_input($rating, $now);

        $current = self::normalise_state($state);
        $steps = self::learning_steps($settings['learningsteps'] ?? '1,10');
        $maximum = max(1, min(36500, (int)($settings['maxinterval'] ?? 3650)));
        $new = clone $current;
        $elapsed = $current->lastreviewed > 0
            ? max(0, (int)floor(($now - $current->lastreviewed) / self::DAY)) : 0;

        $new->reps++;
        $new->firstseen = $current->firstseen ?: $now;

        switch ($rating) {
            case self::RATING_AGAIN:
                $new = self::schedule_again($current, $new, $steps, $now);
                break;
            case self::RATING_HARD:
                $new = self::schedule_hard($current, $new, $steps, $now, $elapsed);
                break;
            case self::RATING_GOOD:
                $new = self::schedule_good($current, $new, $steps, $now, $elapsed);
                break;
            case self::RATING_EASY:
                $new = self::schedule_easy($current, $new, $elapsed);
                break;
        }

        return self::finalise_schedule($new, $rating, $now, $maximum, $settings);
    }

    /**
     * Reject values outside the public scheduler contract.
     *
     * @param int $rating Answer rating.
     * @param int $now Answer timestamp.
     */
    private static function validate_input(int $rating, int $now): void {
        if ($rating < self::RATING_AGAIN || $rating > self::RATING_EASY) {
            throw new \invalid_parameter_exception('Rating must be between 1 and 4.');
        }
        if ($now < 0) {
            throw new \invalid_parameter_exception('Timestamp cannot be negative.');
        }
    }

    /**
     * Apply common bounds and calculate the next due time.
     *
     * @param stdClass $new Mutable next state.
     * @param int $rating Answer rating.
     * @param int $now Answer timestamp.
     * @param int $maximum Maximum interval in days.
     * @param array $settings Scheduler settings, including optional fuzz.
     * @return stdClass Final state.
     */
    private static function finalise_schedule(
        stdClass $new,
        int $rating,
        int $now,
        int $maximum,
        array $settings
    ): stdClass {
        $new->ease = round(max(self::MIN_EASE, min(self::MAX_EASE, $new->ease)), 2);
        $new->intervaldays = min($maximum, max(0, $new->intervaldays));

        if ($new->status === self::STATE_REVIEW) {
            $new->intervaldays = max(1, $new->intervaldays);
            if (!empty($settings['fuzz']) && $new->intervaldays > 1) {
                $new->intervaldays = self::apply_fuzz($new, $rating, $maximum);
            }
            $new->due = $now + $new->intervaldays * self::DAY;
            $new->step = 0;
        }

        $new->lastreviewed = $now;
        $new->timemodified = $now;
        return $new;
    }

    /**
     * Schedule a failed recall.
     *
     * @param stdClass $current Previous state.
     * @param stdClass $new Mutable next state.
     * @param array $steps Learning steps.
     * @param int $now Answer timestamp.
     * @return stdClass Next state.
     */
    private static function schedule_again(stdClass $current, stdClass $new, array $steps, int $now): stdClass {
        $wasreview = $current->status === self::STATE_REVIEW;
        $new->status = $wasreview ? self::STATE_RELEARNING : self::STATE_LEARNING;
        $new->step = 0;
        $new->intervaldays = 0;
        $new->due = $now + $steps[0] * 60;
        if ($wasreview) {
            $new->ease = $current->ease - 0.20;
            $new->lapses++;
        }
        return $new;
    }

    /**
     * Schedule a difficult recall.
     *
     * @param stdClass $current Previous state.
     * @param stdClass $new Mutable next state.
     * @param array $steps Learning steps.
     * @param int $now Answer timestamp.
     * @param int $elapsed Whole days since the previous review.
     * @return stdClass Next state.
     */
    private static function schedule_hard(
        stdClass $current,
        stdClass $new,
        array $steps,
        int $now,
        int $elapsed
    ): stdClass {
        if ($current->status === self::STATE_REVIEW) {
            $base = max(1, $current->intervaldays, $elapsed);
            $new->status = self::STATE_REVIEW;
            $new->intervaldays = (int)round($base * 1.20);
            $new->ease = $current->ease - 0.15;
            return $new;
        }

        $new->status = self::STATE_LEARNING;
        $index = min($current->step, count($steps) - 1);
        $new->step = $index;
        $new->intervaldays = 0;
        $new->due = $now + max(1, (int)ceil($steps[$index] / 2)) * 60;
        return $new;
    }

    /**
     * Schedule a normal successful recall.
     *
     * @param stdClass $current Previous state.
     * @param stdClass $new Mutable next state.
     * @param array $steps Learning steps.
     * @param int $now Answer timestamp.
     * @param int $elapsed Whole days since the previous review.
     * @return stdClass Next state.
     */
    private static function schedule_good(
        stdClass $current,
        stdClass $new,
        array $steps,
        int $now,
        int $elapsed
    ): stdClass {
        if ($current->status === self::STATE_REVIEW) {
            $base = max(1, $current->intervaldays, $elapsed);
            $new->status = self::STATE_REVIEW;
            $new->intervaldays = (int)round($base * $current->ease);
            return $new;
        }
        if ($current->status === self::STATE_RELEARNING) {
            $new->status = self::STATE_REVIEW;
            $new->intervaldays = 1;
            return $new;
        }

        $nextstep = $current->step + 1;
        if ($nextstep < count($steps)) {
            $new->status = self::STATE_LEARNING;
            $new->step = $nextstep;
            $new->intervaldays = 0;
            $new->due = $now + $steps[$nextstep] * 60;
            return $new;
        }

        $new->status = self::STATE_REVIEW;
        $new->intervaldays = 1;
        return $new;
    }

    /**
     * Schedule an immediate, confident recall.
     *
     * @param stdClass $current Previous state.
     * @param stdClass $new Mutable next state.
     * @param int $elapsed Whole days since the previous review.
     * @return stdClass Next state.
     */
    private static function schedule_easy(stdClass $current, stdClass $new, int $elapsed): stdClass {
        $new->status = self::STATE_REVIEW;
        $new->ease = $current->ease + 0.15;
        if ($current->status === self::STATE_REVIEW) {
            $base = max(1, $current->intervaldays, $elapsed);
            $new->intervaldays = (int)round($base * $current->ease * 1.30);
            return $new;
        }

        $new->intervaldays = 4;
        return $new;
    }

    /**
     * Normalise persisted values and reject corrupt states.
     *
     * @param stdClass $state Input state.
     * @return stdClass Normalised clone.
     */
    private static function normalise_state(stdClass $state): stdClass {
        $current = clone $state;
        $current->id = (int)($current->id ?? 0);
        $current->status = (int)($current->status ?? self::STATE_NEW);
        if (!in_array($current->status, [0, 1, 2, 3], true)) {
            throw new \invalid_parameter_exception('Unknown scheduler state.');
        }
        $current->step = max(0, (int)($current->step ?? 0));
        $current->ease = (float)($current->ease ?? 2.50);
        $current->ease = max(self::MIN_EASE, min(self::MAX_EASE, $current->ease));
        $current->intervaldays = max(0, (int)($current->intervaldays ?? 0));
        $current->reps = max(0, (int)($current->reps ?? 0));
        $current->lapses = max(0, (int)($current->lapses ?? 0));
        $current->firstseen = (int)($current->firstseen ?? 0);
        $current->lastreviewed = (int)($current->lastreviewed ?? 0);
        $current->timecreated = (int)($current->timecreated ?? 0);
        return $current;
    }

    /**
     * Parse bounded learning steps.
     *
     * @param string $configured Comma-separated minute values.
     * @return array Valid minute values.
     */
    private static function learning_steps(string $configured): array {
        $steps = array_map('intval', explode(',', $configured));
        $steps = array_values(array_filter($steps, function ($step) {
            return $step >= 1 && $step <= 1440;
        }));
        if (!$steps) {
            return [1, 10];
        }
        return array_slice($steps, 0, 5);
    }

    /**
     * Apply deterministic plus/minus five percent interval fuzz.
     *
     * @param stdClass $state New state.
     * @param int $rating Answer rating.
     * @param int $maximum Maximum interval.
     * @return int Adjusted interval.
     */
    private static function apply_fuzz(stdClass $state, int $rating, int $maximum): int {
        $hash = crc32($state->id . ':' . $state->reps . ':' . $rating);
        $percent = ($hash % 11) - 5;
        $interval = (int)round($state->intervaldays * (1 + $percent / 100));
        return max(1, min($maximum, $interval));
    }
}
