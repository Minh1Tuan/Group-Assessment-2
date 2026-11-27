<!DOCTYPE html>
<!--
  File:         about.html
  Project:      COS10026 Assessment 2 – Applied Web Project Part 1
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
    <p class="brand"><a href="index.html"><img src="images/brandicon.png" alt="LearnLoop home"></a></p>
    <!-- Common navigation menu (same on every page) -->
    <nav aria-label="Main">
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="jobs.html">Jobs</a></li>
        <li><a href="apply.html">Apply</a></li>
        <li><a href="about.html" aria-current="page">About Us</a></li>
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
          <dd>COS10026, Applied Web Project Part 1</dd>
          <dt>Class</dt>
          <dd>Saturday morning</dd>
          <dt>Tutor</dt>
          <dd>[Tutor name]</dd>
        </dl>
      </aside>
    </section>

    <!-- Team members -->
    <section class="team" aria-labelledby="team-heading">
      <h2 id="team-heading">Meet the team</h2>
      <ul class="team-list">
        <li class="member">
          <span class="avatar" aria-hidden="true">NT</span>
          <h3>Nguyễn Minh Tuấn</h3>
          <p class="student-id">Student ID 105943126</p>
          <p>Backend and the Jobs page: position descriptions, salary ranges and the inclusive employment statement. Owns the GitHub repository.</p>
        </li>
        <li class="member">
          <span class="avatar" aria-hidden="true">TQ</span>
          <h3>Trần Đặng Lê Quân</h3>
          <p class="student-id">Student ID 106215761</p>
          <p>Home page and group submissions. Built the hero section, open positions table, job search box and the Acknowledgement of Country.</p>
        </li>
        <li class="member">
          <span class="avatar" aria-hidden="true">VN</span>
          <h3>Võ Nguyễn Trung Nhân</h3>
          <p class="student-id">Student ID 106681032</p>
          <p>Apply page: the application form with required fields and input validation.</p>
        </li>
        <li class="member">
          <span class="avatar" aria-hidden="true">NK</span>
          <h3>Nguyễn Minh Kiệt</h3>
          <p class="student-id">Student ID 104972679</p>
          <p>Group details (this About Us page) and the questions we post on the Canvas discussion board.</p>
        </li>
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
            <tr>
              <th scope="row">Nguyễn Minh Tuấn</th>
              <td>Backend, Jobs page</td>
              <td><code>jobs.html</code></td>
              <td><code>main</code></td>
            </tr>
            <tr>
              <th scope="row">Trần Đặng Lê Quân</th>
              <td>Home page, submissions</td>
              <td><code>index.html</code></td>
              <td><code>Quan</code></td>
            </tr>
            <tr>
              <th scope="row">Võ Nguyễn Trung Nhân</th>
              <td>Apply page</td>
              <td><code>apply.html</code></td>
              <td><code>nhan</code></td>
            </tr>
            <tr>
              <th scope="row">Nguyễn Minh Kiệt</th>
              <td>About Us, discussion board</td>
              <td><code>about.html</code></td>
              <td><code>Kiet</code></td>
            </tr>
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
