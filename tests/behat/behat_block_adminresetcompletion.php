<?php
// This file is part of Moodle - http://moodle.org/.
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
 * Behat helpers for reset fixtures.
 *
 * @package    block_adminresetcompletion
 * @copyright  2026 TAG Digital Solutions Ltd <https://tandreig.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use Behat\Mink\Exception\ExpectationException;

/**
 * Helpers for completion fixtures and direct navigation.
 */
class behat_block_adminresetcompletion extends behat_base {
    /**
     * Mark a synthetic student's activity and course complete.
     *
     * @Given /^reset completion fixture exists for "([^"]*)" in "([^"]*)"$/
     * @param string $username Username.
     * @param string $shortname Course short name.
     */
    public function fixture(string $username, string $shortname): void {
        global $DB;
        $course = $DB->get_record('course', ['shortname' => $shortname], '*', MUST_EXIST);
        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $cm = get_fast_modinfo($course)->get_cms();
        $cm = reset($cm);
        $completion = new completion_info($course);
        $completion->update_state($cm, COMPLETION_COMPLETE, $user->id);
        $record = new completion_completion(['course' => $course->id, 'userid' => $user->id]);
        $record->mark_complete();
    }

    /**
     * Visit the reset page for a course.
     *
     * @When /^I visit the reset page for "([^"]*)"$/
     * @param string $shortname Course short name.
     */
    public function visit_reset(string $shortname): void {
        global $DB, $CFG;
        $id = $DB->get_field('course', 'id', ['shortname' => $shortname], MUST_EXIST);
        $this->getSession()->visit($CFG->wwwroot . '/blocks/adminresetcompletion/reset.php?course=' . $id);
    }

    /**
     * Check that the course completion record is absent.
     *
     * @Then /^reset course completion is absent for "([^"]*)" in "([^"]*)"$/
     * @param string $username Username.
     * @param string $shortname Course short name.
     */
    public function completion_absent(string $username, string $shortname): void {
        global $DB;
        $userid = $DB->get_field('user', 'id', ['username' => $username], MUST_EXIST);
        $courseid = $DB->get_field('course', 'id', ['shortname' => $shortname], MUST_EXIST);
        if ($DB->record_exists('course_completions', ['course' => $courseid, 'userid' => $userid])) {
            throw new ExpectationException('Course completion still exists', $this->getSession());
        }
    }
}
