<?php
// inc/Database.php
require_once __DIR__ . '/config.php';

/**
 * Database Singleton Class
 *
 * Centralizes MySQLi database connection management so that at most one
 * connection instance is created and reused within a single PHP request.
 */
class Database
{
    /** @var Database|null Holds the single instance per PHP request */
    private static ?Database $instance = null;

    /** @var mysqli Active MySQLi connection */
    private mysqli $connection;

    /**
     * Private constructor prevents direct instantiation via `new Database()`.
     */
    private function __construct()
    {
        mysqli_report(MYSQLI_REPORT_OFF);

        $mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        if ($mysqli->connect_errno) {
            // Log technical details internally without exposing credentials or host info to users
            error_log('Database connection failed [' . $mysqli->connect_errno . ']: ' . $mysqli->connect_error);
            http_response_code(503);
            die('Service temporarily unavailable. Please try again later.');
        }

        if (!$mysqli->set_charset('utf8mb4')) {
            error_log('Failed to set utf8mb4 charset: ' . $mysqli->error);
        }

        $this->connection = $mysqli;
    }

    /**
     * Prevent cloning of the Singleton instance.
     */
    private function __clone()
    {
    }

    /**
     * Prevent unserializing of the Singleton instance.
     */
    public function __wakeup()
    {
        throw new \Exception('Cannot unserialize a singleton.');
    }

    /**
     * Returns the single Database instance for the current request.
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Returns the underlying MySQLi connection.
     */
    public function getConnection(): mysqli
    {
        return $this->connection;
    }
}
