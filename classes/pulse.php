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
 * Concurrent-session pulse helper for quiz_oralexam.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace quiz_oralexam;

/**
 * Concurrent-session pulse: alert only, never blocks or ejects anyone.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class pulse {
    /**
     * Get the configured heartbeat interval in seconds.
     *
     * @return int Heartbeat interval (minimum 5 seconds).
     */
    public static function interval(): int {
        $v = (int)get_config('quiz_oralexam', 'pulseinterval');
        return $v >= 5 ? $v : 15;
    }

    /**
     * Get the live session window in seconds.
     *
     * @return int Live window duration (minimum 30 seconds).
     */
    public static function livewindow(): int {
        $v = (int)get_config('quiz_oralexam', 'pulselivewindow');
        return $v >= 30 ? $v : 90;
    }

    /**
     * Get the pulse retention period in days.
     *
     * @return int Retention days (minimum 1 day).
     */
    public static function retentiondays(): int {
        $v = (int)get_config('quiz_oralexam', 'pulseretentiondays');
        return $v >= 1 ? $v : 30;
    }

    /**
     * Check whether pulse monitoring is enabled for a quiz (default on).
     *
     * @param int $quizid Quiz instance ID.
     * @return bool True if enabled.
     */
    public static function enabled_for_quiz(int $quizid): bool {
        global $DB;
        if (get_config('quiz_oralexam', 'pulseenabled') === '0') {
            return false;
        }
        if (!$DB->get_manager()->table_exists('quiz_oralexam_pulsequiz')) {
            return true;
        }
        $row = $DB->get_record('quiz_oralexam_pulsequiz', ['quizid' => $quizid]);
        return $row ? !empty($row->enabled) : true;
    }

    /**
     * Save the per-quiz pulse monitoring setting.
     *
     * @param int $quizid Quiz instance ID.
     * @param bool $enabled Whether pulse monitoring is enabled.
     * @return void
     */
    public static function set_enabled_for_quiz(int $quizid, bool $enabled): void {
        global $DB;
        if (!$DB->get_manager()->table_exists('quiz_oralexam_pulsequiz')) {
            return;
        }
        $row = $DB->get_record('quiz_oralexam_pulsequiz', ['quizid' => $quizid]);
        if ($row) {
            $row->enabled = $enabled ? 1 : 0;
            $DB->update_record('quiz_oralexam_pulsequiz', $row);
        } else {
            $DB->insert_record('quiz_oralexam_pulsequiz', (object)[
                'quizid' => $quizid,
                'enabled' => $enabled ? 1 : 0,
            ]);
        }
    }

    /**
     * Analyse pulse sessions for live and historical IP concurrency.
     *
     * @param array $sessions List of session associative arrays.
     * @param int $now Current unix timestamp.
     * @return array Concurrency summary (live, liveips, concurrent, everconcurrent).
     */
    public static function analyse(array $sessions, int $now): array {
        $liveips = [];
        $deviceids = [];
        $devicelabels = [];
        $leaves = 0;
        $lastleave = 0;
        foreach ($sessions as $s) {
            if ($now - (int)$s['lastseen'] <= self::livewindow()) {
                $liveips[$s['ip']] = true;
            }
            $did = trim((string)($s['deviceid'] ?? ''));
            if ($did !== '') {
                $deviceids[$did] = true;
            }
            $dlabel = trim((string)($s['devicelabel'] ?? ''));
            if ($dlabel !== '') {
                $devicelabels[$dlabel] = true;
            }
            $leaves += (int)($s['leaves'] ?? 0);
            $ll = (int)($s['lastleave'] ?? 0);
            if ($ll > $lastleave) {
                $lastleave = $ll;
            }
        }
        $ever = false;
        $n = count($sessions);
        for ($i = 0; $i < $n && !$ever; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $a = $sessions[$i];
                $b = $sessions[$j];
                if ($a['ip'] === $b['ip']) {
                    continue;
                }
                $overlap = min((int)$a['lastseen'], (int)$b['lastseen'])
                    - max((int)$a['firstseen'], (int)$b['firstseen']);
                if ($overlap > self::interval()) {
                    $ever = true;
                    break;
                }
            }
        }
        return [
            'live' => count($liveips),
            'liveips' => array_keys($liveips),
            'concurrent' => count($liveips) >= 2,
            'everconcurrent' => $ever,
            'devices' => count($deviceids),
            'devicelabels' => array_keys($devicelabels),
            'multidevice' => count($deviceids) >= 2,
            'leaves' => $leaves,
            'lastleave' => $lastleave,
        ];
    }

    /**
     * Inject the pulse AMD module on quiz attempt pages when enabled.
     *
     * @param \moodle_page $page Current Moodle page object.
     * @return void
     */
    public static function inject($page): void {
        global $DB;
        if (!isloggedin() || isguestuser()) {
            return;
        }
        if ($page->pagetype !== 'mod-quiz-attempt') {
            return;
        }
        $attemptid = optional_param('attempt', 0, PARAM_INT);
        if (!$attemptid) {
            return;
        }
        $attempt = $DB->get_record('quiz_attempts', ['id' => $attemptid], 'id, quiz', IGNORE_MISSING);
        if (!$attempt || !self::enabled_for_quiz((int)$attempt->quiz)) {
            return;
        }
        $page->requires->js_call_amd('quiz_oralexam/pulse', 'init', [[
            'attemptid' => $attemptid,
            'endpoint' => (new \moodle_url('/mod/quiz/report/oralexam/pulse.php'))->out(false),
            'sesskey' => sesskey(),
            'interval' => self::interval(),
        ]]);
    }
}
