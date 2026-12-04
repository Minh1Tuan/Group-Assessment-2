<?php
/*
  File:        login.php
  Project:     COS10026 Assessment – Applied Web Project Part 2
  Company:     LearnLoop (G04 – Educational Technology)
  Author:      Tran Dang Le Quan (106215761)
  Description: Manager login. Protects manage.php.
               Security: prepared statements, password_verify, CSRF token,
               session id regeneration, lockout after repeated failures,
               one identical error message for every failed login.
  Acknowledgements:
    - Drafted with help from Claude (Anthropic GenAI), then reviewed and edited by the author.
*/
require_once "auth.inc";
require_once "db_connect.inc";

const MAX_ATTEMPTS = 5;
const LOCK_MINUTES = 5;

if (is_logged_in()) {
    header("Location: manage.php");
    exit;
}

$error    = "";
$username = "";
$unavailable = "The login service is unavailable right now. Please try again later.";

$conn = db_connect();

if (!$conn) {
    $error = $unavailable;
} else {
    try {
        ensure_users_table($conn);

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $username = trim($_POST["username"] ?? "");
            $password = $_POST["password"] ?? "";

            if (!csrf_valid()) {
                $error = "Your session expired. Please try again.";
            } elseif ($username === "" || $password === "" || strlen($username) > 50) {
                $error = "Please enter your username and password.";
            } else {
                $stmt = $conn->prepare(
                    "SELECT user_id, password_hash, failed_attempts,
                            (locked_until IS NOT NULL AND locked_until > NOW()) AS is_locked
                     FROM users WHERE username = ?"
                );
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $user = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if ($user && $user["is_locked"]) {
                    $error = "Too many failed attempts. Please try again in " . LOCK_MINUTES . " minutes.";
                } else {
                    $hash  = $user["password_hash"] ?? password_hash("dummy-password", PASSWORD_DEFAULT);
                    $match = password_verify($password, $hash);

                    if ($user && $match) {
                        $stmt = $conn->prepare("UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE user_id = ?");
                        $stmt->bind_param("i", $user["user_id"]);
                        $stmt->execute();
                        $stmt->close();

                        session_regenerate_id(true);
                        $_SESSION["user_id"]       = (int) $user["user_id"];
                        $_SESSION["username"]      = $username;
                        $_SESSION["last_activity"] = time();
                        unset($_SESSION["csrf"]);
                        header("Location: manage.php");
                        exit;
                    }

                    if ($user) {
                        $attempts = (int) $user["failed_attempts"] + 1;
                        if ($attempts >= MAX_ATTEMPTS) {
                            $stmt = $conn->prepare(
                                "UPDATE users SET failed_attempts = 0,
                                        locked_until = DATE_ADD(NOW(), INTERVAL " . LOCK_MINUTES . " MINUTE)
                                 WHERE user_id = ?"
                            );
                            $stmt->bind_param("i", $user["user_id"]);
                        } else {
                            $stmt = $conn->prepare("UPDATE users SET failed_attempts = ? WHERE user_id = ?");
                            $stmt->bind_param("ii", $attempts, $user["user_id"]);
                        }
                        $stmt->execute();
                        $stmt->close();
                    }
                    $error = "Invalid username or password.";
                }
            }
        }
    } catch (mysqli_sql_exception $ex) {
        error_log("Login error: " . $ex->getMessage());
        $error = $unavailable;
    }
    $conn->close();
}

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

$current_page = "login";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Login page for LearnLoop HR managers.">
  <meta name="keywords" content="LearnLoop, manager login">
  <meta name="author" content="Tran Dang Le Quan">
  <meta name="robots" content="noindex">
  <title>Manager Login | LearnLoop</title>
  <link rel="stylesheet" href="styles/styles.css">
  <link rel="icon" href="images/favicon.jpg">
</head>

<body>
  <?php include "header.inc"; ?>

  <main id="main" class="login-page">
    <div class="form-container">
      <h1>MANAGER LOGIN</h1>
      <p class="intro">Authorised HR managers only.</p>

<?php if ($error !== ""): ?>
      <p class="form-error" role="alert"><?php echo e($error); ?></p>
<?php endif; ?>

      <form action="login.php" method="post" novalidate>
        <?php echo csrf_field(); ?>

        <div class="form">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" autocomplete="username"
                 value="<?php echo e($username); ?>">
        </div>

        <div class="form">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="current-password">
        </div>

        <div class="form-submit">
          <button type="submit">LOGIN</button>
        </div>
      </form>
    </div>
  </main>

  <?php include "footer.inc"; ?>
</body>
</html>