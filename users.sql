-- File:        users.sql
-- Project:     COS10026 Assessment 2 – Applied Web Project Part 2
-- Author:      Tran Dang Le Quan (106215761)
-- Description: users table for the manager login, with the marker account (admin / admin) stored as a bcrypt hash.

CREATE TABLE IF NOT EXISTS users (
  user_id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username        VARCHAR(50)  NOT NULL UNIQUE,
  password_hash   VARCHAR(255) NOT NULL,
  failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  locked_until    DATETIME NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO users (username, password_hash) VALUES
('admin', '$2y$10$bTy7M.Dl0burv9UVvUeFZOGRjVYSj3m3Th0Yzkz.A4TuZbotWRhWu');
