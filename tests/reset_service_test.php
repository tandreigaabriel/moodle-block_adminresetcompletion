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

namespace block_adminresetcompletion;

use block_adminresetcompletion\local\reset_service;

/**
 * Tests for resetting course completion.
 *
 * @package    block_adminresetcompletion
 * @copyright  2026 TAG Digital Solutions Ltd <https://tandreig.com>
 * @author     Andrei Toma
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_adminresetcompletion\local\reset_service
 */
final class reset_service_test extends \advanced_testcase {
    /**
     * Test all name fields are available to fullname.
     */
    public function test_resettable_users_have_complete_names(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_user(['middlename' => 'Example']);
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        set_debugging(DEBUG_DEVELOPER);
        $users = (new reset_service($course))->get_resettable_users();
        $this->assertDebuggingNotCalled();
        $this->assertSame(fullname($user) . ' (' . $user->email . ')', $users[$user->id]);
    }

    /**
     * Test SCORM attempts, grades and course completion are reset.
     */
    public function test_reset_removes_scorm_attempts_and_grade(): void {
        global $CFG, $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        require_once($CFG->dirroot . '/mod/scorm/locallib.php');
        require_once($CFG->dirroot . '/mod/scorm/lib.php');
        $course = $this->getDataGenerator()->create_course(['enablecompletion' => 1]);
        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $scorm = $this->getDataGenerator()->create_module('scorm', ['course' => $course->id, 'grademethod' => GRADEHIGHEST]);
        $scoes = scorm_get_scoes($scorm->id);
        $sco = reset($scoes);
        scorm_insert_track($user->id, $scorm->id, $sco->id, 1, 'cmi.core.score.raw', '80');
        scorm_update_grades($scorm, $user->id);
        $DB->insert_record('course_completions', (object)[
            'course' => $course->id, 'userid' => $user->id, 'timecompleted' => time(),
        ]);
        $attempt = $DB->get_record('scorm_attempt', ['scormid' => $scorm->id, 'userid' => $user->id], '*', MUST_EXIST);
        $this->assertTrue($DB->record_exists('scorm_scoes_value', ['attemptid' => $attempt->id]));
        $item = \grade_item::fetch(['itemtype' => 'mod', 'itemmodule' => 'scorm', 'iteminstance' => $scorm->id]);
        $grade = \grade_grade::fetch(['itemid' => $item->id, 'userid' => $user->id]);
        $this->assertNotNull($grade->finalgrade);
        (new reset_service($course))->reset($user);
        $this->assertEmpty(scorm_get_all_attempts($scorm->id, $user->id));
        $this->assertFalse($DB->record_exists('scorm_scoes_value', ['attemptid' => $attempt->id]));
        $this->assertFalse($DB->record_exists('course_completions', ['course' => $course->id, 'userid' => $user->id]));
        $grade = \grade_grade::fetch(['itemid' => $item->id, 'userid' => $user->id]);
        $this->assertNull($grade->finalgrade);
    }
}
