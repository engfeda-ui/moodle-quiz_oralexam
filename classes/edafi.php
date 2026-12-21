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
 * Disabled no-op stub retained for safe upgrades from v1.7.x/v1.8.0.
 *
 * Outbound forwarding to external servers was removed in v1.8.1: all pulse,
 * device, and leave records stay strictly on this Moodle server.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace quiz_oralexam;

/**
 * No-op stub; zero outbound requests are ever made.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class edafi {
    /**
     * Always returns false (outbound forwarding removed in v1.8.1).
     *
     * @param int $attemptid Quiz attempt id.
     * @param int $now Current time (unix timestamp).
     * @return bool Always false.
     */
    public static function maybe_send_alert(int $attemptid, int $now): bool {
        return false;
    }
}
