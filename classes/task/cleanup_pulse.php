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
 * Scheduled task to purge expired pulse records.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace quiz_oralexam\task;

/**
 * Scheduled task to clean up old concurrent-session pulse records.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cleanup_pulse extends \core\task\scheduled_task {
    /**
     * Get the localized name of the scheduled task.
     *
     * @return string Task display name.
     */
    public function get_name() {
        return get_string('taskcleanup', 'quiz_oralexam');
    }

    /**
     * Delete expired pulse and pulse-alert records.
     *
     * @return void
     */
    public function execute() {
        global $DB;
        if (!$DB->get_manager()->table_exists('quiz_oralexam_pulse')) {
            return;
        }
        $cutoff = time() - \quiz_oralexam\pulse::retentiondays() * DAYSECS;
        $DB->delete_records_select('quiz_oralexam_pulse', 'lastseen < ?', [$cutoff]);
        if ($DB->get_manager()->table_exists('quiz_oralexam_pulsealert')) {
            $DB->delete_records_select('quiz_oralexam_pulsealert', 'lastsent < ?', [$cutoff]);
        }
    }
}
