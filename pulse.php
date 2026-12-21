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
 * Heartbeat endpoint for quiz_oralexam concurrent-session pulse.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../config.php');

require_login();
require_sesskey();

global $DB, $USER;

$attemptid = required_param('attemptid', PARAM_INT);
$attempt = $DB->get_record('quiz_attempts', ['id' => $attemptid], '*', MUST_EXIST);
if ((int)$attempt->userid !== (int)$USER->id) {
    throw new moodle_exception('invalidattempt', 'quiz_oralexam');
}

header('Content-Type: application/json');
if (!\quiz_oralexam\pulse::enabled_for_quiz((int)$attempt->quiz)) {
    echo json_encode(['ok' => true, 'disabled' => true]);
    exit;
}

$now = time();
$ip = getremoteaddr();
$hash = hash('sha256', session_id() . '|' . $attemptid);
$row = $DB->get_record('quiz_oralexam_pulse', ['attemptid' => $attemptid, 'sessionhash' => $hash]);
if ($row) {
    $row->ip = $ip;
    $row->lastseen = $now;
    $row->pulses++;
    $DB->update_record('quiz_oralexam_pulse', $row);
} else {
    $DB->insert_record('quiz_oralexam_pulse', (object)[
        'userid' => $USER->id,
        'quizid' => $attempt->quiz,
        'attemptid' => $attemptid,
        'sessionhash' => $hash,
        'ip' => $ip,
        'firstseen' => $now,
        'lastseen' => $now,
        'pulses' => 1,
    ]);
}

// Optional Edafi forwarding: alert only, never blocks or ejects the student,
// and a delivery failure must never fail the heartbeat itself.
\quiz_oralexam\edafi::maybe_send_alert($attemptid, $now);
echo json_encode(['ok' => true]);
