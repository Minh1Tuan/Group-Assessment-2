-- File:        users.sql
-- Project:     COS10026 Assessment 2 – Applied Web Project Part 2
-- Author:      Tran Dang Le Quan (106215761)
-- Description: users table for the manager login, with the marker account (admin / admin) and the group members stored as bcrypt hashes.

CREATE TABLE IF NOT EXISTS users (
  user_id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username        VARCHAR(50)  NOT NULL UNIQUE,
  password_hash   VARCHAR(255) NOT NULL,
  failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  locked_until    DATETIME NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO users (username, password_hash) VALUES
('admin', '$2y$10$BrSfHOBxCiuVQ.PY38KYP.AkSlfCTFsbWWNcFcz1uO.l.ARWTtHjK'),
('quan', '$2y$10$A8gxuBuA3E8IZ4W69/ne3.eQ44HKQUbXGkaaiQrlbZwirLbY9lqy2'),
('tuan', '$2y$10$KLxclxPjMQjzxVGJv2qhUuUfNqhILYFQFQz3USs.O2GaaFMctcvgi'),
('nhan', '$2y$10$HjLVy7x..EPiG8orRYysW.7IHHuzehrQxuG3DNiWzL54UikJIU6s6'),
('kiet', '$2y$10$u0CHcZlBICPUrTH7LT3f/.PECtt2qf1eqMdLTyajfT48vG6EaTjYe');
