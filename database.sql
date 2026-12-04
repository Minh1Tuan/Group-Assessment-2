-- =====================================================================
-- File:        database.sql
-- Project:     COS10026 Assessment – Applied Web Project Part 2
-- Author:      Nguyen Minh Tuan (105943126)
-- NOTE:        Integration copy for testing. Tuan's merged database.sql replaces it.
-- Description: Complete database for the LearnLoop site (jobs, eoi, users, about) with
--              seed data in one file. Imports cleanly on a fresh MySQL /
--              MariaDB server and can be re-imported (tables are dropped
--              and recreated).
--
--              Import:  mysql -u root < database.sql
--              or phpMyAdmin > Import > database.sql
--
--              The database name must match $database in settings.php.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS learnloop_db
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE learnloop_db;

SET NAMES utf8mb4;


-- ---------------------------------------------------------------------
-- 1. jobs  (from jobs.sql)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS about;
DROP TABLE IF EXISTS eoi;
DROP TABLE IF EXISTS users;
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


-- ---------------------------------------------------------------------
-- 2. eoi  (Expressions of Interest submitted from apply.php / process_eoi.php)
--    Column names match process_eoi.php and manage.php.
-- ---------------------------------------------------------------------
CREATE TABLE eoi (
    EOInumber     INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    jobref        CHAR(5)      NOT NULL,
    firstname     VARCHAR(20)  NOT NULL,
    lastname      VARCHAR(20)  NOT NULL,
    dayofbirth    DATE         NOT NULL,
    gender        VARCHAR(10)  NOT NULL,
    streetaddress VARCHAR(40)  NOT NULL,
    suburb        VARCHAR(40)  NOT NULL,
    state         VARCHAR(3)   NOT NULL,
    postcode      CHAR(4)      NOT NULL,
    email         VARCHAR(100) NOT NULL,
    phonenumber   VARCHAR(20)  NOT NULL,
    skills        VARCHAR(255) NOT NULL DEFAULT '',
    otherinfo     TEXT,
    status        ENUM('New','Current','Final') NOT NULL DEFAULT 'New'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample applications so manage.php has data to show
INSERT INTO eoi (jobref, firstname, lastname, dayofbirth, gender, streetaddress, suburb,
                 state, postcode, email, phonenumber, skills, otherinfo, status)
VALUES
('FED26', 'James',  'Carter', '2000-03-15', 'male',   '12 Green Street',  'Hawthorn',      'VIC', '3122', 'james.carter@example.com',  '0412345678', 'HTML5 / CSS3, JavaScript',          'Built two accessible websites for local clubs.', 'New'),
('FED26', 'Sophia', 'Nguyen', '1998-08-22', 'female', '45 River Road',    'Richmond',      'VIC', '3121', 'sophia.nguyen@example.com', '0423456789', 'JavaScript, Web Accessibility',     'Volunteer tutor for high school coding club.',   'Current'),
('UXD42', 'Liam',   'Walker', '1995-01-10', 'male',   '8 Sunset Avenue',  'Box Hill',      'VIC', '3128', 'liam.walker@example.com',   '0434567890', 'Web Accessibility, Git & Jira',     'Five years designing for education products.',   'Final'),
('UXD42', 'Olivia', 'Patel',  '2001-11-30', 'female', '101 Forest Drive', 'Camberwell',    'VIC', '3124', 'olivia.patel@example.com',  '0445678901', 'HTML5 / CSS3',                      '',                                               'New'),
('FED26', 'Ethan',  'Brown',  '1997-07-05', 'male',   '77 Station Street','Glen Waverley', 'NSW', '2000', 'ethan.brown@example.com',   '0456789012', 'HTML5 / CSS3, Git & Jira',          'Interested in hybrid work.',                     'Current');


-- ---------------------------------------------------------------------
-- 3. users  (HR managers who may log in to manage.php)
--    failed_attempts / locked_until support the lockout in login.php.
--    Passwords are stored only as bcrypt hashes (password_hash()).
--    Default account:  username = admin   password = admin  (as agreed in the task distribution)
-- ---------------------------------------------------------------------
CREATE TABLE users (
    user_id         INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(50)  NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    failed_attempts INT NOT NULL DEFAULT 0,
    locked_until    DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, password_hash)
VALUES ('admin', '$2y$12$dV/RUsc07.9Sn9OzstG5mOHe4P5mYYuZlOZDw8ssCGic/jv8B5Eva');


-- ---------------------------------------------------------------------
-- 4. about  (member cards and the contributions table on about.php)
--    Part 2 descriptions are a first draft taken from the Task Distribution
--    document and the Git history. Each member should check and reword theirs.
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS about;

CREATE TABLE about (
    id                 INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    member_name        VARCHAR(100) NOT NULL,
    student_id         VARCHAR(10)  NOT NULL,
    role               VARCHAR(100) NOT NULL,
    part1_contribution TEXT         NOT NULL,
    part2_contribution TEXT         NOT NULL,
    file_name          VARCHAR(255) NOT NULL,
    branch             VARCHAR(50)  NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO about (member_name, student_id, role, part1_contribution, part2_contribution, file_name, branch)
VALUES
('Nguyễn Minh Tuấn', '105943126', 'Backend, Jobs page, repository owner',
 'Built the Jobs page: position descriptions, salary ranges and the inclusive employment statement. Owns the GitHub repository.',
 'Wrote the database settings and the shared connection function, created the jobs table, and rebuilt the Jobs page to load vacancies from the database with a prepared-statement search. Merged the final database.sql.',
 'jobs.php, settings.php, db_connect.inc', 'main'),
('Trần Đặng Lê Quân', '106215761', 'Home page, includes, login',
 'Built the Home page and handled group submissions: hero section, open positions table, job search box and the Acknowledgement of Country.',
 'Converted the pages to PHP with shared header, menu and footer includes, and built the manager login with password hashing, login attempt limiting, sessions and CSRF protection.',
 'index.php, login.php, auth.inc', 'Quan'),
('Võ Nguyễn Trung Nhân', '106681032', 'Apply page, EOI processing',
 'Built the Apply page: the application form with required fields and input validation.',
 'Fixed the application form and wrote process_eoi.php, which validates every field on the server and saves each application to the eoi table.',
 'apply.php, process_eoi.php', 'nhan'),
('Nguyễn Minh Kiệt', '104972679', 'About Us, manager queries',
 'Built the About Us page (group details) and posted the group''s questions on the Canvas discussion board.',
 'Created the about table and rebuilt this page from the database. Built manage.php so HR managers can list, search, sort and delete EOIs and change their status.',
 'about.php, manage.php', 'Kiet');
