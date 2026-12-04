<?php
/*
  File:        jobs.php
  Project:     COS10026 Assessment – Applied Web Project Part 2
  Company:     LearnLoop (G04 – Educational Technology)
  Author:      Nguyen Minh Tuan (105943126)
  Description: Position descriptions for current vacancies, loaded from the
               jobs table, with a search bar that queries the database.
  Acknowledgements:
    - Page structure and content drafted with help from Claude (Anthropic GenAI), then reviewed and edited by the author.
    - Salary ranges informed by publicly advertised Australian EdTech roles (e.g. SEEK, 2026).
*/
require_once "db_connect.inc";
require_once "auth.inc";

// Escape text for safe output inside HTML
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// Turn a one-item-per-line field into <li> elements
function list_items(string $text): string
{
    $html = "";
    foreach (preg_split("/\r\n|\n/", trim($text)) as $item) {
        if (trim($item) !== "") {
            $html .= "          <li>" . e(trim($item)) . "</li>\n";
        }
    }
    return $html;
}

$search = trim($_GET["q"] ?? "");
$jobs = [];
$db_error = false;

try {
    $conn = db_connect();
    if (!$conn) {
        throw new mysqli_sql_exception("No database connection");
    }

    if ($search === "") {
        $result = $conn->query("SELECT * FROM jobs ORDER BY job_ref");
    } else {
        // Prepared statement: the search text is never pasted into the SQL
        // Escape LIKE wildcards so "%" and "_" are searched as plain characters
        $like = "%" . addcslashes($search, "%_\\") . "%";
        $stmt = $conn->prepare(
            "SELECT * FROM jobs
             WHERE job_ref LIKE ? OR title LIKE ? OR location LIKE ? OR reports_to LIKE ?
                OR intro LIKE ? OR responsibilities LIKE ? OR essential LIKE ? OR preferable LIKE ?
             ORDER BY job_ref"
        );
        $stmt->bind_param("ssssssss", $like, $like, $like, $like, $like, $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
    }
    $jobs = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();
} catch (mysqli_sql_exception $ex) {
    $db_error = true;
}

$current_page = "jobs";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Current job vacancies at LearnLoop, an Australian EdTech company building accessible online learning tools.">
  <meta name="keywords" content="LearnLoop, EdTech jobs, front-end developer, UX designer, accessibility, careers">
  <meta name="author" content="Nguyen Minh Tuan">
  <title>Careers | LearnLoop</title>
  <link rel="stylesheet" href="styles/styles.css">
  <link rel="icon" href="images/favicon.jpg">

  <!-- Embedded CSS (page-specific): styles the reference number badge used only on this page -->
  <style>
    .ref-badge {
      font-family: "Courier New", Courier, monospace;
      background-color: #FFF4E0;
      border: 1px solid #C77700;
      padding: 0.1em 0.45em;
      border-radius: 4px;
    }
  </style>
</head>

<body>
  <?php include "header.inc"; ?>

  <main id="main" class="jobs-page">
    <h1>Join Our Team</h1>
    <figure class="jobs-banner">
      <img src="images/jobs-banner.svg" width="1100" height="300"
           alt="Illustration of students learning on laptops and tablets with a LearnLoop dashboard">
      <figcaption>Our tools support more than 200 schools and TAFEs across Australia.</figcaption>
    </figure>
    <p class="intro">
      LearnLoop builds online learning tools for schools and TAFEs across Australia.
      We want every learner, whatever their ability or background, to be able to use our platforms.
      We are hiring for the roles below.
    </p>

    <!-- Search bar: sends the keyword to this page and the database is queried -->
    <form class="job-search" action="jobs.php" method="get" role="search">
      <label for="search">Search jobs</label>
      <input type="search" id="search" name="q" value="<?php echo e($search); ?>"
             placeholder="e.g. developer, UXD42, Figma">
      <button type="submit">Search</button>
<?php if ($search !== ""): ?>
      <a href="jobs.php">Show all jobs</a>
<?php endif; ?>
    </form>

    <!-- Aside: floated right at 25% width (see styles.css, JOBS PAGE section) -->
    <aside class="jobs-aside" aria-labelledby="why-heading">
      <h2 id="why-heading">Why LearnLoop?</h2>
      <ul>
        <li>Hybrid work: 3 days from home</li>
        <li>$1,500 yearly learning budget</li>
        <li>Paid volunteer leave</li>
        <li>Employer super contribution of 12%</li>
      </ul>
      <h3>How to apply</h3>
      <ol>
        <li>Note the job reference number.</li>
        <li>Complete our <a href="apply.php">online application</a>.</li>
        <li>We will reply within 10 business days.</li>
      </ol>
    </aside>

<?php if ($db_error): ?>
    <p class="job-message" role="alert">Sorry, our job listings are unavailable right now. Please try again later.</p>
<?php elseif ($search !== ""): ?>
    <p class="job-message" role="status">
      <?php echo count($jobs); ?> job<?php echo count($jobs) === 1 ? "" : "s"; ?> found for
      &ldquo;<?php echo e($search); ?>&rdquo;.
    </p>
<?php elseif (count($jobs) === 0): ?>
    <p class="job-message">There are no open positions at the moment. Please check back soon.</p>
<?php endif; ?>

<?php foreach ($jobs as $job): $ref = e($job["job_ref"]); ?>
    <!-- ===== Job <?php echo $ref; ?> ===== -->
    <section class="job" id="job-<?php echo $ref; ?>" aria-labelledby="job-<?php echo $ref; ?>-title">
      <h2 id="job-<?php echo $ref; ?>-title"><?php echo e($job["title"]); ?></h2>
      <dl class="job-meta">
        <dt>Reference number</dt>
        <dd><span class="ref-badge"><?php echo $ref; ?></span></dd>
        <dt>Salary</dt>
        <dd>$<?php echo number_format($job["salary_min"]); ?> – $<?php echo number_format($job["salary_max"]); ?> + super</dd>
        <dt>Reports to</dt>
        <dd><?php echo e($job["reports_to"]); ?></dd>
        <dt>Location</dt>
        <dd><?php echo e($job["location"]); ?></dd>
      </dl>
      <img class="job-image" src="<?php echo e($job["image"]); ?>" width="240" height="160"
           alt="<?php echo e($job["image_alt"]); ?>">
      <p><?php echo e($job["intro"]); ?></p>

      <section class="job-detail">
        <h3>Key responsibilities</h3>
        <ul>
<?php echo list_items($job["responsibilities"]); ?>
        </ul>
      </section>

      <section class="job-detail">
        <h3>Requirements</h3>
        <h4>Essential</h4>
        <ol>
<?php echo list_items($job["essential"]); ?>
        </ol>
        <h4>Preferable</h4>
        <ul>
<?php echo list_items($job["preferable"]); ?>
        </ul>
      </section>
    </section>

<?php endforeach; ?>
    <!-- Aboriginal and Torres Strait Islander inclusive employment statement (required site element) -->
    <section class="inclusion" aria-labelledby="inclusion-title">
      <h2 id="inclusion-title">Inclusive Employment</h2>
      <p>
        LearnLoop acknowledges the Wurundjeri Woi-wurrung people of the Kulin Nation,
        the Traditional Owners of the land where our office stands, and pays respect to Elders past and present.
      </p>
      <p>
        We strongly encourage Aboriginal and Torres Strait Islander people to apply for these roles.
        Our tools are used by First Nations students in schools across Australia, and we believe
        our team should reflect and understand the communities we serve. We are happy to discuss
        flexible arrangements for cultural and community obligations.
      </p>
      <!-- Inline CSS example -->
      <p style="font-style: italic;">
        We include this statement because learning tools built without First Nations voices can leave First Nations learners behind.
      </p>
    </section>
  </main>

  <?php include "footer.inc"; ?>
</body>
</html>
