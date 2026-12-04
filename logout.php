<?php
/*
  File:        logout.php
  Project:     COS10026 Assessment – Applied Web Project Part 2
  Company:     LearnLoop (G04 – Educational Technology)
  Author:      Stand-in for Tran Dang Le Quan's version (replace with his file)
  Description: Ends the manager session. Only accepts a POST request with a valid
               CSRF token, so another website cannot log a manager out.
  Acknowledgements:
    - Drafted with help from Claude (Anthropic GenAI), then reviewed and edited by the author.
*/
require_once "auth.inc";

if ($_SERVER["REQUEST_METHOD"] === "POST" && csrf_valid()) {
    logout_user();
}

header("Location: login.php");
exit;
