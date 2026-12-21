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
 * Upgrade steps for quiz_oralexam.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Execute quiz_oralexam upgrade from the given old version.
 *
 * @param int $oldversion Previous plugin version.
 * @return bool True on success.
 */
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

    if ($oldversion < 2026122100) {
        $table = new xmldb_table('quiz_oralexam_pulse');
        $fields = [
            new xmldb_field('deviceid', XMLDB_TYPE_CHAR, '64', null, XMLDB_NOTNULL, null, '', 'pulses'),
            new xmldb_field('devicelabel', XMLDB_TYPE_CHAR, '120', null, XMLDB_NOTNULL, null, '', 'deviceid'),
            new xmldb_field('leaves', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'devicelabel'),
            new xmldb_field('lastleave', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'leaves'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }

        upgrade_plugin_savepoint(true, 2026122100, 'quiz', 'oralexam');
    }

    if ($oldversion < 2026122101) {
        // Outbound forwarding removed: wipe any stored external URL/token.
        unset_config('edafiurl', 'quiz_oralexam');
        unset_config('edafitoken', 'quiz_oralexam');

        upgrade_plugin_savepoint(true, 2026122101, 'quiz', 'oralexam');
    }

    if ($oldversion < 2026122102) {
        // Remove legacy outbound forwarding table and config completely.
        $table = new xmldb_table('quiz_oralexam_pulsealert');
        if ($dbman->table_exists($table)) {
            $dbman->drop_table($table);
        }
        unset_config('edafiurl', 'quiz_oralexam');
        unset_config('edafitoken', 'quiz_oralexam');

        upgrade_plugin_savepoint(true, 2026122102, 'quiz', 'oralexam');
    }

    return true;
}
