<?php
namespace quiz_oralexam\task;
defined('MOODLE_INTERNAL') || die();
class cleanup_pulse extends \core\task\scheduled_task {
    public function get_name() { return get_string('taskcleanup', 'quiz_oralexam'); }
    public function execute() {
        global $DB;
        if (!$DB->get_manager()->table_exists('quiz_oralexam_pulse')) { return; }
        $cutoff = time() - \quiz_oralexam\pulse::retentiondays() * DAYSECS;
        $DB->delete_records_select('quiz_oralexam_pulse', 'lastseen < ?', [$cutoff]);
        if ($DB->get_manager()->table_exists('quiz_oralexam_pulsealert')) {
            $DB->delete_records_select('quiz_oralexam_pulsealert', 'lastsent < ?', [$cutoff]);
        }
    }
}
