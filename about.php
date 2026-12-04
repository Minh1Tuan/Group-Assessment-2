<?php
// Load the team from the about table (Part 2)
require_once "db_connect.inc";

// Fill in the tutor's name here. While it is empty, the Tutor line is not shown.
$tutor_name = "";

function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}

// Initials for the avatar: first letter of the first and last word of the name
function initials(string $name): string
{
    $words = preg_split("/\\s+/u", trim($name));
    $first = mb_strtoupper(mb_substr($words[0], 0, 1));
    $last  = mb_strtoupper(mb_substr($words[count($words) - 1], 0, 1));
    return count($words) > 1 ? $first . $last : $first;
}

$members  = [];
$db_error = false;
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = db_connect();
    if (!$conn) {
        throw new mysqli_sql_exception("No database connection");
    }
    $members = $conn->query("SELECT * FROM about ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    $conn->close();
} catch (mysqli_sql_exception $ex) {
    error_log("about.php error: " . $ex->getMessage());
    $db_error = true;
}
?>
<!DOCTYPE html>
<!--
  File:         about.php
  Project:      COS10026 Assessment 2 – Applied Web Project Part 2
  Company:      LearnLoop (Group 2 Assessment, G04 – Educational Technology)
  Author:       Nguyen Minh Kiet (104972679)
  Description:  About Us page: the group, each member's role and contributions,
                and the tools the team used.
  Acknowledgements:
    - Page structure drafted with help from Claude (Anthropic GenAI), then reviewed and edited by the author.
    - Member names, student IDs and page ownership taken from the header comments and commit history of this repository.
    - LearnLoop is a fictional company created for this assignment.
-->
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Meet the LearnLoop web team: who we are, what each member built, and the tools we used.">
  <meta name="keywords" content="LearnLoop, About Us, web team, COS10026, group project, EdTech">
  <meta name="author" content="Nguyen Minh Kiet">
  <title>About Us | LearnLoop</title>
  <link rel="stylesheet" href="styles/styles.css">
  <link rel="stylesheet" href="styles/about.css">
  <link rel="icon" href="images/favicon.jpg">
</head>

<body>
  <!-- Skip link lets keyboard and screen reader users jump past the menu -->
  <a class="skip-link" href="#main">Skip to main content</a>

  <header class="site-header">
    <p class="brand"><a href="index.php"><img src="images/brandicon.png" alt="LearnLoop home"></a></p>
    <!-- Common navigation menu (same on every page) -->
    <nav aria-label="Main">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="jobs.php">Jobs</a></li>
        <li><a href="apply.php">Apply</a></li>
        <li><a href="about.php" aria-current="page">About Us</a></li>
      </ul>
    </nav>
  </header>

  <main id="main" class="about-page">

    <h1>About Us</h1>

    <!-- Group introduction + key facts -->
    <section class="about-intro" aria-labelledby="group-heading">
      <div class="about-intro-text">
        <h2 id="group-heading">Our group</h2>
        <p>
          We are four students building the LearnLoop careers website for COS10026. LearnLoop is a
          fictional Melbourne EdTech company, so the site is written the way a real hiring page would be:
          clear job descriptions, an application form that works with a keyboard, and a layout that holds
          up on a phone.
        </p>
        <p>
          Each of us owns one page and one branch in the shared GitHub repository. We review each
          other's work through pull requests before it reaches <code>main</code>.
        </p>
        <figure class="group-photo">
          <img src="images/group-photo.png" width="480" height="360"
               alt="The four members of Group 2 standing side by side in a hallway, facing the camera.">
          <figcaption>Group 2 on campus, Saturday class.</figcaption>
        </figure>
      </div>

      <aside class="group-facts" aria-label="Group details">
        <h2>Group details</h2>
        <dl>
          <dt>Group</dt>
          <dd>Group 2 Assessment (G04)</dd>
          <dt>Theme</dt>
          <dd>Educational Technology</dd>
          <dt>Unit</dt>
          <dd>COS10026, Applied Web Project Part 2</dd>
          <dt>Class</dt>
          <dd>Saturday morning</dd>
<?php if ($tutor_name !== ""): ?>
          <dt>Tutor</dt>
          <dd><?php echo e($tutor_name); ?></dd>
