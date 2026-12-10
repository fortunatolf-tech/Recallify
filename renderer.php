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
 * HTML renderer.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use mod_recallify\scheduler;

/**
 * Prepares Recallify Mustache contexts.
 */
class mod_recallify_renderer extends plugin_renderer_base {
    /**
     * Render the learner dashboard.
     *
     * @param stdClass $cm Course module.
     * @param array $stats Dashboard values.
     * @param bool $canmanage Can manage cards.
     * @param bool $canreview Can study.
     * @param bool $canreport Can view learner reports.
     * @return string HTML.
     */
    public function dashboard($cm, $stats, $canmanage, $canreview, $canreport): string {
        $context = $stats + [
            'studyurl' => (new moodle_url('/mod/recallify/study.php', ['id' => $cm->id]))->out(false),
            'manageurl' => (new moodle_url('/mod/recallify/manage.php', ['id' => $cm->id]))->out(false),
            'reporturl' => (new moodle_url('/mod/recallify/report.php', ['id' => $cm->id]))->out(false),
            'canmanage' => $canmanage,
            'canreview' => $canreview,
            'canreport' => $canreport,
            'hasforecast' => !empty($stats['forecast']),
        ];
        return $this->render_from_template('mod_recallify/dashboard', $context);
    }

    /**
     * Render the paginated card manager.
     *
     * @param stdClass $cm Course module.
     * @param array $cards Card records.
     * @param string $search Active search.
     * @return string HTML.
     */
    public function card_list($cm, $cards, $search): string {
        $rows = [];
        foreach ($cards as $card) {
            $rows[] = [
                'id' => $card->id,
                'front' => shorten_text(html_to_text($card->front, 0, false), 140),
                'back' => shorten_text(html_to_text($card->back, 0, false), 140),
                'tags' => $card->tags,
                'suspended' => (bool)$card->suspended,
                'editurl' => (new moodle_url(
                    '/mod/recallify/card.php',
                    ['id' => $cm->id, 'cardid' => $card->id]
                ))->out(false),
                'deleteurl' => (new moodle_url('/mod/recallify/manage.php', [
                    'id' => $cm->id,
                    'cardid' => $card->id,
                    'action' => 'delete',
                    'sesskey' => sesskey(),
                ]))->out(false),
            ];
        }
        return $this->render_from_template('mod_recallify/manage', [
            'cmid' => $cm->id,
            'cards' => $rows,
            'hascards' => !empty($rows),
            'actionurl' => (new moodle_url('/mod/recallify/manage.php'))->out(false),
            'addurl' => (new moodle_url('/mod/recallify/card.php', ['id' => $cm->id]))->out(false),
            'backurl' => (new moodle_url('/mod/recallify/view.php', ['id' => $cm->id]))->out(false),
            'search' => $search,
        ]);
    }

    /**
     * Render one study prompt or answer.
     *
     * @param stdClass $activity Activity record.
     * @param stdClass $cm Course module.
     * @param stdClass $session Study session.
     * @param stdClass|null $card Current card.
     * @param bool $revealed Whether the answer is visible.
     * @param string $token One-answer idempotency token.
     * @return string HTML.
     */
    public function study($activity, $cm, $session, $card, $revealed, $token): string {
        $context = [
            'cmid' => $cm->id,
            'sessionid' => $session->id,
            'reviews' => $session->reviews,
            'sesskey' => sesskey(),
            'presented' => time(),
            'actionurl' => (new moodle_url('/mod/recallify/study.php'))->out(false),
            'backurl' => (new moodle_url('/mod/recallify/view.php', ['id' => $cm->id]))->out(false),
            'hascard' => (bool)$card,
            'revealed' => $revealed,
            'token' => $token,
        ];
        if ($card) {
            $context['cardid'] = $card->id;
            $context['front'] = format_text($card->front, $card->frontformat, ['context' => $this->page->context]);
            if ($revealed) {
                $context['back'] = format_text($card->back, $card->backformat, ['context' => $this->page->context]);
                $context['ratings'] = $this->rating_buttons($activity, $card);
            }
        }
        return $this->render_from_template('mod_recallify/study', $context);
    }

    /**
     * Render teacher report rows.
     *
     * @param array $rows Learner rows.
     * @return string HTML.
     */
    public function learner_report($rows): string {
        $data = [];
        foreach ($rows as $row) {
            $data[] = [
                'fullname' => $row->fullname,
                'email' => $row->email,
                'studied' => $row->studied,
                'reviews' => $row->reviews,
                'retention' => $row->retention,
                'lapses' => $row->lapses,
                'lastreviewed' => $row->lastreviewed ? userdate($row->lastreviewed) : get_string('never', 'mod_recallify'),
            ];
        }
        return $this->render_from_template('mod_recallify/report', [
            'rows' => $data,
            'hasrows' => !empty($data),
        ]);
    }

    /**
     * Build rating buttons with schedule previews.
     *
     * @param stdClass $activity Activity record.
     * @param stdClass $card Current card.
     * @return array Rating button contexts.
     */
    private function rating_buttons($activity, $card): array {
        global $DB, $USER;

        $state = $DB->get_record('recallify_state', ['cardid' => $card->id, 'userid' => $USER->id]);
        if (!$state) {
            $state = scheduler::initial_state();
        }
        $buttons = [];
        $names = [1 => 'again', 2 => 'hard', 3 => 'good', 4 => 'easy'];
        $now = time();
        foreach ($names as $rating => $name) {
            $preview = scheduler::schedule($state, $rating, $now, [
                'learningsteps' => $activity->learningsteps,
                'maxinterval' => $activity->maxinterval,
                'fuzz' => false,
            ]);
            $buttons[] = [
                'rating' => $rating,
                'class' => $name,
                'label' => get_string($name, 'mod_recallify'),
                'help' => get_string($name . '_help', 'mod_recallify'),
                'interval' => format_time(max(0, $preview->due - $now)),
            ];
        }
        return $buttons;
    }
}
