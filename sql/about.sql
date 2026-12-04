-- =====================================================================
-- File:        sql/about.sql
-- Project:     COS10026 Assessment – Applied Web Project Part 2
-- Author:      Nguyen Minh Kiet (104972679)
-- Description: about table + seed data for the About Us page. Import it into
--              your local learnloop database in phpMyAdmin. Tuan merges
--              it into the final database.sql.
-- =====================================================================

-- ---------------------------------------------------------------------
-- about  (member cards and the contributions table on about.php)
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
 'jobs.php, search.php, settings.php, db_connect.inc, database.sql', 'main'),
('Trần Đặng Lê Quân', '106215761', 'Home page, includes, login',
 'Built the Home page and handled group submissions: hero section, open positions table, job search box and the Acknowledgement of Country.',
 'Converted the pages to PHP with shared header, menu and footer includes, and built the manager login and logout with password hashing, login attempt limiting, sessions and CSRF protection. Reviewed security and integrated the final site.',
 'header.inc, nav.inc, footer.inc, login.php, logout.php, auth.inc', 'Quan'),
('Võ Nguyễn Trung Nhân', '106681032', 'Apply page, EOI processing',
 'Built the Apply page: the application form with required fields and input validation.',
 'Fixed the application form and wrote process_eoi.php, which validates every field on the server and saves each application to the eoi table.',
 'apply.php, process_eoi.php', 'nhan'),
('Nguyễn Minh Kiệt', '104972679', 'About Us, manager queries',
 'Built the About Us page (group details) and posted the group''s questions on the Canvas discussion board.',
 'Created the about table and rebuilt this page from the database. Built manage.php so HR managers can list, search, sort and delete EOIs and change their status.',
 'about.php, manage.php', 'Kiet');
