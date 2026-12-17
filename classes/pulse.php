<?php
namespace quiz_oralexam;
defined('MOODLE_INTERNAL') || die();
/** Concurrent-session pulse: alert only, never blocks or ejects anyone. */
class pulse {
    public static function interval(): int {
        $v = (int)get_config('quiz_oralexam', 'pulseinterval');
        return $v >= 5 ? $v : 15;
    }
    public static function livewindow(): int {
        $v = (int)get_config('quiz_oralexam', 'pulselivewindow');
        return $v >= 30 ? $v : 90;
    }
    public static function retentiondays(): int {
        $v = (int)get_config('quiz_oralexam', 'pulseretentiondays');
        return $v >= 1 ? $v : 30;
    }
    /** Per-quiz switch; no stored row means enabled (default on). */
    public static function enabled_for_quiz(int $quizid): bool {
        global $DB;
        if (get_config('quiz_oralexam', 'pulseenabled') === '0') { return false; }
        if (!$DB->get_manager()->table_exists('quiz_oralexam_pulsequiz')) { return true; }
        $row = $DB->get_record('quiz_oralexam_pulsequiz', ['quizid' => $quizid]);
        return $row ? !empty($row->enabled) : true;
    }
    public static function set_enabled_for_quiz(int $quizid, bool $enabled): void {
        global $DB;
        if (!$DB->get_manager()->table_exists('quiz_oralexam_pulsequiz')) { return; }
        $row = $DB->get_record('quiz_oralexam_pulsequiz', ['quizid' => $quizid]);
        if ($row) { $row->enabled = $enabled ? 1 : 0; $DB->update_record('quiz_oralexam_pulsequiz', $row); }
        else { $DB->insert_record('quiz_oralexam_pulsequiz', (object)['quizid' => $quizid, 'enabled' => $enabled ? 1 : 0]); }
    }
    public static function analyse(array $sessions, int $now): array {
        $liveips = [];
        foreach ($sessions as $s) {
            if ($now - (int)$s['lastseen'] <= self::livewindow()) { $liveips[$s['ip']] = true; }
        }
        $ever = false; $n = count($sessions);
        for ($i = 0; $i < $n && !$ever; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $a = $sessions[$i]; $b = $sessions[$j];
                if ($a['ip'] === $b['ip']) { continue; }
                $overlap = min((int)$a['lastseen'], (int)$b['lastseen'])
                         - max((int)$a['firstseen'], (int)$b['firstseen']);
                if ($overlap > self::interval()) { $ever = true; break; }
            }
        }
        return ['live' => count($liveips), 'liveips' => array_keys($liveips),
                'concurrent' => count($liveips) >= 2, 'everconcurrent' => $ever];
    }
    public static function inject($page): void {
        global $DB;
        if (!isloggedin() || isguestuser()) { return; }
        if ($page->pagetype !== 'mod-quiz-attempt') { return; }
        $attemptid = optional_param('attempt', 0, PARAM_INT);
        if (!$attemptid) { return; }
        $attempt = $DB->get_record('quiz_attempts', ['id' => $attemptid], 'id, quiz', IGNORE_MISSING);
        if (!$attempt || !self::enabled_for_quiz((int)$attempt->quiz)) { return; }
        $page->requires->js_call_amd('quiz_oralexam/pulse', 'init', [[
            'attemptid' => $attemptid,
            'endpoint' => (new \moodle_url('/mod/quiz/report/oralexam/pulse.php'))->out(false),
            'sesskey' => sesskey(),
            'interval' => self::interval(),
        ]]);
    }
}
