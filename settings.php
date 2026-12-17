<?php
defined('MOODLE_INTERNAL') || die();
if ($hassiteconfig) {
    $settings = new admin_settingpage('quiz_oralexam', get_string('pluginname', 'quiz_oralexam'));
    $settings->add(new admin_setting_configcheckbox('quiz_oralexam/pulseenabled',
        get_string('pulseenabled', 'quiz_oralexam'), get_string('pulseenabled_desc', 'quiz_oralexam'), 1));
    $settings->add(new admin_setting_configtext('quiz_oralexam/pulseinterval',
        get_string('pulseinterval', 'quiz_oralexam'), get_string('pulseinterval_desc', 'quiz_oralexam'), 15, PARAM_INT));
    $settings->add(new admin_setting_configtext('quiz_oralexam/pulselivewindow',
        get_string('pulselivewindow', 'quiz_oralexam'), get_string('pulselivewindow_desc', 'quiz_oralexam'), 90, PARAM_INT));
    $settings->add(new admin_setting_configtext('quiz_oralexam/pulseretentiondays',
        get_string('pulseretentiondays', 'quiz_oralexam'), get_string('pulseretentiondays_desc', 'quiz_oralexam'), 30, PARAM_INT));
    $ADMIN->add('quizsettings', $settings);
}
