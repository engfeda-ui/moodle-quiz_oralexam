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
 * English strings for quiz_oralexam.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['academicid'] = 'Academic ID';
$string['allgroups'] = 'All Groups';
$string['allmodels'] = 'All Models';
$string['allstatuses'] = 'All Students';
$string['attempttab'] = 'Attempt #{$a->num} ({$a->grade} pts)';
$string['averagegrade'] = 'Class Average';
$string['backtolist'] = 'Back to Students List';
$string['cannotattemptoral'] = 'This is an oral / practical examination evaluated directly by the instructor/examiner. Students are not allowed to attempt or submit answers directly.';
$string['clickstudentprompt'] = 'Select a student from the sidebar list to open their oral evaluation sheet and record marks.';
$string['competency'] = 'Competency';
$string['computedtotal'] = 'Live Total:';
$string['confirmfinish'] = 'Are you sure you want to finalize this oral evaluation? The grade will be updated in the official Gradebook immediately.';
$string['currentattempt'] = 'Current Attempt';
$string['custommark'] = 'Mark';
$string['discardaudio'] = 'Delete Audio';
$string['editingattempt'] = 'Editing Attempt #{$a}';
$string['evaluatedby'] = 'Evaluated by {$a->examiner} on {$a->date}';
$string['evaluatedstudents'] = 'Evaluated';
$string['evaluating'] = 'Evaluating';
$string['evaluationfailed'] = 'An error occurred while saving the evaluation. Please try again.';
$string['audiofiletoobig'] = 'The audio recording exceeds the maximum allowed size of {$a}.';
$string['audionotsupported'] = 'The uploaded recording is not a supported audio format.';
$string['evaluationsaved'] = 'Oral evaluation for {$a} was recorded and finalized successfully in the gradebook!';
$string['evaluationsheet'] = 'Oral Assessment Sheet';
$string['examinernotes'] = 'Examiner feedback / notes:';
$string['full'] = '100% (Full)';
$string['generalfeedback'] = 'Overall Oral Exam Remarks';
$string['generalfeedback_placeholder'] = 'Enter any overarching observations, communication skills assessment, or general remarks for this student...';
$string['gotoquizsettings'] = 'Enable Oral Exam in Settings';
$string['half'] = '50% (Half)';
$string['lastattemptgrade'] = 'Current Grade: {$a->grade} / {$a->maxgrade} ({$a->percent}%)';
$string['maxmark'] = 'Max: {$a} pts';
$string['micnotallowed'] = 'Microphone access was denied. Please allow microphone permissions in your browser to record audio.';
$string['missingaccessrule'] = 'The companion Oral Exam Access Rule plugin (quizaccess_oralexam) is recommended to prevent students from attempting this oral exam online.';
$string['model_chosen_note'] = 'Evaluated on Model: {$a}';
$string['modelx'] = 'Model ({$a})';
$string['modela'] = 'Model (A)';
$string['modelb'] = 'Model (B)';
$string['modelc'] = 'Model (C)';
$string['modeld'] = 'Model (D)';
$string['modele'] = 'Model (E)';
$string['newattempt'] = 'Record New Attempt (Retake)';
$string['nocompetency'] = 'No competency linked';
$string['nostudentsfound'] = 'No enrolled students found matching the selected group or filter.';
$string['notanoralexam_desc'] = 'Direct oral grading is disabled because this assessment is not designated as an Oral / Practical Exam in its settings. Students can attempt and submit answers normally. If this assessment is intended to be evaluated in-person by an examiner, please enable "Oral & Practical Exam" in the quiz settings.';
$string['notanoralexam_title'] = 'This Quiz is Not Configured as an Oral Exam';
$string['oralexam'] = 'Oral Evaluation';
$string['oralexam:evaluate'] = 'Conduct and submit oral exam evaluations';
$string['oralexam:view'] = 'View oral exam evaluations';
$string['oralexamnotice'] = 'Oral / Practical Examination';
$string['oralexamnotice_desc'] = 'This assessment is conducted and evaluated directly by the examiner. Student self-attempts are disabled.';
$string['pendingstudents'] = 'Pending';
$string['pluginname'] = 'Oral & Practical Exam Evaluator';
$string['prevattempts'] = 'Previous Attempts:';
$string['privacy:metadata'] = 'The Oral Exam Evaluator stores examiner voice recordings of student answers and records grades in Moodle core quiz tables.';
$string['privacy:metadata:audio_recordings'] = 'Voice recordings captured by the examiner for each evaluated question slot.';
$string['privacy:metadata:core_files'] = 'Audio files are stored using the Moodle file system.';
$string['questionno'] = 'Question #{$a}';
$string['quickscore'] = 'Quick Score:';
$string['recordaudio'] = 'Record Voice Answer';
$string['recording'] = 'Recording...';
$string['recordingattempt'] = 'Recording Attempt #{$a}';
$string['recordnewattempt'] = '➕ Record New Attempt (Retake)';
$string['rerecord'] = 'Re-record';
$string['resumingattempt'] = 'Resuming In-Progress Attempt #{$a}';
$string['saveandfinish'] = 'Save & Finalize Assessment';
$string['savedaudio'] = 'Student Audio Answer';
$string['searchstudent'] = 'Search by name or ID...';
$string['selectmodel'] = 'Exam Model Filter';
$string['selectstudent'] = 'Select a student to evaluate';
$string['status_evaluated'] = 'Evaluated';
$string['status_pending'] = 'Pending Evaluation';
$string['stoprecording'] = 'Stop';
$string['studentnotenrolled'] = 'The selected student is not enrolled in this course.';
$string['submitting'] = 'Saving & Recording Grade...';
$string['totalstudents'] = 'Total Students';
$string['unratedwarning'] = 'Cannot finalize evaluation: There are {$a} questions without marks! You must enter marks for all questions before saving.';
$string['readytofinalize'] = 'Ready to Finalize ✓';
$string['questionsremaining'] = 'Remaining: {$a} question(s)';
$string['draftrestored'] = 'Autosaved evaluation draft restored.';
$string['viewquizresults'] = 'View Official Gradebook & Results Table';
$string['zero'] = '0% (Zero)';

