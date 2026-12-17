<?php
defined('MOODLE_INTERNAL') || die();
function xmldb_quiz_oralexam_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();
    if ($oldversion < 2026121700) {
        $table = new xmldb_table('quiz_oralexam_pulse');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL);
            $table->add_field('quizid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL);
            $table->add_field('attemptid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL);
            $table->add_field('sessionhash', XMLDB_TYPE_CHAR, '64', null, XMLDB_NOTNULL);
            $table->add_field('ip', XMLDB_TYPE_CHAR, '45', null, XMLDB_NOTNULL);
            $table->add_field('firstseen', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL);
            $table->add_field('lastseen', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL);
            $table->add_field('pulses', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '1');
            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_index('attempt_session', XMLDB_INDEX_UNIQUE, ['attemptid', 'sessionhash']);
            $table->add_index('quiz_lastseen', XMLDB_INDEX_NOTUNIQUE, ['quizid', 'lastseen']);
            $dbman->create_table($table);
        }
        $table = new xmldb_table('quiz_oralexam_pulsequiz');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE);
            $table->add_field('quizid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL);
            $table->add_field('enabled', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '1');
            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_index('quizid', XMLDB_INDEX_UNIQUE, ['quizid']);
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026121700, 'quiz', 'oralexam');
    }
    if ($oldversion < 2026121701) {
        $table = new xmldb_table('quiz_oralexam_pulsealert');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE);
            $table->add_field('attemptid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL);
            $table->add_field('lastsent', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL);
            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_index('attemptid', XMLDB_INDEX_UNIQUE, ['attemptid']);
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026121701, 'quiz', 'oralexam');
    }
    return true;
}
