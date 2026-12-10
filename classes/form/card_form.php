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
 * Card authoring form.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify\form;

/**
 * Teacher-facing prompt and answer editor.
 */
class card_form extends \moodleform {
    /**
     * Define card fields.
     */
    protected function definition() {
        $mform = $this->_form;
        $context = $this->_customdata['context'];
        $editoroptions = [
            'context' => $context,
            'maxfiles' => 0,
            'maxbytes' => 0,
            'noclean' => false,
            'trusted' => false,
        ];

        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);
        $mform->addElement('hidden', 'cardid');
        $mform->setType('cardid', PARAM_INT);

        $mform->addElement(
            'editor',
            'front_editor',
            get_string('front', 'mod_recallify'),
            ['rows' => 8],
            $editoroptions
        );
        $mform->setType('front_editor', PARAM_RAW);
        $mform->addRule('front_editor', null, 'required', null, 'client');

        $mform->addElement(
            'editor',
            'back_editor',
            get_string('back', 'mod_recallify'),
            ['rows' => 8],
            $editoroptions
        );
        $mform->setType('back_editor', PARAM_RAW);
        $mform->addRule('back_editor', null, 'required', null, 'client');

        $mform->addElement('text', 'tags', get_string('tags', 'mod_recallify'), ['size' => 60]);
        $mform->setType('tags', PARAM_NOTAGS);
        $mform->addHelpButton('tags', 'tags', 'mod_recallify');

        $mform->addElement('advcheckbox', 'suspended', get_string('suspended', 'mod_recallify'));
        $mform->setType('suspended', PARAM_BOOL);
        $mform->addHelpButton('suspended', 'suspended', 'mod_recallify');

        $this->add_action_buttons(true, get_string('savechanges'));
    }

    /**
     * Reject effectively empty HTML editors.
     *
     * @param array $data Submitted values.
     * @param array $files Uploaded files.
     * @return array Errors.
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        foreach (['front_editor', 'back_editor'] as $field) {
            $text = trim(html_to_text($data[$field]['text'] ?? '', 0, false));
            if ($text === '') {
                $errors[$field] = get_string('required');
            }
        }
        return $errors;
    }
}
