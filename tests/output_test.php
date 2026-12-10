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
 * Output safety integration tests.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify;

use context_module;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Verify that authored HTML is filtered before reaching study pages.
 */
#[CoversClass(\mod_recallify_renderer::class)]
final class output_test extends \advanced_testcase {
    /**
     * Script elements and event attributes never reach rendered study HTML.
     */
    public function test_study_html_is_filtered(): void {
        global $DB, $PAGE;

        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('recallify', ['course' => $course->id]);
        $activity->cmid = $DB->get_field('course_modules', 'id', [
            'module' => $DB->get_field('modules', 'id', ['name' => 'recallify']),
            'instance' => $activity->id,
        ]);
        $card = $this->getDataGenerator()->get_plugin_generator('mod_recallify')->create_card($activity, [
            'front' => '<p>Safe prompt</p><script>alert(1)</script><img src="x" onerror="alert(2)">',
            'back' => '<p>Safe answer</p>',
        ]);
        $session = study_manager::start_session($activity->id, $GLOBALS['USER']->id);
        $context = context_module::instance($activity->cmid);
        $PAGE->set_context($context);
        $renderer = $PAGE->get_renderer('mod_recallify');

        $html = $renderer->study($activity, (object)['id' => $activity->cmid], $session, $card, false, '');

        $this->assertStringContainsString('Safe prompt', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('onerror', $html);
        $this->assertStringNotContainsString('alert(', $html);
    }
}
