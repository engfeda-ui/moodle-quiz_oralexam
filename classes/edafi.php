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
 * Optional declared forwarding of concurrent-session pulse alerts to Edafi.
 *
 * Disabled by default: nothing is sent unless a site admin sets both the
 * Edafi URL and token in the plugin settings (Site administration > Plugins >
 * Quiz reports > Oral exam). The token lives only in those settings, never
 * in code.
 *
 * When the same quiz attempt is live from two different IP addresses at
 * once, one JSON POST is sent to the configured URL with an
 * "Authorization: Bearer <token>" header and exactly this body:
 *   {student, email, quiz, attemptid, sessions, ips, time,
 *    source: "moodle-oralexam-pulse"}
 * At most one alert per attempt every 5 minutes, however often the
 * heartbeat fires. Alert only: this never blocks, stops, or ejects any
 * student, and a delivery failure never fails the heartbeat.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace quiz_oralexam;

/**
 * Optional Edafi webhook forwarder for concurrent-session alerts.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class edafi {
    /** @var int Minimum seconds between two alerts for the same attempt. */
    const THROTTLE = 300;

    /**
     * Send one alert if this attempt is currently live from 2+ IP addresses.
     *
     * @param int $attemptid Quiz attempt id that just pulsed.
     * @param int $now Current time (unix timestamp).
     * @return bool True only if an alert was sent and accepted (HTTP 2xx).
     */
    public static function maybe_send_alert(int $attemptid, int $now): bool {
        global $CFG, $DB;
        try {
            $url = trim((string)get_config('quiz_oralexam', 'edafiurl'));
            $token = trim((string)get_config('quiz_oralexam', 'edafitoken'));
            if ($url === '' || $token === '') {
                return false; // Forwarding disabled (the default).
            }
            $parts = parse_url($url);
            if (
                !$parts ||
                empty($parts['host']) ||
                !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
            ) {
                return false;
            }
            if (!$DB->get_manager()->table_exists('quiz_oralexam_pulsealert')) {
                return false; // Plugin upgrade not run yet.
            }
            $sessions = $DB->get_records('quiz_oralexam_pulse', ['attemptid' => $attemptid]);
            if (!$sessions) {
                return false;
            }
            $analysis = pulse::analyse(array_map(fn($s) => (array)$s, array_values($sessions)), $now);
            if (empty($analysis['concurrent']) && empty($analysis['multidevice'])) {
                return false;
            }
            // Fast throttle check before doing any extra queries.
            $row = $DB->get_record('quiz_oralexam_pulsealert', ['attemptid' => $attemptid]);
            if ($row && $now - (int)$row->lastsent < self::THROTTLE) {
                return false;
            }
            $attempt = $DB->get_record(
                'quiz_attempts',
                ['id' => $attemptid],
                'id, userid, quiz',
                IGNORE_MISSING
            );
            if (!$attempt) {
                return false;
            }
            $user = $DB->get_record('user', ['id' => $attempt->userid], '*', IGNORE_MISSING);
            $quiz = $DB->get_record('quiz', ['id' => $attempt->quiz], 'id, name, course', IGNORE_MISSING);
            $course = $quiz ? $DB->get_record('course', ['id' => $quiz->course], 'id, fullname, shortname', IGNORE_MISSING) : null;
            $cohort = '';
            if ($course && $user && function_exists('groups_get_user_groups') && function_exists('groups_get_all_groups')) {
                $usergroups = groups_get_user_groups($course->id, $user->id);
                $allgroups = groups_get_all_groups($course->id);
                $gnames = [];
                foreach ($usergroups[0] ?? [] as $gid) {
                    if (isset($allgroups[$gid])) {
                        $gnames[] = $allgroups[$gid]->name;
                    }
                }
                $cohort = implode(', ', $gnames);
            }
            $livewindow = pulse::livewindow();
            $livesessions = 0;
            foreach ($sessions as $s) {
                if ($now - (int)$s->lastseen <= $livewindow) {
                    $livesessions++;
                }
            }
            $ips = array_values($analysis['liveips']);
            sort($ips, SORT_STRING);
            $payload = json_encode([
                'student' => $user ? fullname($user) : '',
                'email' => $user ? (string)$user->email : '',
                'quiz' => $quiz ? (string)$quiz->name : '',
                'cohort' => $cohort,
                'course' => $course ? (string)$course->fullname : '',
                'username' => $user ? (string)$user->username : '',
                'idnumber' => $user ? (string)$user->idnumber : '',
                'attemptid' => $attemptid,
                'sessions' => $livesessions,
                'ips' => $ips,
                'devices' => (int)($analysis['devices'] ?? 0),
                'deviceLabels' => array_values($analysis['devicelabels'] ?? []),
                'leaves' => (int)($analysis['leaves'] ?? 0),
                'time' => $now,
                'source' => 'moodle-oralexam-pulse',
            ]);
            // Claim this alert under a lock so simultaneous heartbeats from
            // the two sessions cannot both send. The claim is recorded
            // before sending, so even a failed delivery is not retried on
            // every heartbeat; the next alert can go out after 5 minutes.
            $factory = \core\lock\lock_config::get_lock_factory('quiz_oralexam_edafi');
            $lock = $factory->get_lock('attempt-' . $attemptid, 0);
            if (!$lock) {
                return false;
            }
            try {
                $row = $DB->get_record('quiz_oralexam_pulsealert', ['attemptid' => $attemptid]);
                if ($row && $now - (int)$row->lastsent < self::THROTTLE) {
                    return false;
                }
                if ($row) {
                    $row->lastsent = $now;
                    $DB->update_record('quiz_oralexam_pulsealert', $row);
                } else {
                    $DB->insert_record('quiz_oralexam_pulsealert', (object)[
                        'attemptid' => $attemptid,
                        'lastsent' => $now,
                    ]);
                }
            } finally {
                $lock->release();
            }
            require_once($CFG->libdir . '/filelib.php');
            $curl = new \curl();
            $curl->setHeader([
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token,
            ]);
            // No redirect following: the bearer token must never be
            // forwarded to a different host.
            $curl->post($url, $payload, [
                'CURLOPT_TIMEOUT' => 3,
                'CURLOPT_CONNECTTIMEOUT' => 2,
                'CURLOPT_FOLLOWLOCATION' => false,
            ]);
            $info = $curl->get_info();
            $code = (int)($info['http_code'] ?? 0);
            if ($curl->get_errno() || $code < 200 || $code >= 300) {
                debugging(
                    'quiz_oralexam: Edafi pulse alert delivery failed (HTTP ' . $code . ')',
                    DEBUG_DEVELOPER
                );
                return false;
            }
            return true;
        } catch (\Throwable $e) {
            // Alert only: a forwarding problem must never break the exam.
            debugging('quiz_oralexam: Edafi pulse alert error: ' . $e->getMessage(), DEBUG_DEVELOPER);
            return false;
        }
    }
}
