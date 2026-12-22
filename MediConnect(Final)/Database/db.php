<?php
// Shared connection settings for all modules (MySQLi and PDO).
const DB_HOST = "localhost";
const DB_USER = "root";
const DB_PASS = "";
const DB_NAME = "mediconnect_patient_lab";

// XAMPP classroom connection, following the Lab 3 Database class pattern.
class DatabaseConnection
{
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    protected $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        $this->conn->set_charset("utf8mb4");
    }
    public function getConnection(): mysqli
    {
        return $this->conn;
    }
    public function __destruct()
    {
        if ($this->conn) $this->conn->close();
    }
}
