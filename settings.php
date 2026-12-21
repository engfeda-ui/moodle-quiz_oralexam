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
 * Admin settings for quiz_oralexam.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('quiz_oralexam', get_string('pluginname', 'quiz_oralexam'));
    $settings->add(new admin_setting_configcheckbox(
        'quiz_oralexam/pulseenabled',
        get_string('pulseenabled', 'quiz_oralexam'),
        get_string('pulseenabled_desc', 'quiz_oralexam'),
        1
    ));
    $settings->add(new admin_setting_configtext(
        'quiz_oralexam/pulseinterval',
        get_string('pulseinterval', 'quiz_oralexam'),
        get_string('pulseinterval_desc', 'quiz_oralexam'),
        15,
        PARAM_INT
    ));
    $settings->add(new admin_setting_configtext(
        'quiz_oralexam/pulselivewindow',
        get_string('pulselivewindow', 'quiz_oralexam'),
        get_string('pulselivewindow_desc', 'quiz_oralexam'),
        90,
        PARAM_INT
    ));
    $settings->add(new admin_setting_configtext(
        'quiz_oralexam/pulseretentiondays',
        get_string('pulseretentiondays', 'quiz_oralexam'),
        get_string('pulseretentiondays_desc', 'quiz_oralexam'),
        30,
        PARAM_INT
    ));
    $settings->add(new admin_setting_configtext(
        'quiz_oralexam/edafiurl',
        get_string('edafiurl', 'quiz_oralexam'),
        get_string('edafiurl_desc', 'quiz_oralexam'),
        '',
        PARAM_URL
    ));
    $settings->add(new admin_setting_configpasswordunmask(
        'quiz_oralexam/edafitoken',
        get_string('edafitoken', 'quiz_oralexam'),
        get_string('edafitoken_desc', 'quiz_oralexam'),
        ''
    ));
    $ADMIN->add('quizsettings', $settings);
}
