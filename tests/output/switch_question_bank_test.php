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

namespace filter_embedquestion\output;

use core_question\local\bank\question_bank_helper;

/**
 * Tests for the switch question bank output class.
 *
 * @package    filter_embedquestion
 * @copyright  2026 The Open University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \filter_embedquestion\output\switch_question_bank
 */
final class switch_question_bank_test extends \advanced_testcase {
    /**
     * Render the widget for the given course and user and return the template context.
     *
     * @param int $courseid the course the widget is displayed in.
     * @param int $userid the user viewing the widget.
     * @return array the exported template context.
     */
    private function export(int $courseid, int $userid): array {
        global $PAGE;
        $widget = new switch_question_bank($courseid, $userid);
        return $widget->export_for_template($PAGE->get_renderer('core'));
    }

    /**
     * The banks in the current course must be exported with the fields the template renders.
     */
    public function test_export_for_template_returns_formatted_course_banks(): void {
        $this->resetAfterTest();
        $generator = self::getDataGenerator();

        $course = $generator->create_course();
        $user = $generator->create_user();
        $generator->enrol_user($user->id, $course->id, 'editingteacher');
        $banka = $generator->create_module('qbank', ['course' => $course->id, 'name' => 'Bank A']);
        $bankb = $generator->create_module('qbank', ['course' => $course->id, 'name' => 'Bank B']);
        self::setUser($user);

        $context = $this->export($course->id, $user->id);

        $this->assertTrue($context['hascoursesharedbanks']);
        // The template reads name and modid, so both must be populated on every entry.
        foreach ($context['coursesharedbanks'] as $bank) {
            $this->assertNotEmpty($bank->name);
            $this->assertNotEmpty($bank->modid);
        }
        $names = array_column($context['coursesharedbanks'], 'name');
        $this->assertContains('Bank A', $names);
        $this->assertContains('Bank B', $names);
        // Note modid is returned as a string, so compare loosely.
        $modids = array_column($context['coursesharedbanks'], 'modid');
        $this->assertContainsEquals($banka->cmid, $modids);
        $this->assertContainsEquals($bankb->cmid, $modids);
    }

    /**
     * Banks viewed in other courses must be exported with the course-qualified name the template renders.
     */
    public function test_export_for_template_returns_formatted_recently_viewed_banks(): void {
        $this->resetAfterTest();
        $generator = self::getDataGenerator();

        $course1 = $generator->create_course();
        $course2 = $generator->create_course(['shortname' => 'C2']);
        $user = $generator->create_user();
        $generator->enrol_user($user->id, $course1->id, 'editingteacher');
        $generator->enrol_user($user->id, $course2->id, 'editingteacher');
        $othercoursebank = $generator->create_module('qbank', ['course' => $course2->id, 'name' => 'Bank in C2']);
        self::setUser($user);
        $category = question_get_default_category(\context_module::instance($othercoursebank->cmid)->id, true);
        question_bank_helper::add_bank_context_to_recently_viewed(\context::instance_by_id($category->contextid));

        $context = $this->export($course1->id, $user->id);

        $this->assertTrue($context['hasrecentlyviewedbanks']);
        // The template reads coursenamebankname for this section.
        $names = array_column($context['recentlyviewedbanks'], 'coursenamebankname');
        $this->assertContains('C2 - Bank in C2', $names);
        $modids = array_column($context['recentlyviewedbanks'], 'modid');
        $this->assertContainsEquals($othercoursebank->cmid, $modids);
    }
}
