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
 * Site-level defaults.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings->add(new admin_setting_configtext(
        'mod_recallify/newperday',
        get_string('newperday', 'mod_recallify'),
        get_string('defaultsetting', 'mod_recallify'),
        20,
        PARAM_INT
    ));
    $settings->add(new admin_setting_configtext(
        'mod_recallify/reviewsperday',
        get_string('reviewsperday', 'mod_recallify'),
        get_string('defaultsetting', 'mod_recallify'),
        200,
        PARAM_INT
    ));
    $settings->add(new admin_setting_configtext(
        'mod_recallify/learningsteps',
        get_string('learningsteps', 'mod_recallify'),
        get_string('learningsteps_help', 'mod_recallify'),
        '1,10',
        PARAM_TEXT
    ));
    $settings->add(new admin_setting_configtext(
        'mod_recallify/maxinterval',
        get_string('maxinterval', 'mod_recallify'),
        get_string('defaultsetting', 'mod_recallify'),
        3650,
        PARAM_INT
    ));
}
