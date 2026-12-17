<?php
defined('MOODLE_INTERNAL') || die();
$callbacks = [[
    'hook' => '\\core\\hook\\output\\before_footer_html_generation',
    'callback' => '\\quiz_oralexam\\hook\\before_footer::callback',
]];
