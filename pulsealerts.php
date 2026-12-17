<?php
require_once(__DIR__ . '/../../../../config.php');
$id = required_param('id', PARAM_INT);
$cm = get_coursemodule_from_id('quiz', $id, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
require_login($course, false, $cm);
$context = context_module::instance($cm->id);
require_capability('quiz/oralexam:view', $context);
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/mod/quiz/report/oralexam/pulsealerts.php', ['id' => $id]));
$PAGE->set_title(get_string('pulsealerts', 'quiz_oralexam'));
echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('pulsealerts', 'quiz_oralexam'));
echo html_writer::tag('p', get_string('pulsealerts_desc', 'quiz_oralexam'));
$now = time(); $since = $now - 7 * DAYSECS;
$rows = $DB->get_records_sql(
  "SELECT p.*, u.firstname, u.lastname, u.email
     FROM {quiz_oralexam_pulse} p JOIN {user} u ON u.id = p.userid
    WHERE p.quizid = ? AND p.lastseen >= ? ORDER BY p.attemptid, p.firstseen",
    [$cm->instance, $since]);
$byattempt = [];
foreach ($rows as $r) { $byattempt[$r->attemptid][] = $r; }
$table = new html_table();
$table->head = [get_string('student'), get_string('attempt', 'quiz'), get_string('pulsesessions', 'quiz_oralexam'),
    get_string('pulseips', 'quiz_oralexam'), get_string('status'), get_string('pulselast', 'quiz_oralexam')];
foreach ($byattempt as $attemptid => $sessions) {
    $a = \quiz_oralexam\pulse::analyse(array_map(fn($s) => (array)$s, $sessions), $now);
    $first = $sessions[0];
    $status = $a['concurrent'] ? get_string('pulseconcurrent', 'quiz_oralexam')
        : ($a['everconcurrent'] ? get_string('pulsewasconcurrent', 'quiz_oralexam') : get_string('pulseok', 'quiz_oralexam'));
    $table->data[] = [fullname($first) . ' (' . $first->email . ')', $attemptid, count($sessions),
        implode(', ', array_unique(array_column($sessions, 'ip'))), $status,
        userdate(max(array_column($sessions, 'lastseen')))];
}
echo $byattempt ? html_writer::table($table) : html_writer::tag('p', get_string('pulsenoalerts', 'quiz_oralexam'));
echo $OUTPUT->footer();
