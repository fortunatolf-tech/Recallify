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
 * English strings.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Recallify';
$string['modulename'] = 'Recallify spaced practice';
$string['modulenameplural'] = 'Recallify spaced practice';
$string['modulename_help'] = 'Create original flashcards and let each learner practise them with adaptive intervals. Progress is stored per Moodle user and continues across browsers and devices.';
$string['pluginadministration'] = 'Recallify administration';
$string['recallify:addinstance'] = 'Add a Recallify activity';
$string['recallify:view'] = 'View a Recallify activity';
$string['recallify:review'] = 'Review Recallify cards';
$string['recallify:managecards'] = 'Manage Recallify cards';
$string['recallify:viewreports'] = 'View Recallify learner reports';
$string['scheduling'] = 'Spaced practice';
$string['newperday'] = 'New cards per day';
$string['newperday_help'] = 'Maximum number of previously unseen cards introduced to each learner per calendar day. Set to zero to disable new cards.';
$string['reviewsperday'] = 'Reviews per day';
$string['learningsteps'] = 'Learning steps (minutes)';
$string['learningsteps_help'] = 'One to five comma-separated minute values, each from 1 to 1440. Example: 1,10 introduces a card after one minute and again after ten minutes.';
$string['maxinterval'] = 'Maximum interval (days)';
$string['defaultsetting'] = 'Default for newly created activities.';
$string['invalidlimit'] = 'Enter a value within the documented daily limit.';
$string['invalidinterval'] = 'Enter an interval between 1 and 36500 days.';
$string['invalidsteps'] = 'Use one to five comma-separated values from 1 to 1440 minutes.';
$string['managecards'] = 'Manage cards';
$string['addcard'] = 'Add card';
$string['editcard'] = 'Edit card';
$string['deletecard'] = 'Delete card';
$string['confirmdeletecard'] = 'Delete this card and every learner state and review attached to it?';
$string['front'] = 'Prompt';
$string['back'] = 'Answer';
$string['tags'] = 'Tags';
$string['tags_help'] = 'Optional comma-separated labels used to organise the card list.';
$string['suspended'] = 'Suspended';
$string['suspended_help'] = 'Suspended cards remain in the activity but are not introduced or scheduled.';
$string['cardcreated'] = 'Card created.';
$string['cardupdated'] = 'Card updated.';
$string['carddeleted'] = 'Card deleted.';
$string['nocards'] = 'No cards have been created yet.';
$string['searchcards'] = 'Search prompts, answers or tags';
$string['study'] = 'Study now';
$string['continue'] = 'Continue';
$string['startsession'] = 'Start study session';
$string['finishsession'] = 'Finish session';
$string['showanswer'] = 'Show answer';
$string['again'] = 'Again';
$string['hard'] = 'Hard';
$string['good'] = 'Good';
$string['easy'] = 'Easy';
$string['again_help'] = 'I could not recall the answer. Repeat soon.';
$string['hard_help'] = 'I recalled with substantial difficulty.';
$string['good_help'] = 'I recalled correctly with normal effort.';
$string['easy_help'] = 'I recalled immediately and confidently.';
$string['sessioncomplete'] = 'No more cards are available within today’s limits.';
$string['sessionfinished'] = 'Session finished.';
$string['sessionprogress'] = '{$a} answers in this session';
$string['due'] = 'Due';
$string['new'] = 'New';
$string['learning'] = 'Learning';
$string['review'] = 'Review';
$string['relearning'] = 'Relearning';
$string['retention'] = 'Successful recall (30 days)';
$string['retentionall'] = 'Successful recall (all time)';
$string['reviews30'] = 'Reviews (30 days)';
$string['duetoday'] = 'Due now';
$string['newtoday'] = 'New available';
$string['totalcards'] = 'Total cards';
$string['studiedcards'] = 'Cards seen';
$string['forecast'] = 'Seven-day forecast';
$string['today'] = 'Today';
$string['day'] = 'Day';
$string['scheduled'] = 'Scheduled cards';
$string['reports'] = 'Learner reports';
$string['student'] = 'Learner';
$string['reviews'] = 'Reviews';
$string['lapses'] = 'Lapses';
$string['lastreviewed'] = 'Last reviewed';
$string['never'] = 'Never';
$string['noreportdata'] = 'No learner activity has been recorded yet.';
$string['privacy:metadata:recallify_state'] = 'Current scheduling state for each learner and card.';
$string['privacy:metadata:recallify_state:userid'] = 'Moodle user who owns the state.';
$string['privacy:metadata:recallify_state:due'] = 'Next scheduled review timestamp.';
$string['privacy:metadata:recallify_state:status'] = 'Learning state and scheduling values.';
$string['privacy:metadata:recallify_state:firstseen'] = 'Time when the card was first studied.';
$string['privacy:metadata:recallify_state:lastreviewed'] = 'Time of the learner’s most recent answer.';
$string['privacy:metadata:recallify_sessions'] = 'Study sessions owned by a learner.';
$string['privacy:metadata:recallify_sessions:userid'] = 'Moodle user who owns the session.';
$string['privacy:metadata:recallify_sessions:startedat'] = 'Session start time.';
$string['privacy:metadata:recallify_sessions:finishedat'] = 'Session finish time.';
$string['privacy:metadata:recallify_sessions:reviews'] = 'Answer and successful-recall counters.';
$string['privacy:metadata:recallify_sessions:duration'] = 'Total answer time reported for the session.';
$string['privacy:metadata:recallify_logs'] = 'History of answers and scheduling changes.';
$string['privacy:metadata:recallify_logs:userid'] = 'Moodle user who submitted the answer.';
$string['privacy:metadata:recallify_logs:rating'] = 'Self-assessed recall rating.';
$string['privacy:metadata:recallify_logs:duration'] = 'Answer time reported by the learner’s browser.';
$string['privacy:metadata:recallify_logs:reviewedat'] = 'Answer timestamp.';
$string['eventcoursemoduleviewed'] = 'Recallify activity viewed';
$string['eventcardcreated'] = 'Recallify card created';
$string['eventcardupdated'] = 'Recallify card updated';
$string['eventcarddeleted'] = 'Recallify card deleted';
$string['eventcardreviewed'] = 'Recallify card reviewed';
$string['invalidcard'] = 'The requested card does not belong to this activity.';
$string['invalidsession'] = 'The study session is invalid, expired or already finished.';
$string['invalidrating'] = 'Choose a valid recall rating.';
$string['reviewlimit'] = 'Today’s review limit has been reached.';
$string['minutes'] = '{$a} min';
$string['days'] = '{$a} d';
$string['answerrecorded'] = 'Answer recorded.';
