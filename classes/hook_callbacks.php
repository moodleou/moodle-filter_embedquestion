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
 * Hook callbacks for this plugin.
 *
 * @package   filter_embedquestion
 * @copyright 2026 The Open University
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Warn staff on the course question banks page that more than one bank needs bank ID numbers.
     *
     * @param before_http_headers $hook the hook.
     */
    public static function before_http_headers(before_http_headers $hook): void {
        global $PAGE;

        if ($PAGE->pagetype !== 'question-banks' || $PAGE->course->id == SITEID) {
            return;
        }

        $context = \context_course::instance($PAGE->course->id);
        if (!has_capability('moodle/course:manageactivities', $context)) {
            return;
        }
        if (!array_key_exists('embedquestion', filter_get_active_in_context($context))) {
            return;
        }

        \core\notification::add(
            get_string('multiplebankswarning', 'filter_embedquestion'),
            \core\output\notification::NOTIFY_INFO,
        );
    }
}
