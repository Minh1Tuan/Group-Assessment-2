<?php
/*
  File:        manage.php
  Project:     COS10026 Assessment – Applied Web Project Part 2
  Company:     LearnLoop (G04 – Educational Technology)
  Author:      Nguyen Minh Kiet (104972679)
  Description: HR manager page (login required). Managers can:
                 - list all EOIs, sorted by a chosen field
                 - search EOIs by job reference and/or applicant name
                 - delete all EOIs for a job reference (after a confirmation step)
                 - change the status of one EOI (New / Current / Final)
               Security: login check (auth.inc), prepared
               statements, ORDER BY whitelist, CSRF token on every POST form,
               output escaped with e(), post/redirect/get after every change.
  Acknowledgements:
    - Drafted with help from Claude (Anthropic GenAI), then reviewed and edited by the author.
*/
require_once "auth.inc";
require_once "db_connect.inc";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Only logged-in managers may continue (otherwise redirected to login.php).
// is_logged_in(), csrf_field() and csrf_valid() come from Quan's auth.inc (same ones login.php uses).
if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}
$_SESSION["last_activity"] = time();

// Escape text for safe output inside HTML
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}

// Read one text value from $_GET or $_POST. Anything that is not a plain string
// (for example ?firstname[]=x) becomes an empty string instead of crashing trim().
function text_param(array $source, string $key): string
{
    $value = $source[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

// Store a message to show after the redirect, then reload the page (post/redirect/get)
function redirect_with_message(string $text, string $type): void
{
    $_SESSION["flash"] = ["text" => $text, "type" => $type];
    header("Location: manage.php");
    exit;
}

$allowed_status = ["New", "Current", "Final"];

// Sort fields allowed in ORDER BY (column names cannot be bound as parameters)
$sort_fields = [
    "EOInumber" => "EOI number",
    "jobref"    => "Job reference",
    "firstname" => "First name",
    "lastname"  => "Last name",
    "status"    => "Status",
];

$db_error = false;
$confirm  = null;   // set when a delete is waiting for the manager's confirmation
$conn = db_connect();
if (!$conn) {
    $db_error = true;
}

/* ---------- Handle changes (POST) ---------- */
if (!$db_error && $_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        if (!csrf_valid()) {
            redirect_with_message("Your session expired. Please try again.", "error");
        }

        $action = $_POST["action"] ?? "";

        // Step 1 of deleting: show how many EOIs would go and ask for confirmation
        if ($action === "confirm_delete") {
            $jobref = text_param($_POST, "jobref");

            if (!preg_match('/^[A-Za-z0-9]{5}$/', $jobref)) {
                redirect_with_message("Job reference must be exactly 5 letters or numbers.", "error");
            }

            $stmt = $conn->prepare("SELECT COUNT(*) FROM eoi WHERE jobref = ?");
            $stmt->bind_param("s", $jobref);
            $stmt->execute();
            $stmt->bind_result($how_many);
            $stmt->fetch();
            $stmt->close();

            if ($how_many === 0) {
                redirect_with_message("No EOIs found for job reference " . strtoupper($jobref) . ".", "error");
            }
            $confirm = ["jobref" => $jobref, "count" => $how_many];
        }

        // Step 2: only runs when the manager pressed the confirm button
        if ($action === "delete") {
            $jobref = text_param($_POST, "jobref");

            if (!preg_match('/^[A-Za-z0-9]{5}$/', $jobref)) {
                redirect_with_message("Job reference must be exactly 5 letters or numbers.", "error");
            }

            $stmt = $conn->prepare("DELETE FROM eoi WHERE jobref = ?");
            $stmt->bind_param("s", $jobref);
            $stmt->execute();
            $deleted = $stmt->affected_rows;
            $stmt->close();

            if ($deleted > 0) {
                redirect_with_message("Deleted $deleted EOI(s) for job reference " . strtoupper($jobref) . ".", "success");
            }
            redirect_with_message("No EOIs found for job reference " . strtoupper($jobref) . ".", "error");
        }

        if ($action === "status") {
            $eoi_number = filter_var($_POST["eoi_number"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
            $new_status = $_POST["new_status"] ?? "";

            if ($eoi_number === false || !in_array($new_status, $allowed_status, true)) {
                redirect_with_message("Please enter a valid EOI number and choose a status.", "error");
            }

            $stmt = $conn->prepare("UPDATE eoi SET status = ? WHERE EOInumber = ?");
            $stmt->bind_param("si", $new_status, $eoi_number);
            $stmt->execute();
            $changed = $stmt->affected_rows;
            $stmt->close();

            if ($changed > 0) {
                redirect_with_message("EOI #$eoi_number is now marked as $new_status.", "success");
            }

            // 0 rows changed: either the EOI does not exist or it already had that status
            $stmt = $conn->prepare("SELECT status FROM eoi WHERE EOInumber = ?");
            $stmt->bind_param("i", $eoi_number);
            $stmt->execute();
            $found = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($found) {
                redirect_with_message("EOI #$eoi_number already has the status $new_status.", "error");
            }
            redirect_with_message("EOI #$eoi_number does not exist.", "error");
        }

        if ($confirm === null) {
            redirect_with_message("Unknown action.", "error");
        }
    } catch (mysqli_sql_exception $ex) {
        error_log("manage.php error: " . $ex->getMessage());
        redirect_with_message("Something went wrong while saving. Please try again.", "error");
    }
}

/* ---------- Search / list (GET) ---------- */
$f_jobref = text_param($_GET, "jobref");
$f_first  = text_param($_GET, "firstname");
$f_last   = text_param($_GET, "lastname");

$sort = text_param($_GET, "sort");
if (!array_key_exists($sort, $sort_fields)) {
    $sort = "EOInumber";
}
$order = (($_GET["order"] ?? "asc") === "desc") ? "DESC" : "ASC";

$rows = [];
if (!$db_error) {
    try {
        $sql    = "SELECT * FROM eoi WHERE 1=1";
        $types  = "";
        $params = [];

        if ($f_jobref !== "") {
            $sql .= " AND jobref = ?";
            $types .= "s";
            $params[] = $f_jobref;
        }
        if ($f_first !== "") {
            $sql .= " AND firstname LIKE ?";
            $types .= "s";
            $params[] = "%" . $f_first . "%";
        }
        if ($f_last !== "") {
            $sql .= " AND lastname LIKE ?";
            $types .= "s";
            $params[] = "%" . $f_last . "%";
        }

        // $sort and $order only ever hold values from the whitelists above
        $sql .= " ORDER BY $sort $order, EOInumber ASC";

        $stmt = $conn->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    } catch (mysqli_sql_exception $ex) {
        error_log("manage.php query error: " . $ex->getMessage());
        $db_error = true;
    }
    $conn->close();
}

// One-time message left by the last change
$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);

$is_filtered = ($f_jobref !== "" || $f_first !== "" || $f_last !== "");
$current_page = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="HR manager page for reviewing and managing job applications at LearnLoop.">
  <meta name="keywords" content="LearnLoop, manage EOI, HR manager">
  <meta name="robots" content="noindex">
  <title>Manage Applications | LearnLoop</title>
  <link rel="stylesheet" href="styles/styles.css">
  <link rel="stylesheet" href="styles/manage.css">
  <link rel="icon" href="images/favicon.jpg">
</head>

<body>
  <?php include "header.inc"; ?>

  <main id="main" class="manage-page">
    <div class="manage-top">
      <h1>Manage Applications</h1>
    </div>

<?php if ($flash): ?>
    <p class="notice notice-<?php echo $flash["type"] === "success" ? "success" : "error"; ?>" role="status">
      <?php echo e($flash["text"]); ?>
    </p>
<?php endif; ?>

<?php if ($confirm): ?>
    <section class="panel panel-danger" aria-labelledby="confirm-heading">
      <h2 id="confirm-heading">Confirm delete</h2>
      <p>This will permanently delete <strong><?php echo e($confirm["count"]); ?></strong> EOI(s) for job reference
         <strong><?php echo e(strtoupper($confirm["jobref"])); ?></strong>. This cannot be undone.</p>
      <form action="manage.php" method="post" class="stack-form">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="jobref" value="<?php echo e($confirm["jobref"]); ?>">
        <button type="submit" class="btn-danger">Yes, delete them</button>
        <a href="manage.php">Cancel</a>
      </form>
    </section>
<?php endif; ?>

<?php if ($db_error): ?>
    <p class="notice notice-error" role="alert">The database is unavailable right now. Please try again later.</p>
<?php endif; ?>

    <!-- Search / list / sort -->
    <section class="panel" aria-labelledby="search-heading">
      <h2 id="search-heading">Find applications</h2>
      <p class="hint">Leave every box empty to list all EOIs. Filled boxes are combined.</p>
      <form action="manage.php" method="get" class="grid-form">
        <div>
          <label for="jobref">Job reference</label>
          <input type="text" id="jobref" name="jobref" maxlength="5" value="<?php echo e($f_jobref); ?>" placeholder="e.g. FED26">
        </div>
        <div>
          <label for="firstname">First name</label>
          <input type="text" id="firstname" name="firstname" maxlength="20" value="<?php echo e($f_first); ?>">
        </div>
        <div>
          <label for="lastname">Last name</label>
          <input type="text" id="lastname" name="lastname" maxlength="20" value="<?php echo e($f_last); ?>">
        </div>
        <div>
          <label for="sort">Sort by</label>
          <select id="sort" name="sort">
<?php foreach ($sort_fields as $value => $label): ?>
            <option value="<?php echo e($value); ?>"<?php if ($sort === $value) echo " selected"; ?>><?php echo e($label); ?></option>
<?php endforeach; ?>
          </select>
        </div>
        <div>
          <label for="order">Order</label>
          <select id="order" name="order">
            <option value="asc"<?php if ($order === "ASC") echo " selected"; ?>>Ascending</option>
            <option value="desc"<?php if ($order === "DESC") echo " selected"; ?>>Descending</option>
          </select>
        </div>
        <div class="form-actions">
          <button type="submit">Search</button>
          <a href="manage.php">List all EOIs</a>
        </div>
      </form>
    </section>

    <div class="two-col">
      <!-- Change status -->
      <section class="panel" aria-labelledby="status-heading">
        <h2 id="status-heading">Change EOI status</h2>
        <form action="manage.php" method="post" class="stack-form">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="action" value="status">
          <label for="eoi_number">EOI number</label>
          <input type="number" id="eoi_number" name="eoi_number" min="1" required>
          <label for="new_status">New status</label>
          <select id="new_status" name="new_status" required>
<?php foreach ($allowed_status as $s): ?>
            <option value="<?php echo e($s); ?>"><?php echo e($s); ?></option>
<?php endforeach; ?>
          </select>
          <button type="submit">Update status</button>
        </form>
      </section>

      <!-- Delete by job reference -->
      <section class="panel panel-danger" aria-labelledby="delete-heading">
        <h2 id="delete-heading">Delete EOIs by job reference</h2>
        <p class="hint">Removes <strong>every</strong> EOI for that job. This cannot be undone.</p>
        <form action="manage.php" method="post" class="stack-form">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="action" value="confirm_delete">
          <label for="delete_jobref">Job reference</label>
          <input type="text" id="delete_jobref" name="jobref" maxlength="5" required placeholder="e.g. FED26">
          <button type="submit" class="btn-danger">Delete EOIs&hellip;</button>
        </form>
      </section>
    </div>

    <!-- Results -->
    <section aria-labelledby="results-heading">
      <h2 id="results-heading">Results (<?php echo count($rows); ?>)</h2>
<?php if (!$db_error && count($rows) === 0): ?>
      <p><?php echo $is_filtered ? "No EOIs match your search." : "There are no EOIs yet."; ?></p>
<?php elseif ($rows): ?>
      <div class="table-wrap">
        <table class="eoi-table">
          <caption>Expressions of Interest sorted by <?php echo e(strtolower($sort_fields[$sort])); ?> (<?php echo $order === "ASC" ? "ascending" : "descending"; ?>)</caption>
          <thead>
            <tr>
              <th scope="col">EOI</th>
              <th scope="col">Job ref</th>
              <th scope="col">Name</th>
              <th scope="col">Date of birth</th>
              <th scope="col">Gender</th>
              <th scope="col">Address</th>
              <th scope="col">Email</th>
              <th scope="col">Phone</th>
              <th scope="col">Skills</th>
              <th scope="col">Other information</th>
              <th scope="col">Status</th>
            </tr>
          </thead>
          <tbody>
<?php foreach ($rows as $r): ?>
            <tr>
              <th scope="row"><?php echo e($r["EOInumber"]); ?></th>
              <td><?php echo e($r["jobref"]); ?></td>
              <td><?php echo e($r["firstname"] . " " . $r["lastname"]); ?></td>
              <td><?php echo e($r["dayofbirth"]); ?></td>
              <td><?php echo e($r["gender"]); ?></td>
              <td><?php echo e($r["streetaddress"] . ", " . $r["suburb"] . " " . $r["state"] . " " . $r["postcode"]); ?></td>
              <td><?php echo e($r["email"]); ?></td>
              <td><?php echo e($r["phonenumber"]); ?></td>
              <td><?php echo e($r["skills"]); ?></td>
              <td><?php echo e($r["otherinfo"]); ?></td>
              <td><span class="status status-<?php echo e(strtolower($r["status"])); ?>"><?php echo e($r["status"]); ?></span></td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
<?php endif; ?>
    </section>
  </main>

  <?php include "footer.inc"; ?>
</body>
</html>