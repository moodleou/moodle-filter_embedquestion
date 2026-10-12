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

namespace filter_embedquestion;

use core\hook\output\before_http_headers;

/**
 * Unit tests for the hook callbacks.
 *
 * @package   filter_embedquestion
 * @copyright 2026 The Open University
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers    \filter_embedquestion\hook_callbacks
 */
final class hook_callbacks_test extends \advanced_testcase {
    /**
     * Data provider for {@see test_before_http_headers()}.
     *
     * @return array[]
     */
    public static function before_http_headers_cases(): array {
        return [
            'Teacher with the filter on' => ['editingteacher', true, true],
            'Teacher with the filter off in the course' => ['editingteacher', false, false],
            'Non-editing teacher with the filter on' => ['teacher', true, false],
        ];
    }

    /**
     * Test the question banks page warning only shows to course editors when the filter is on.
     *
     * @param string $role the role of the user viewing the page.
     * @param bool $filteron whether the filter is on in the course.
     * @param bool $expectwarning whether the warning should be shown.
     * @dataProvider before_http_headers_cases
     */
    public function test_before_http_headers(string $role, bool $filteron, bool $expectwarning): void {
        global $PAGE;
        $this->resetAfterTest();

        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_and_enrol($course, $role);
        filter_set_global_state('embedquestion', TEXTFILTER_ON);
        if (!$filteron) {
            filter_set_local_state('embedquestion', \context_course::instance($course->id)->id, TEXTFILTER_OFF);
        }
        $this->setUser($user);
        $PAGE->set_course($course);
        $PAGE->set_pagetype('question-banks');

        hook_callbacks::before_http_headers(new before_http_headers($PAGE->get_renderer('core')));

        $notifications = \core\notification::fetch();
        if ($expectwarning) {
            $this->assertCount(1, $notifications);
            $this->assertEquals(
                get_string('multiplebankswarning', 'filter_embedquestion'),
                $notifications[0]->get_message(),
            );
        } else {
            $this->assertEmpty($notifications);
        }
    }
}
