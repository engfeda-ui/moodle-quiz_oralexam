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
 * Core library functions for the quiz_oralexam plugin.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Serve audio answer files from the quiz_oralexam plugin file area.
 *
 * @param stdClass $course The course object.
 * @param stdClass $cm The course module object.
 * @param context $context The context.
 * @param string $filearea The file area ('audio_recordings').
 * @param array $args Extra arguments (attemptid, filename).
 * @param bool $forcedownload Whether to force download.
 * @param array $options Additional options.
 * @return bool False if file not found or access denied.
 */
function quiz_oralexam_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    global $DB, $USER;

    if ($context->contextlevel != CONTEXT_MODULE) {
        return false;
    }

    require_login($course, false, $cm);

    if ($filearea !== 'audio_recordings') {
        return false;
    }

    $attemptid = (int)array_shift($args);
    $filename = array_pop($args);

    if (!$attemptid || empty($filename)) {
        return false;
    }

    // Strict filename whitelist: examiner recordings only (slot_N.webm|mp4|ogg).
    if (!preg_match('/^slot_\d+\.(webm|mp4|ogg)$/', $filename)) {
        return false;
    }

    // Load attempt to verify access.
    $attempt = $DB->get_record('quiz_attempts', ['id' => $attemptid]);
    if (!$attempt) {
        return false;
    }

    // Bind the attempt to this quiz activity; reject cross-activity probing.
    if ((int)$attempt->quiz !== (int)$cm->instance) {
        return false;
    }

    // Access control: the student may review their own attempt; examiners need
    // quiz/oralexam:view or quiz/oralexam:evaluate. Recordings are biometric data,
    // so generic mod/quiz:viewreports alone is intentionally not sufficient here.
    $canevaluate = has_capability('quiz/oralexam:view', $context) || has_capability('quiz/oralexam:evaluate', $context);
    $isowner = ($USER->id == $attempt->userid);

    if (!$canevaluate && !$isowner) {
        return false;
    }

    $fs = get_file_storage();
    $file = $fs->get_file($context->id, 'quiz_oralexam', 'audio_recordings', $attemptid, '/', $filename);

    if (!$file || $file->is_directory()) {
        return false;
    }

    // Send the stored file with audio mime headers and range support for seeking.
    send_stored_file($file, null, 0, $forcedownload, $options);
    return true;
}


/**
 * Add the concurrent-session alert switch to quiz settings (default: enabled).
 *
 * @param moodleform_mod $formwrapper The moodleform wrapper.
 * @param MoodleQuickForm $mform The form being built.
 * @return void
 */
function quiz_oralexam_coursemodule_standard_elements($formwrapper, $mform) {
    if ($formwrapper->get_current()->modulename !== 'quiz') {
        return;
    }
    $mform->addElement('header', 'oralexampulseheader', get_string('pulseheader', 'quiz_oralexam'));
    $mform->addElement('selectyesno', 'oralexampulseenabled', get_string('pulsequizenabled', 'quiz_oralexam'));
    $mform->setDefault('oralexampulseenabled', 1);
    $mform->addHelpButton('oralexampulseenabled', 'pulsequizenabled', 'quiz_oralexam');
}

/**
 * Populate the saved concurrent-session alert switch value when editing a quiz.
 *
 * @param moodleform_mod $formwrapper The moodleform wrapper.
 * @param MoodleQuickForm $mform The form being built.
 * @return void
 */
function quiz_oralexam_coursemodule_definition_after_data($formwrapper, $mform) {
    global $DB;
    $current = $formwrapper->get_current();
    if ($current->modulename !== 'quiz' || empty($current->instance)) {
        return;
    }
    if (!$DB->get_manager()->table_exists('quiz_oralexam_pulsequiz')) {
        return;
    }
    $row = $DB->get_record('quiz_oralexam_pulsequiz', ['quizid' => $current->instance]);
    if ($row && $mform->elementExists('oralexampulseenabled')) {
        $mform->setDefault('oralexampulseenabled', !empty($row->enabled) ? 1 : 0);
    }
}

/**
 * Save the per-quiz concurrent-session alert switch after module edit.
 *
 * @param stdClass $moduleinfo Submitted module form data.
 * @param stdClass $course Course record.
 * @return stdClass Unmodified module info.
 */
function quiz_oralexam_coursemodule_edit_post_actions($moduleinfo, $course) {
    if (
        ($moduleinfo->modulename ?? '') === 'quiz' &&
        isset($moduleinfo->oralexampulseenabled) &&
        !empty($moduleinfo->instance)
    ) {
        \quiz_oralexam\pulse::set_enabled_for_quiz(
            (int)$moduleinfo->instance,
            !empty($moduleinfo->oralexampulseenabled)
        );
    }
    return $moduleinfo;
}
