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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Embedquestion filter language strings.
 *
 * @package   filter_embedquestion
 * @copyright 2018 The Open University
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();


$string['attemptoptions'] = 'Attempt options';
$string['authorizedsecrets'] = 'Authorized secrets';
$string['authorizedsecrets_desc'] = 'Add secrets from other servers here, each one per line, so the imported embed questions can work correctly.<br/><br/>The secret of this server is <code>{$a}</code>.';
$string['chooserandomly'] = 'Choose an embeddable question from this category randomly';
$string['corruptattempt'] = 'Your previous attempt at a question here has stopped working. If you click continue, it will be removed and a new attempt created.';
$string['corruptattemptwithreason'] = 'Your previous attempt at a question here has stopped working. ({$a}) If you click continue, it will be removed and a new attempt created.';
$string['defaultqbank'] = 'Default question bank for each course';
$string['defaultsheading'] = 'Default options for embedding questions';
$string['defaultsheading_desc'] = 'These are the defaults for the options that control how embedded questions display and function. These are the values that will be used if a particular option is not set when the question is embedded.';
$string['defaultx'] = 'Default ({$a})';
$string['displayoptions'] = 'Display options';
$string['embedquestion'] = 'Embed question';
$string['errormaxmarknumber'] = 'The maximum mark must be a number.';
$string['errornopermissions'] = 'You do not have permission to embed this question.';
$string['errorquestionbanknotfound'] = 'The question bank does not exist';
$string['errorunknownquestion'] = 'Unknown, or unsharable question.';
$string['errorvariantformat'] = 'Variant number must be a positive integer.';
$string['errorvariantoutofrange'] = 'Variant number must be a positive integer at most {$a}.';
$string['filtername'] = 'Embed questions';
$string['generalfeedback_desc'] = 'Whether the general feedback should be shown by default in embedded questions.';
$string['goback'] = 'Go back';
$string['howquestionbehaves'] = 'How the question behaves';
$string['howquestionbehaves_desc'] = 'The default behaviour to use for embedded questions.';
$string['iframedescription'] = 'Iframe description';
$string['iframedescription_help'] = 'This description helps screenreader users navigate a page better if you embed several questions on the same page.
 Accessibility will be improved if you briefly describe each embedded question to make them unique. Note that the system will automatically describe this as "Embedded question [[n]]", where its exact number is calculated by the system.
 You can supply further text description, but please use no more than 100 characters.';
$string['iframedescriptionmaxlengthwarning'] = 'Please shorten the description to 100 characters maximum.';
$string['iframedescriptionminlengthwarning'] = 'A description must have at least three characters.';
$string['iframetitle'] = 'Embedded question';
$string['iframetitleauto'] = 'Embedded question {$a}';
$string['invalidcantfindquestionbank'] = 'We have multiple question banks in this context  "{$a->contextname}", but the one you are trying to use does not exist.';
$string['invalidcategory'] = 'The category with idnumber "{$a->catid}" does not exist in "{$a->contextname}".';
$string['invalidemptycategory'] = 'The category "{$a->catname}" in "{$a->contextname}" does not contain any embeddable questions.';
$string['invalidqbankidnumber'] = 'The question bank with idnumber "{$a->qbankidnumber}" does not exist in "{$a->contextname}".';
$string['invalidquestion'] = 'The question with idnumber "{$a->qid}" does not exist in category "{$a->errortext}".';
$string['invalidquestionbank'] = 'The question bank does not exist.';
$string['invalidrandomquestion'] = 'Cannot generate a random question from the question category "{$a}".';
$string['invalidtoken'] = 'This embedded question is incorrectly configured.';
$string['markdp_desc'] = 'The default number of digits that should be shown after the decimal point when displaying grades in embedded questions.';
$string['markedoutof'] = 'Marked out of';
$string['marks_desc'] = 'Whether numerical mark information should be shown by default in embedded questions.';
$string['multiplebankswarning'] = 'If you use embedded Moodle questions and have more than one question bank, each question bank will need an ID in their settings. Ensure that the embedded questions point to the specific question bank, category, and question IDs.';
$string['nameandcount'] = '{$a->name} ({$a->count})';
$string['nameandidnumber'] = '{$a->name} [{$a->idnumber}]';
$string['nameidnumberandcount'] = '{$a->name} [{$a->idnumber}] ({$a->count})';
$string['noguests'] = 'Guest users do not have permission to interact with embedded questions.';
$string['notyourattempt'] = 'This is not your attempt.';
$string['pluginname'] = 'Embed questions';
$string['previousattempts'] = 'Previous attempts';
$string['privacy:preference:defaultqbank'] = 'Stores default qbank mapping from course ID to selected question bank (JSON-encoded).';
$string['questionbank'] = 'Question bank';
$string['questionhaschanged'] = 'This question has been changed since you started working on it.';
$string['questionidnumber'] = 'Question id number';
$string['questionidnumberchanged'] = 'The question being attempted here no longer has idnumber {$a}.';
$string['questionnolongerhasidnumber'] = 'The question being attempted here no longer has an idnumber';
$string['questionnolongerincategory'] = 'The question being attempted here is no longer in the category with idnumber {$a}.';
$string['responsehistory_desc'] = 'Whether the response history table should be shown by default for embedded questions.';
$string['restart'] = 'Start again';
$string['restartwithnewversion'] = 'Restart with the latest version';
$string['rightanswer_desc'] = 'Whether the automatically generated display of the right answer is shown by default for embedded questions. We recommend that you do not used this, but instead encoruage question authors to explain the right answer in the general feedback.';
$string['securityheading'] = 'Security settings';
$string['selectquestionbank'] = 'Select question bank';
$string['specificfeedback_desc'] = 'Whether the feedback specific to the student\'s response should be shown by default in embedded questions.';
$string['taskcleanup'] = 'Clean up old embedded question attempts';
$string['title'] = 'Embedded question';
$string['warningfilteroffglobally'] = 'Warning: the embed question filter is disabled in the site-wide filter settings.';
$string['warningfilteroffhere'] = 'Warning: the the embed question filter is turned off in this course.';
$string['whethercorrect_desc'] = 'Whether students should be given indications of whether their response was correct in embedded questions. This covers both the textual description \'Correct\', \'Partially correct\' or \'Incorrect\', and any coloured highlighting that conveys the same information.';
$string['whichquestion'] = 'Which question';
