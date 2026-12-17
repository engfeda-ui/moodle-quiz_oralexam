<?php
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
    echo json_encode(['ok' => true, 'disabled' => true]); exit;
}
$now = time();
$ip = getremoteaddr();
$hash = hash('sha256', session_id() . '|' . $attemptid);
$row = $DB->get_record('quiz_oralexam_pulse', ['attemptid' => $attemptid, 'sessionhash' => $hash]);
if ($row) {
    $row->ip = $ip; $row->lastseen = $now; $row->pulses++;
    $DB->update_record('quiz_oralexam_pulse', $row);
} else {
    $DB->insert_record('quiz_oralexam_pulse', (object)[
        'userid' => $USER->id, 'quizid' => $attempt->quiz, 'attemptid' => $attemptid,
        'sessionhash' => $hash, 'ip' => $ip, 'firstseen' => $now, 'lastseen' => $now, 'pulses' => 1]);
}
// Optional Edafi forwarding: alert only, never blocks or ejects the student,
// and a delivery failure must never fail the heartbeat itself.
\quiz_oralexam\edafi::maybe_send_alert($attemptid, $now);
echo json_encode(['ok' => true]);