<?php endif; ?>
        </dl>
      </aside>
    </section>

    <!-- Team members -->
    <section class="team" aria-labelledby="team-heading">
      <h2 id="team-heading">Meet the team</h2>
<?php if ($db_error): ?>
      <p role="alert">The team details are unavailable right now. Please try again later.</p>
<?php endif; ?>
      <ul class="team-list">
<?php foreach ($members as $m): ?>
        <li class="member">
          <span class="avatar" aria-hidden="true"><?php echo e(initials($m["member_name"])); ?></span>
          <h3><?php echo e($m["member_name"]); ?></h3>
          <p class="student-id">Student ID <?php echo e($m["student_id"]); ?></p>
          <p><strong>Part 1:</strong> <?php echo e($m["part1_contribution"]); ?></p>
          <p><strong>Part 2:</strong> <?php echo e($m["part2_contribution"]); ?></p>
        </li>
<?php endforeach; ?>
      </ul>
    </section>

    <!-- Contributions table -->
    <section class="contributions" aria-labelledby="contrib-heading">
      <h2 id="contrib-heading">Who built what</h2>
      <div class="table-wrap">
        <table class="contrib-table">
          <caption>Responsibilities from our Group Agreement, with the file and Git branch for each member</caption>
          <thead>
            <tr>
              <th scope="col">Member</th>
              <th scope="col">Responsibility</th>
              <th scope="col">File</th>
              <th scope="col">Branch</th>
            </tr>
          </thead>
          <tbody>
<?php foreach ($members as $m): ?>
            <tr>
              <th scope="row"><?php echo e($m["member_name"]); ?></th>
              <td><?php echo e($m["role"]); ?></td>
              <td>
<?php foreach (array_filter(array_map("trim", explode(",", $m["file_name"]))) as $file): ?>
                <code><?php echo e($file); ?></code>
<?php endforeach; ?>
              </td>
              <td><code><?php echo e($m["branch"]); ?></code></td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Plan from the Group Agreement (a real sequence, so an ordered list) -->
    <section class="plan" aria-labelledby="plan-heading">
      <h2 id="plan-heading">Our plan</h2>
      <ol>
        <li><strong>Week 5:</strong> finish the HTML for all pages.</li>
        <li><strong>Week 6:</strong> finish the CSS and layout for all pages.</li>
        <li><strong>Week 7:</strong> test form validation and fix any issues.</li>
        <li><strong>Week 8:</strong> final testing, page validation and preparing the submission.</li>
      </ol>
    </section>

    <!-- How we worked -->
    <section class="workflow" aria-labelledby="workflow-heading">
      <h2 id="workflow-heading">How we worked</h2>
      <ul>
        <li><strong>Communication:</strong> a Zalo group chat, plus in person at our Saturday class.</li>
        <li><strong>Planning:</strong> tasks and deadlines tracked on our <a href="https://cos10026-2026-w03.atlassian.net/jira/software/projects/CAWPP1/boards/2/backlog">Jira board</a>.</li>
        <li><strong>Code:</strong> HTML and CSS written in VS Code and shared through our <a href="https://github.com/Minh1Tuan/Group-Assessment-Project">GitHub repository</a>, one branch per member.</li>
        <li><strong>Accessibility:</strong> skip links, labelled form fields, table headings and colours that pass WCAG AA contrast.</li>
        <li><strong>AI use:</strong> we used generative AI to draft some page structure and styles. Each author reviewed and edited their own work, and the header comment in each file records this.</li>
      </ul>
    </section>

    <!-- Contact -->
    <section class="contact" aria-labelledby="contact-heading">
      <h2 id="contact-heading">Contact us</h2>
      <p>
        Questions about LearnLoop or the project? Email
        <a href="mailto:LearnLoop@gmail.com">LearnLoop@gmail.com</a>.
      </p>
    </section>
  </main>

  <footer class="site-footer">
    <p><a href="https://cos10026-2026-w03.atlassian.net/jira/software/projects/CAWPP1/boards/2/backlog">Jira</a></p>
    <p><a href="https://github.com/Minh1Tuan/Group-Assessment-Project">Github</a></p>
    <p>Contact: <a href="mailto:LearnLoop@gmail.com">LearnLoop@gmail.com</a></p>
  </footer>
</body>
</html>
