<?php
/*
  File:        apply.php
  Project:     COS10026 Assessment – Applied Web Project Part 2
  Company:     LearnLoop (G04 – Educational Technology)
  Author:      Vo Nguyen Trung Nhan (106681032)
  Description: Job application form for current vacancies, submitting to process_eoi.php.
*/
$current_page = "apply";
$page_title   = "Job Application | Group 2 Assessment";
$extra_css    = "";
$description  = "Apply for open positions at Group 2 Assessment.";
$keywords     = "Group 2 Assessment, Job Application, Apply, EdTech";
$author       = "Vo Nguyen Trung Nhan";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Apply for open positions at Group 2 Assessment.">
  <meta name="keywords" content="Group 2 Assessment, Job Application, Apply, EdTech">
  <meta name="author" content="Nguyen Minh Tuan">
  <title><?php echo htmlspecialchars($page_title, ENT_QUOTES, "UTF-8"); ?></title>
  <link rel="stylesheet" href="styles/styles.css">
  <?php if ($extra_css !== ""): ?>
  <link rel="stylesheet" href="<?php echo htmlspecialchars($extra_css, ENT_QUOTES, "UTF-8"); ?>">
<?php endif; ?>
<link rel="icon" href="images/favicon.jpg">
</head>

<body>
  <!-- Skip link for accessibility -->
  <a class="skip-link" href="#main">Skip to main content</a>

  <header class="site-header">
    <p class="brand"><a href="index.php"><img src="images/brandicon.png" alt="LearnLoop home"></a></p>
    <!-- Common navigation menu -->
    <nav aria-label="Main">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="jobs.php">Jobs</a></li>
        <li><a href="apply.php" aria-current="page">Apply</a></li>
        <li><a href="about.php">About Us</a></li>
      </ul>
    </nav>
  </header>

  <main id="main" class="apply-page">
    <div class="form-container">
    <h1>APPLICATION FORM</h1>
    <p class="intro">
      Please fill out the form below to apply for a position at LearnLoop. 
      Ensure all required fields marked with an asterisk (<span class="required">*</span>) are completed.
    </p>

    <!-- Application Form -->
    <form action="process_eoi.php" method="post" class="application-form" novalidate>
      
      <div class="form">
        <label for="jobref"> Job Reference Number(*)</label>
        <input
        type="text"
        id="jobref"
        name="jobref"
        placeholder="00000"
        >
    </div>
    <div class="form">
        <label for="firstname">First Name(*)</label>
        <input
        type="text"
        id="firstname"
        name="firstname"
        placeholder="Cristiano">
    </div>

    <div class="form">
        <label for="lastname">Last Name(*)</label>
        <input
        type="text"
        id="lastname"
        name="lastname"
        placeholder="Ronaldo">
    </div>
    <div class="formrow">
    <div class="form">

        <label for="dayofbirth">Date of Birth(*)</label>
        <input
        type="date"
        id="dayofbirth"
        name="dayofbirth">
    </div>

    <fieldset class="form">

        <legend>GENDER(*)</legend>
        
        <div class="gender">
            <label><input type="radio" name="gender" id="male" value="male" checked>Male</label>
            <label><input type="radio" name="gender" id="female" value="female">Female</label>
        </div>
        

    
    </fieldset>
    </div>
    <div class="formrow">
    <div class="form">
        <label for="streetaddress">Street Address(*)</label>
        <input
        type="text"
        id="streetaddress"
        name="streetaddress"
        placeholder="Enter street address">
    </div>
    <div class="form">

    <label for="suburb/town">Suburb/Town(*)</label>
        <input
        type="text"
        id="suburb/town"
        name="suburb"
        placeholder="Your Suburb/Town">
    </div>
    
    <div class="form">

        <label for="state">State(*)</label>
        <select name="state" id="state" >
            <option value="">Select State</option>
            <option value="VIC">VIC</option>
            <option value="NSW">NSW</option>
            <option value="QLD">QLD</option>
            <option value="NT">NT</option>
            <option value="WA">WA</option>
            <option value="SA">SA</option>
            <option value="TAS">TAS</option>
            <option value="ACT">ACT</option>
        </select>
    </div>

        <div class="form">
            <label for="postcode">Postcode(*)</label>
            <input
            type="text"
            id="postcode"
            name="postcode"
            placeholder="Your Postcode">
        </div>
    </div>

        <div class="form">
            <label for="email">Email(*)</label>
            <input
            type="email"
            id="email"
            name="email"
            placeholder="example@email.com">
        </div>

        <div class="form">
            <label for="phonenumber">PhoneNumber(*)</label>
            <input
            type="text"
            id="phonenumber"
            name="phonenumber"
            placeholder="123456789">
        </div>

        <fieldset class="form">
            <legend>Skills</legend>
            <div class="skills">
                <label><input type="checkbox" id="skill1" value="HTML5 / CSS3">HTML5 / CSS3</label>
                <label><input type="checkbox" id="skill2" value="JavaScript">JavaScript</label>
                <label><input type="checkbox" id="skill3" value="Web Accessibility">Web Accessibility</label>
                <label><input type="checkbox" id="skill4" value="Git & Jira">Git & Jira</label>
            </div>
        </fieldset>

        <fieldset class="form">
            <legend>Other Information</legend>
            <div class="form">
                <textarea id="otherinfo" name="otherinfo" rows="10" placeholder="Enter your other information"></textarea>
            </div>
        </fieldset>

        <div class="form-submit">
            <button type="submit">SUBMIT</button>
        </div>

    </form>
    </div>
  </main>

  <!-- Common footer -->
  <footer class="site-footer">
    <p><a href="https://cos10026-2026-w03.atlassian.net/jira/software/projects/CAWPP1/boards/2/backlog">Jira</a></p>
    <p><a href="https://github.com/Minh1Tuan/Group-Assessment-Project">Github</a></p>
    <p>Contact: <a href="mailto:LearnLoop@gmail.com">LearnLoop@gmail.com</a></p>
  </footer>
</body>
</html>
