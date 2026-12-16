<?php
// inc/db.php
require_once __DIR__ . '/Database.php';

/**
 * Compatibility wrapper returning the Singleton MySQLi connection.
 */
function db_connect() {
    return Database::getInstance()->getConnection();
}
