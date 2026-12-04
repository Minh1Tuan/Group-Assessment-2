-- =====================================================================
-- File:        sql/jobs.sql
-- Project:     COS10026 Assessment – Applied Web Project Part 2
-- Author:      Nguyen Minh Tuan (105943126)
-- Description: jobs table + seed data (the two positions from the Part 1
--              jobs page). Merged into database.sql for the final import.
--              List fields (responsibilities, essential, preferable) hold
--              one item per line; jobs.php splits them into <li> elements.
-- =====================================================================

DROP TABLE IF EXISTS jobs;

CREATE TABLE jobs (
    job_ref          CHAR(5)       NOT NULL PRIMARY KEY,
    title            VARCHAR(100)  NOT NULL,
    salary_min       INT UNSIGNED  NOT NULL,
    salary_max       INT UNSIGNED  NOT NULL,
    reports_to       VARCHAR(100)  NOT NULL,
    location         VARCHAR(100)  NOT NULL,
    image            VARCHAR(100)  NOT NULL,
    image_alt        VARCHAR(255)  NOT NULL,
    intro            TEXT          NOT NULL,
    responsibilities TEXT          NOT NULL,
    essential        TEXT          NOT NULL,
    preferable       TEXT          NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO jobs (job_ref, title, salary_min, salary_max, reports_to, location,
                  image, image_alt, intro, responsibilities, essential, preferable)
VALUES
(
    'FED26',
    'Front-End Web Developer',
    95000, 115000,
    'Head of Engineering',
    'Melbourne (Hawthorn), hybrid',
    'images/frontend-developer.svg',
    'Illustration of a code editor next to a responsive web page on a phone',
    'Build and maintain the student-facing parts of our learning platform, LearnLoop. You will turn designs into fast, accessible pages that work on any device, including the older laptops and low-bandwidth connections many of our schools rely on.',
    'Develop responsive interfaces using semantic HTML5 and modern CSS.
Make sure new features meet WCAG 2.2 level AA.
Work with designers and teachers to improve lesson and quiz pages.
Review code and write documentation for the front-end team.
Fix bugs reported by students, teachers and school IT staff.',
    '2+ years of professional front-end development experience.
Strong HTML5, CSS3 and JavaScript skills.
Working knowledge of web accessibility and testing tools (e.g. WAVE, axe).
Experience using Git and an agile tool such as Jira.',
    'Experience with React or Vue.
Knowledge of learning management systems such as Moodle or Canvas.
A degree in IT, Computer Science or a related field.'
),
(
    'UXD42',
    'UX & Accessibility Designer',
    100000, 120000,
    'Lead Product Designer',
    'Melbourne (Hawthorn), hybrid',
    'images/ux-designer.svg',
    'Illustration of wireframe sketches with an accessibility symbol',
    'Design learning experiences that are simple, inclusive and enjoyable. You will research how students and teachers use our tools, then design and test improvements with them, including learners who use screen readers and other assistive technology.',
    'Plan and run user research with students, teachers and parents.
Create wireframes, prototypes and final designs in Figma.
Keep our design system''s colours, type and components accessible.
Run accessibility reviews before each release.',
    '3+ years of experience in UX or product design.
A portfolio showing your research and design process.
Sound knowledge of WCAG and inclusive design.
Clear written and spoken communication.',
    'Experience designing for education or young people.
Basic HTML and CSS skills.
A current Working with Children Check.'
);
