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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Database-family-aware row locking.
 *
 * @package   mod_recallify
 * @copyright 2026 Fortuna
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_recallify;

use stdClass;

/**
 * Serialises small, transaction-bound state transitions.
 *
 * Table and field names are supplied only by plugin source code. Values are
 * always passed as database parameters. Callers must hold a transaction.
 */
class db_lock {
    /**
     * Read and lock one record until the surrounding transaction finishes.
     *
     * @param string $table Plugin table name without the configured prefix.
     * @param array $conditions Equality conditions indexed by field name.
     * @param int $strictness Moodle DML missing-record behaviour.
     * @return stdClass|false Locked record or false when permitted.
     */
    public static function record(string $table, array $conditions, int $strictness = IGNORE_MISSING) {
        global $DB;

        $clauses = [];
        $params = [];
        foreach ($conditions as $field => $value) {
            if (!preg_match('/^[a-z][a-z0-9_]*$/', $table) || !preg_match('/^[a-z][a-z0-9_]*$/', $field)) {
                throw new \coding_exception('Invalid lock table or field name.');
            }
            $clauses[] = "{$field} = :{$field}";
            $params[$field] = $value;
        }
        if (!$clauses) {
            throw new \coding_exception('A row lock requires at least one condition.');
        }

        $where = implode(' AND ', $clauses);
        if ($DB->get_dbfamily() === 'mssql') {
            $sql = "SELECT * FROM {{$table}} WITH (UPDLOCK, ROWLOCK) WHERE {$where}";
        } else {
            // MariaDB, MySQL and PostgreSQL support this transaction row lock.
            $sql = "SELECT * FROM {{$table}} WHERE {$where} FOR UPDATE";
        }
        return $DB->get_record_sql($sql, $params, $strictness);
    }
}
