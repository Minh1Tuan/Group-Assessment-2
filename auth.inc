<?php
/*
  File:        auth.inc  (stand-in until Quan's version is merged)
  Project:     COS10026 Assessment – Applied Web Project Part 2
  Company:     LearnLoop (G04 – Educational Technology)
  Author:      Stand-in for Tran Dang Le Quan's version (replace with his file)
  Description: Shared session and security helpers for the manager area.
               Used by login.php, logout.php and manage.php.
                 - starts the session
                 - is_logged_in() / require_login(): access control + 10 minute inactivity timeout
                 - csrf_token() / csrf_field() / csrf_valid(): CSRF protection for forms
                 - ensure_users_table(): safety net so login never crashes on a missing table
  Acknowledgements:
    - Drafted with help from Claude (Anthropic GenAI), then reviewed and edited by the author.
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const SESSION_TIMEOUT = 600; // seconds of inactivity before automatic logout (10 minutes)

// True only when a manager is logged in and the session has not timed out
function is_logged_in(): bool
{
    if (!isset($_SESSION["user_id"])) {
        return false;
    }

    $last = $_SESSION["last_activity"] ?? 0;
    if (time() - $last > SESSION_TIMEOUT) {
        // Timed out: wipe the login but keep a fresh session so login.php can still issue a CSRF token
        $_SESSION = [];
        session_regenerate_id(true);
        return false;
    }

    return true;
}

// Call at the top of every protected page: redirects visitors to the login page
function require_login(): void
{
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
    $_SESSION["last_activity"] = time();
}

// Completely end the session (data, session cookie and server-side session)
function logout_user(): void
{
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $p = session_get_cookie_params();
        setcookie(session_name(), "", time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
    }

    session_destroy();
}

// Returns the CSRF token for this session, creating it on first use
function csrf_token(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

// Hidden input to place inside every POST form
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, "UTF-8") . '">';
}

// Checks the token that came back with a POST request
function csrf_valid(): bool
{
    $sent = $_POST["csrf"] ?? "";
    return isset($_SESSION["csrf"]) && is_string($sent) && hash_equals($_SESSION["csrf"], $sent);
}

// Creates the users table if the SQL file has not been imported yet (normally it already exists)
function ensure_users_table(mysqli $conn): void
{
    $conn->query(
        "CREATE TABLE IF NOT EXISTS users (
            user_id         INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            username        VARCHAR(50)  NOT NULL UNIQUE,
            password_hash   VARCHAR(255) NOT NULL,
            failed_attempts INT NOT NULL DEFAULT 0,
            locked_until    DATETIME NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );
}
