-- =====================================================================
-- File:        database.sql
-- Project:     COS10026 Assessment – Applied Web Project Part 2
-- Author:      Nguyen Minh Tuan (105943126)
-- Description: Complete database for the LearnLoop site: all tables and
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
-- 1. jobs  (from sql/jobs.sql, Nguyen Minh Tuan)
-- ---------------------------------------------------------------------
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
-- 2. eoi  (from sql/eoi.sql, Vo Nguyen Trung Nhan)
--    Expressions of Interest from apply.php / process_eoi.php.
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS eoi;

CREATE TABLE eoi (
  EOInumber INT NOT NULL AUTO_INCREMENT,
  jobref VARCHAR(10) NOT NULL,
  firstname VARCHAR(20) NOT NULL,
  lastname VARCHAR(20) NOT NULL,
  dayofbirth DATE NOT NULL,
  gender VARCHAR(10) NOT NULL,
  streetaddress VARCHAR(40) NOT NULL,
  suburb VARCHAR(40) NOT NULL,
  state VARCHAR(10) NOT NULL,
  postcode VARCHAR(10) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phonenumber VARCHAR(20) NOT NULL,
  skills VARCHAR(255) DEFAULT '',
  otherinfo TEXT,
  status ENUM('New', 'Current', 'Final') NOT NULL DEFAULT 'New',
  PRIMARY KEY (EOInumber)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO eoi (
  jobref, firstname, lastname, dayofbirth, gender,
  streetaddress, suburb, state, postcode, email,
  phonenumber, skills, otherinfo, status
) VALUES
('FED26', 'Minh', 'Nguyen', '2003-05-14', 'Male', '12 Nguyen Hue', 'Melbourne', 'VIC', '3000', 'minh.nguyen@example.com', '0412345678', 'HTML, CSS, PHP', 'Experienced with accessible UI components.', 'New'),
('UXD42', 'Lan', 'Tran', '2002-11-20', 'Female', '45 Flinders St', 'Sydney', 'NSW', '2000', 'lan.tran@example.com', '0423456789', 'Figma, Accessibility', 'Familiar with WCAG 2.2 AA auditing.', 'Current'),
('FED26', 'Khoa', 'Le', '2004-02-08', 'Male', '88 Queen St', 'Brisbane', 'QLD', '4000', 'khoa.le@example.com', '0434567890', 'JavaScript, Git', 'Strong front-end debugging skills.', 'Final');


-- ---------------------------------------------------------------------
-- 3. users  (from users.sql, Tran Dang Le Quan)
--    Manager login accounts. Passwords are bcrypt hashes; the marker
--    account is admin / admin.
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  user_id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username        VARCHAR(50)  NOT NULL UNIQUE,
  password_hash   VARCHAR(255) NOT NULL,
  failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  locked_until    DATETIME NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, password_hash) VALUES
('admin', '$2y$10$BrSfHOBxCiuVQ.PY38KYP.AkSlfCTFsbWWNcFcz1uO.l.ARWTtHjK'),
('quan', '$2y$10$A8gxuBuA3E8IZ4W69/ne3.eQ44HKQUbXGkaaiQrlbZwirLbY9lqy2'),
('tuan', '$2y$10$KLxclxPjMQjzxVGJv2qhUuUfNqhILYFQFQz3USs.O2GaaFMctcvgi'),
('nhan', '$2y$10$HjLVy7x..EPiG8orRYysW.7IHHuzehrQxuG3DNiWzL54UikJIU6s6'),
('kiet', '$2y$10$u0CHcZlBICPUrTH7LT3f/.PECtt2qf1eqMdLTyajfT48vG6EaTjYe');


-- ---------------------------------------------------------------------
-- 4. about  (from sql/about.sql, Nguyen Minh Kiet)
--    Member cards and the contributions table on about.php.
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
