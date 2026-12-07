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

use block_adminresetcompletion\privacy\provider;
use core_privacy\local\metadata\null_provider;

/**
 * Privacy provider tests.
 *
 * @package    block_adminresetcompletion
 * @copyright  2026 TAG Digital Solutions Ltd <https://tandreig.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_adminresetcompletion\privacy\provider
 */
final class privacy_test extends \advanced_testcase {
    /**
     * Test that the null provider returns a valid language string identifier.
     */
    public function test_null_provider_reason(): void {
        $this->assertTrue(is_subclass_of(provider::class, null_provider::class));
        $reason = provider::get_reason();
        $this->assertTrue(get_string_manager()->string_exists($reason, 'block_adminresetcompletion'));
        $this->assertNotEmpty(get_string($reason, 'block_adminresetcompletion'));
    }
}
