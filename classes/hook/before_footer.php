<?php
namespace quiz_oralexam\hook;
defined('MOODLE_INTERNAL') || die();
class before_footer {
    public static function callback(\core\hook\output\before_footer_html_generation $hook) {
        global $PAGE;
        \quiz_oralexam\pulse::inject($PAGE);
    }
}
