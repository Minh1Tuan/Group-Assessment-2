<?php
/*
  File:        logout.php
  Project:     COS10026 Assessment 2 – Applied Web Project Part 2
  Author:      Tran Dang Le Quan (106215761)
  Description: Ends the manager session. Only accepts a POST with a valid CSRF token,
               so another site cannot log the manager out with a plain link or image.
               manage.php shows the button:
                 <form action="logout.php" method="post">
                   <?php echo csrf_field(); ?>
                   <button type="submit">Log out</button>
                 </form>
*/
require_once 'auth.inc';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    header('Location: login.php');
    exit;
}

// Direct visit or bad token: go to the manager page (which sends guests to the login page)
header('Location: manage.php');
exit;
