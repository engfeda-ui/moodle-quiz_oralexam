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
 * Concurrent-session pulse alerts report page for quiz_oralexam.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../config.php');

$id = required_param('id', PARAM_INT);
$format = optional_param('format', '', PARAM_ALPHA);
$cm = get_coursemodule_from_id('quiz', $id, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);

require_login($course, false, $cm);
$context = context_module::instance($cm->id);
require_capability('quiz/oralexam:view', $context);

$now = time();
$since = $now - 7 * DAYSECS;
$rows = $DB->get_records_sql(
    "SELECT p.*, u.firstname, u.lastname, u.email
       FROM {quiz_oralexam_pulse} p
       JOIN {user} u ON u.id = p.userid
      WHERE p.quizid = ? AND p.lastseen >= ?
   ORDER BY p.attemptid, p.firstseen",
    [$cm->instance, $since]
);

$byattempt = [];
$uniquestudents = [];
$uniquedevices = [];
$totalleaves = 0;
foreach ($rows as $r) {
    $byattempt[$r->attemptid][] = $r;
    $uniquestudents[$r->userid] = true;
    $did = trim((string)($r->deviceid ?? ''));
    $uniquedevices[$did !== '' ? ('d:' . $did) : ('s:' . $r->sessionhash)] = true;
    $totalleaves += (int)($r->leaves ?? 0);
}

$attemptsout = [];
$multideviceattempts = 0;
foreach ($byattempt as $attemptid => $sessions) {
    $a = \quiz_oralexam\pulse::analyse(array_map(fn($s) => (array)$s, $sessions), $now);
    $first = $sessions[0];
    if ($a['multidevice']) {
        $multideviceattempts++;
    }
    $attemptsout[] = [
        'attemptid' => (int)$attemptid,
        'userid' => (int)$first->userid,
        'fullname' => fullname($first),
        'email' => (string)$first->email,
        'sessions' => count($sessions),
        'devices' => (int)$a['devices'],
        'devicelabels' => array_values($a['devicelabels']),
        'multidevice' => (bool)$a['multidevice'],
        'leaves' => (int)$a['leaves'],
        'lastleave' => (int)$a['lastleave'],
        'ips' => array_values(array_unique(array_column($sessions, 'ip'))),
        'concurrent' => (bool)$a['concurrent'],
        'everconcurrent' => (bool)$a['everconcurrent'],
        'lastseen' => (int)max(array_column($sessions, 'lastseen')),
    ];
}

if ($format === 'json') {
    header('Content-Type: application/json');
    echo json_encode([
        'ok' => true,
        'quizid' => (int)$cm->instance,
        'cmid' => (int)$cm->id,
        'summary' => [
            'students' => count($uniquestudents),
            'devices' => count($uniquedevices),
            'multidevice' => $multideviceattempts,
            'leaves' => $totalleaves,
        ],
        'attempts' => $attemptsout,
    ]);
    exit;
}

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/mod/quiz/report/oralexam/pulsealerts.php', ['id' => $id]));
$PAGE->set_title(get_string('pulsealerts', 'quiz_oralexam'));

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('pulsealerts', 'quiz_oralexam'));
echo html_writer::tag('p', get_string('pulsealerts_desc', 'quiz_oralexam'));

$table = new html_table();
$table->head = [
    get_string('student'),
    get_string('attempt', 'quiz'),
    get_string('pulsesessions', 'quiz_oralexam'),
    get_string('pulsedevices', 'quiz_oralexam'),
    get_string('pulseips', 'quiz_oralexam'),
    get_string('pulseleaves', 'quiz_oralexam'),
    get_string('status'),
    get_string('pulselast', 'quiz_oralexam'),
];

foreach ($attemptsout as $item) {
    $flags = [];
    if ($item['concurrent']) {
        $flags[] = get_string('pulseconcurrent', 'quiz_oralexam');
    } else if ($item['everconcurrent']) {
        $flags[] = get_string('pulsewasconcurrent', 'quiz_oralexam');
    }
    if ($item['multidevice']) {
        $flags[] = get_string('pulsemultidevice', 'quiz_oralexam', $item['devices']);
    }
    $status = $flags ? implode(' · ', $flags) : get_string('pulseok', 'quiz_oralexam');

    $devlabels = $item['devicelabels'] ? implode(' | ', $item['devicelabels']) : '—';
    $devcell = $item['devices'] > 0
        ? ($item['devices'] . ' (' . s($devlabels) . ')')
        : s($devlabels);

    $leavescell = $item['leaves'] > 0
        ? ($item['leaves'] . ($item['lastleave'] > 0 ? ' (' . userdate($item['lastleave']) . ')' : ''))
        : '0';

    $table->data[] = [
        $item['fullname'] . ' (' . $item['email'] . ')',
        $item['attemptid'],
        $item['sessions'],
        $devcell,
        implode(', ', $item['ips']),
        $leavescell,
        $status,
        userdate($item['lastseen']),
    ];
}

if ($attemptsout) {
    $scount = count($uniquestudents);
    $dcount = count($uniquedevices);
    $warn = ($dcount > $scount || $multideviceattempts > 0);
    $boxclass = $warn ? 'alert alert-warning' : 'alert alert-info';
    $summary = get_string('pulsesummary', 'quiz_oralexam', (object)[
        'students' => $scount,
        'devices' => $dcount,
        'multidevice' => $multideviceattempts,
        'leaves' => $totalleaves,
    ]);
    echo html_writer::div($summary, $boxclass);
    echo html_writer::table($table);
} else {
    echo html_writer::tag('p', get_string('pulsenoalerts', 'quiz_oralexam'));
}
echo $OUTPUT->footer();
