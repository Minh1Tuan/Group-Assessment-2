<!DOCTYPE html>
<!--
  File:        index.html
  Project:     COS10026 Assessment 2 – Applied Web Project Part 1
  Company:     Group 2 Assessment (G04 – Educational Technology)
  Author:      Tran Dang Le Quan (106215761)
  Description: Homepage introducing LearnLoop, with company logo, name, slogan,
               description, hero image, open positions table and job search box.
  Acknowledgements:
    - Page structure and content drafted with help from Claude Sonnet 5.5 (Anthropic GenAI), then reviewed and edited by the author.
    - Company details (LearnLoop, Melbourne studio, open positions) are fictional and created for this assignment.
-->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Join LearnLoop, an EdTech company building accessible and inclusive online learning tools. Explore careers for web developers and designers.">
    <meta name="keywords" content="LearnLoop, EdTech, education technology, careers, jobs, web developer, web designer, accessible learning, inclusive education, online learning, recruitment">
    <meta name="author" content="Tran Dang Le Quan">
    <title>LearnLoop</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/index.css">
    <link rel="icon" href="images/favicon.jpg">

    <style>
        /* Embedded CSS: homepage-only heading size */
        .hero h1 { font-size: 2.5rem; margin-top: 0; }
    </style>
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <header class="site-header">
        <p class="brand">
            <img src="images/brandicon.png" alt="LearnLoop logo" >
        </p>
        <nav>
            <ul>
                <li><a href="index.html" aria-current="page">Home</a></li>
                <li><a href="jobs.html" >Jobs</a></li>
                <li><a href="apply.html">Apply</a></li>
                <li><a href="about.html">About Us</a></li>
            </ul>
        </nav>
    </header>

    <main id="main-content">

        <!-- Hero section -->
        <section class="hero" id="hero">
            <div class="hero-text">
                <h1>LearnLoop</h1>
                <p class="slogan">Learning that includes everyone.</p>
                <h2>Build the future of accessible online education with us.</h2>
                <p>
                    LearnLoop is a Melbourne-based EdTech company creating digital learning tools that work for every student, whatever their ability, device or location. We're looking for web developers and designers who care about inclusive design and want their work to make learning easier for thousands of students across Australia and beyond.
                </p>
                <a class="button" href="jobs.html">View Open Positions</a>
            </div>
            <img class="hero-image" src="images/background_kids.png" alt="Students of different ages using laptops and tablets in a bright classroom.">
        </section>


        <!-- Why work with us section -->
        <section class="benefits" id="benefits">
            <h2>Why Work With Us</h2>
            <ul>
                <li><strong>Accessibility first:</strong> We build to WCAG 2.2 standards and test with real users.</li>
                <li><strong>Inclusive culture:</strong> Flexible hours, remote options and a team that values different perspectives.</li>
                <li><strong>Grow your skills:</strong> Mentoring, a learning budget and time set aside for experimenting.</li>
                <li><strong>Real impact:</strong> Your work is used in classrooms every day.</li>
            </ul>
        </section>

        <!-- Table section -->
        <section class="positions" id="positions">
            <h2>Open Positions Overview</h2>
            <table>
                <caption>Current roles at LearnLoop by team (summary)</caption>
                <thead>
                    <tr>
                        <th scope="col">Team</th>
                        <th scope="col">Role</th>
                        <th scope="col">Type</th>
                        <th scope="col">Location</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="rowgroup" rowspan="3">Development</th>
                        <td>Front-End Developer</td>
                        <td>Full-time</td>
                        <td>Melbourne</td>
                    </tr>
                    <tr>
                        <td>Back-End Developer</td>
                        <td>Full-time</td>
                        <td>Remote</td>
                    </tr>
                    <tr>
                        <td>Accessibility Engineer</td>
                        <td>Part-time</td>
                        <td>Hybrid</td>
                    </tr>
                    <tr>
                        <th scope="rowgroup" rowspan="2">Design</th>
                        <td>UX/UI Designer</td>
                        <td>Full-time</td>
                        <td>Melbourne</td>
                    </tr>
                    <tr>
                        <td>Graphic Designer</td>
                        <td>Contract</td>
                        <td>Remote</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4">Applications close on 30 November</td>
                    </tr>
                </tfoot>
            </table>
        </section>

        <!-- Search bar -->
        <section class="search" id="search">
            <h2>Find Your Role</h2>
            <form action="jobs.html" method="get">
                <label for="job-search">Search jobs by keyword or team</label>
                <input type="search" id="job-search" name="q" placeholder="e.g. front-end, designer">
                <button type="submit">Search</button>
            </form>
        </section>

        <!-- Acknowledgement of Country -->
        <section class="acknowledgement" id="acknowledgement" aria-labelledby="ack-heading">
            <h2 id="ack-heading">Acknowledgement of Country</h2>
            <p>
                LearnLoop acknowledges the Wurundjeri Woi Wurrung and Bunurong peoples of the Eastern Kulin Nation, the Traditional Custodians of the land on which our Melbourne studio stands. We pay our respects to Elders past and present, and to all Aboriginal and Torres Strait Islander peoples who contribute to our work and communities.
            </p>
            <h3>What this means for us</h3>
            <p>
                An acknowledgement is only meaningful if it shapes what we do. At LearnLoop, we are committed to:
            </p>
            <ul>
                <li>Welcoming applications from Aboriginal and Torres Strait Islander peoples for every role.</li>
                <li>Designing learning tools that are accessible and inclusive for First Nations learners.</li>
                <li>Listening to and learning from First Nations voices as we grow as a company.</li>
            </ul>
        </section>
    </main>

    <footer class="site-footer" style="display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 1.5rem; text-align: center;">
        <p style="margin: 0;"><a href="https://cos10026-2026-w03.atlassian.net/jira/software/projects/CAWPP1/boards/2/backlog">Jira</a></p>
        <p style="margin: 0;"><a href="https://github.com/Minh1Tuan/Group-Assessment-Project">Github</a></p>
        <p style="margin: 0;">Contact: <a href="mailto:LearnLoop@gmail.com">LearnLoop@gmail.com</a></p>
    </footer>
</body>
</html>