$string['invalidattempt'] = 'Invalid attempt.';
$string['pulseheader'] = 'Concurrent-session alerts';
$string['pulsequizenabled'] = 'Concurrent-session alert (exam pulse)';
$string['pulsequizenabled_help'] = 'When enabled (the default), the attempt page sends a small heartbeat every 15 seconds. If the same attempt is alive from two different IP addresses at the same time, an alert is shown to trainers in the concurrent-session alerts page. This never blocks, stops, or ejects any student. Recorded data: user, quiz, attempt, IP address, session fingerprint, and first/last pulse times, kept on this server and deleted after the retention period (30 days by default). If a site admin also configures the optional Edafi alert forwarding in the plugin settings, a concurrent-session alert (student name, email, quiz name, attempt id, live session count, IP addresses, and time) is sent to that configured Edafi endpoint; it is disabled by default.';
$string['pulseenabled'] = 'Enable concurrent-session pulse site-wide';
$string['pulseenabled_desc'] = 'Master switch. Per-quiz switches in quiz settings apply on top of this; quizzes default to enabled.';
$string['pulseinterval'] = 'Pulse interval (seconds)';
$string['pulseinterval_desc'] = 'How often the attempt page sends a heartbeat. Default 15.';
$string['pulselivewindow'] = 'Live window (seconds)';
$string['pulselivewindow_desc'] = 'A session counts as live if its last pulse is within this window. Default 90.';
$string['pulseretentiondays'] = 'Pulse data retention (days)';
$string['pulseretentiondays_desc'] = 'Pulse records older than this are deleted by the scheduled cleanup task. Default 30.';
$string['pulsealerts'] = 'Concurrent-session alerts';
$string['pulsealerts_desc'] = 'Alert only: no student is blocked or ejected. Two live sessions of the same attempt from different IP addresses are flagged for trainer review.';
$string['pulsesessions'] = 'Sessions';
$string['pulseips'] = 'IP addresses';
$string['pulselast'] = 'Last pulse';
$string['pulseconcurrent'] = '⚠ CONCURRENT SESSIONS';
$string['pulsewasconcurrent'] = '⚠ Was concurrent';
$string['pulseok'] = 'OK';
$string['pulsenoalerts'] = 'No pulse data for this quiz in the last 7 days.';
$string['taskcleanup'] = 'Delete old concurrent-session pulse records';
$string['privacy:metadata:pulse'] = 'Concurrent-session pulse records: user, quiz, attempt, IP address, session fingerprint, and first/last pulse times.';
$string['edafiurl'] = 'Edafi pulse-alert URL (optional)';
$string['edafiurl_desc'] = 'Optional declared forwarding of concurrent-session alerts to Edafi, e.g. https://edafi.date/api/pulse-alerts. Leave empty (the default) to disable forwarding completely; alerts then stay on this Moodle server only. When set together with the token below, one JSON POST is sent when the same attempt is live from two different IP addresses at once, at most once per attempt every 5 minutes. The payload contains only: student name, email, quiz name, attempt id, live session count, live IP addresses, and time. Alert only: it never blocks, stops, or ejects any student.';
$string['edafitoken'] = 'Edafi pulse-alert token (optional)';
$string['edafitoken_desc'] = 'Bearer token sent in the Authorization header with the Edafi pulse alert. Stored only in the plugin settings, never in code. Leave empty (the default) to disable forwarding.';
$string['privacy:metadata:pulsealert'] = 'Time of the last Edafi concurrent-session alert sent for an attempt, used to avoid sending more than one alert per attempt every 5 minutes.';
$string['privacy:metadata:edafi'] = 'If a site admin configures the optional Edafi alert forwarding (disabled by default), a concurrent-session or multi-device alert containing student name, email, quiz name, attempt id, live session count, live IP addresses, device count/labels, leave count, and time is sent to the configured Edafi endpoint.';
$string['pulsedevices'] = 'Devices';
$string['pulseleaves'] = 'Leaves / Exits';
$string['pulsemultidevice'] = '⚠ MULTI-DEVICE ({$a})';
$string['pulsesummary'] = 'Students: {$a->students} | Unique devices: {$a->devices} | Multi-device attempts: {$a->multidevice} | Total leaves/exits: {$a->leaves}';
$string['pulsestudents'] = 'Students';
$string['pulseuniquedevices'] = 'Unique devices';
