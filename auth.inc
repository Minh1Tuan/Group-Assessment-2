<?php
/*
  File:        auth.inc
  Project:     COS10026 Assessment 2 – Applied Web Project Part 2
  Author:      Tran Dang Le Quan (106215761)
  Description: Shared login helpers: session setup, CSRF protection, the login check
               for manage.php, and the users table setup.
  Acknowledgements:
    - Drafted with help from Claude (Anthropic GenAI), then reviewed and edited by the author.
*/

const SESSION_IDLE_LIMIT = 1800;

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_valid(): bool
{
    $sent = $_POST['csrf'] ?? '';
    return is_string($sent)
        && isset($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $sent);
}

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

function current_username(): ?string
{
    if (!is_logged_in()) {
        return null;
    }
    $name = (string) ($_SESSION['username'] ?? '');
    return $name !== '' ? $name : null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        $_SESSION = [];
        header('Location: login.php');
        exit;
    }
}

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
