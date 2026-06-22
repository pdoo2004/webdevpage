-- The Mystery Corner — Lab 5a database design
-- Run this against MySQL to create the database/table used by create_account.php

CREATE DATABASE IF NOT EXISTS mystery_corner
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mystery_corner;

CREATE TABLE IF NOT EXISTS users (
    user_id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name     VARCHAR(50)  NOT NULL,
    last_name      VARCHAR(50)  NOT NULL,
    email          VARCHAR(100) NOT NULL,
    phone          VARCHAR(20)  NOT NULL,
    address        TEXT         NOT NULL,
    birthdate      DATE         NOT NULL,
    password_hash  VARCHAR(255) NOT NULL,
    created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- After testing create_account.php and inserting some accounts through the
-- form, re-export this file with data using:
--   mysqldump -u <user> -p mystery_corner > lab_5/database/schema.sql
-- so the grader's import includes the rows you created.
