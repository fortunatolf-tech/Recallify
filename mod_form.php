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
 * Activity settings form.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/course/moodleform_mod.php');

/**
 * Recallify activity settings.
 */
class mod_recallify_mod_form extends moodleform_mod {
    /**
     * Build the form definition.
     */
    protected function definition() {
        $mform = $this->_form;

        $mform->addElement('header', 'general', get_string('general', 'form'));
        $mform->addElement('text', 'name', get_string('name'), ['size' => 64]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');
        $this->standard_intro_elements();

        $mform->addElement('header', 'schedulinghdr', get_string('scheduling', 'mod_recallify'));
        $mform->addElement('text', 'newperday', get_string('newperday', 'mod_recallify'), ['size' => 6]);
        $mform->setType('newperday', PARAM_INT);
        $mform->setDefault('newperday', get_config('mod_recallify', 'newperday') ?: 20);
        $mform->addRule('newperday', null, 'numeric', null, 'client');
        $mform->addHelpButton('newperday', 'newperday', 'mod_recallify');

        $mform->addElement('text', 'reviewsperday', get_string('reviewsperday', 'mod_recallify'), ['size' => 6]);
        $mform->setType('reviewsperday', PARAM_INT);
        $mform->setDefault('reviewsperday', get_config('mod_recallify', 'reviewsperday') ?: 200);
        $mform->addRule('reviewsperday', null, 'numeric', null, 'client');

        $mform->addElement('text', 'learningsteps', get_string('learningsteps', 'mod_recallify'), ['size' => 20]);
        $mform->setType('learningsteps', PARAM_TEXT);
        $mform->setDefault('learningsteps', get_config('mod_recallify', 'learningsteps') ?: '1,10');
        $mform->addHelpButton('learningsteps', 'learningsteps', 'mod_recallify');

        $mform->addElement('text', 'maxinterval', get_string('maxinterval', 'mod_recallify'), ['size' => 8]);
        $mform->setType('maxinterval', PARAM_INT);
        $mform->setDefault('maxinterval', get_config('mod_recallify', 'maxinterval') ?: 3650);
        $mform->addRule('maxinterval', null, 'numeric', null, 'client');

        $this->standard_coursemodule_elements();
        $this->add_action_buttons();
    }

    /**
     * Validate scheduling bounds.
     *
     * @param array $data Submitted values.
     * @param array $files Uploaded files.
     * @return array Validation errors.
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        if ($data['newperday'] < 0 || $data['newperday'] > 10000) {
            $errors['newperday'] = get_string('invalidlimit', 'mod_recallify');
        }
        if ($data['reviewsperday'] < 1 || $data['reviewsperday'] > 100000) {
            $errors['reviewsperday'] = get_string('invalidlimit', 'mod_recallify');
        }
        if ($data['maxinterval'] < 1 || $data['maxinterval'] > 36500) {
            $errors['maxinterval'] = get_string('invalidinterval', 'mod_recallify');
        }

        if (!self::valid_learning_steps((string)$data['learningsteps'])) {
            $errors['learningsteps'] = get_string('invalidsteps', 'mod_recallify');
        }

        return $errors;
    }

    /**
     * Check the number and bounds of learning steps.
     *
     * @param string $configured Comma-separated minute values.
     * @return bool Whether every value is valid.
     */
    private static function valid_learning_steps(string $configured): bool {
        $steps = explode(',', $configured);
        if (count($steps) < 1 || count($steps) > 5) {
            return false;
        }
        foreach ($steps as $step) {
            if (!preg_match('/^\d+$/', trim($step)) || (int)$step < 1 || (int)$step > 1440) {
                return false;
            }
        }
        return true;
    }
}
