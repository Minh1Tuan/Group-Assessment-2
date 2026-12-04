<?php
/*
  File:        auth.inc
  Project:     COS10026 Assessment 2 – Applied Web Project Part 2
  Description: Authentication helpers shared by login.php, logout.php and manage.php.
               - starts the session with safe settings
               - CSRF token helpers for every POST form
               - require_login() guard (idle timeout of 30 minutes)
               - ensure_users_table() creates the users table and seeds the marker account
  Usage:       manage.php starts with:   require_once 'auth.inc';  require_login();
*/

const SESSION_IDLE_LIMIT = 1800; // seconds (30 minutes)

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');   // refuse session ids the server did not create
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,       // JavaScript cannot read the session cookie
        'samesite' => 'Strict',   // cookie is not sent on cross-site requests
    ]);
    session_start();
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/* Hidden input to place inside every <form method="post"> */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

/* True only when the posted token matches the one stored in the session */
function csrf_valid(): bool
{
    $sent = $_POST['csrf'] ?? '';
    return is_string($sent)
        && isset($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $sent);
}

/* ---------- Login guard ---------- */

function is_logged_in(): bool
{
    if (empty($_SESSION['user_id'])) {
        return false;
    }
    if (time() - ($_SESSION['last_activity'] ?? 0) > SESSION_IDLE_LIMIT) {
        return false;
    }
    $_SESSION['last_activity'] = time();
    return true;
}

/* Call at the very top of manage.php, before any output */
function require_login(): void
{
    if (!is_logged_in()) {
        $_SESSION = [];
        header('Location: login.php');
        exit;
    }
}

/* ---------- users table ---------- */

/*
  Creates the users table if it does not exist, and seeds the marker account
  (admin / admin) when the table is empty. The password is stored as a bcrypt
  hash from password_hash(), never as plain text.
  NOTE: admin/admin exists only for marking. Change it before any real use.
*/
function ensure_users_table(mysqli $conn): void
{
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
        user_id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        username        VARCHAR(50)  NOT NULL UNIQUE,
        password_hash   VARCHAR(255) NOT NULL,
        failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
        locked_until    DATETIME NULL DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
    $row    = mysqli_fetch_assoc($result);

    if ((int) $row['total'] === 0) {
        $username = 'admin';
        $hash     = password_hash('admin', PASSWORD_DEFAULT);
        $stmt     = mysqli_prepare($conn, "INSERT INTO users (username, password_hash) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, 'ss', $username, $hash);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}
