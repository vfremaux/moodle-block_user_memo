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
 * Events tests.
 *
 * @package    block_user_memo
 * @copyright  2013 Adrian Greeve <adrian@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_user_memo;

defined('MOODLE_INTERNAL') || die();

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

require_once($CFG->dirroot.'/blocks/moodleblock.class.php');
require_once($CFG->dirroot.'/blocks/user_memo/block_user_memo.php');
require_once($CFG->dirroot.'/lib/blocklib.php');

global $CFG;

/**
 * Events tests class.
 *
 * @package    block_user_memo
 * @copyright  2013 Adrian Greeve <adrian@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_user_memo_controller
 */
final class memo_test extends \advanced_testcase {
    /** @var object Course. */
    protected $course;

    /** @var mixed Blockinstance. */
    protected $blockinstance;

    /**
     * Setup often used objects for the following tests.
     */
    protected function setup() {

        $this->resetAfterTest();

        $this->course = $this->getDataGenerator()->create_course();
        $context = \context_course::instance($this->course->id);
        $record = new \StdClass();
        $record->parentcontext = $context->id;
        $record->blockname = 'user_memo';
        $record->showinsubcontexts = '';
        $record->pagetypepattern = '*';
        $record->subpagepattern = '*';

        $blockrecord = $this->getDataGenerator()->create_block('user_memo', $record);
        $this->blockinstance = block_instance('user_memo', $blockrecord);
        $this->context = \context_block::instance($this->blockinstance->instance->id);
    }

    /**
     * Tests adding and removing memos.
     */
    public function test_memo(): void {
        global $DB, $CFG;

        $beforememos = $DB->count_records('block_user_memo', []);

        require_once($CFG->dirroot.'/blocks/user_memo/block_user_memo.controller.php');
        $controller = new \block_user_memo_controller($this->blockinstance);

        $params['memo'] = "This is a test memo";
        $controller->receive('addmemo', $params);
        $controller->process('addmemo');

        $params['memo'] = "This is a test memo 2";
        $controller->receive('addmemo', $params);
        $controller->process('addmemo');

        $params['memo'] = "This is a test memo 3";
        $controller->receive('addmemo', $params);
        $controller->process('addmemo');

        $this->assertEquals($beforememos + 3, $DB->count_records('block_user_memo', []));
        $this->assertEquals(3, $DB->count_records('block_user_memo', ['blockid' => $this->blockinstance->instance->id]));

        $controller->process('clearmemo');

        $this->assertEquals($beforememos, $DB->count_records('block_user_memo', []));
        $this->assertEquals(0, $DB->count_records('block_user_memo', ['blockid' => $this->blockinstance->instance->id]));
    }
}
