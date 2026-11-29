<?php
/*
  File:        db_connect.inc
  Project:     COS10026 Assessment – Applied Web Project Part 2
  Author:      Nguyen Minh Tuan (105943126)
  Description: Shared database connection for every page.
               Usage:
                 require_once "db_connect.inc";
                 $conn = db_connect();
                 if (!$conn) { ...show a friendly error... }
               Credentials live in settings.php. The database and tables are
               created by importing database.sql (not by PHP).
*/

require_once __DIR__ . "/settings.php";

// Returns an open mysqli connection, or null if the database cannot be reached
function db_connect(): ?mysqli
{
    global $host, $user, $pass, $database;

    try {
        $conn = new mysqli($host, $user, $pass, $database);
        $conn->set_charset("utf8mb4");
        return $conn;
    } catch (mysqli_sql_exception $ex) {
        // Log the real reason for developers; never show it to visitors
        error_log("Database connection failed: " . $ex->getMessage());
        return null;
    }
}
?>
