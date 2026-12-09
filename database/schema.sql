-- GO SRILANKA database schema
-- Fresh install:  mysql -u root < database/schema.sql
-- (or import this file in phpMyAdmin)

CREATE DATABASE IF NOT EXISTS gsl_database
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gsl_database;

CREATE TABLE IF NOT EXISTS users (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username    VARCHAR(50)  NOT NULL UNIQUE,
  email       VARCHAR(255) NOT NULL UNIQUE,
  password    VARCHAR(255) NOT NULL,              -- password_hash() output
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id           INT UNSIGNED NULL,
  full_name         VARCHAR(100) NOT NULL,
  email             VARCHAR(255) NOT NULL,
  phone             VARCHAR(20)  NULL,
  destination       VARCHAR(50)  NOT NULL,
  adults            TINYINT UNSIGNED NOT NULL DEFAULT 1,
  children          TINYINT UNSIGNED NOT NULL DEFAULT 0,
  travel_date       DATE         NOT NULL,
  duration          SMALLINT UNSIGNED NOT NULL,
  special_requests  TEXT         NULL,
  created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_bookings_user (user_id),
  CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contacts (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name   VARCHAR(100) NOT NULL,
  email       VARCHAR(255) NOT NULL,
  subject     VARCHAR(150) NOT NULL,
  message     TEXT         NOT NULL,
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
