<?php
// This file is part of CodeRunner - http://coderunner.org.nz/
//
// CodeRunner is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// CodeRunner is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with CodeRunner.  If not, see <http://www.gnu.org/licenses/>.

/**
 * CodeRunner question feedbacked event.
 *
 * @package    qtype_coderunner
 * @copyright  2026 Bernhard Gailer
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_coderunner\event;

class question_feedbacked extends \core\event\base {
    protected function init() {
        $this->data['edulevel'] = self::LEVEL_PARTICIPATING; //User action
        $this->data['crud'] = 'u'; //Update
        $this->data['objecttable'] = 'question_attempt_steps'; //Must fit to the objectid from event creation
    }

    public static function get_name() {
        return 'CodeRunner question feedbacked';
    }

    public function get_description() {
        return "CodeRunner question feedbacked";
    }

    public function get_outcome() {
        return $this->data['other']['outcome'] ?? null;
    }

    public function get_question_attempt() {
        return $this->data['other']['qa'] ?? null;
    }

    public function get_feedback_holder() {
        return $this->data['other']['feedbackholder'] ?? null;
    }
}
