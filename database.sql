-- ============================================================
-- NeoFitness Database Setup
-- phpMyAdmin mein New Query mein paste karke RUN karein
-- ============================================================

CREATE DATABASE IF NOT EXISTS neofit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE neofit;

-- USERS TABLE
CREATE TABLE IF NOT EXISTS users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  age        INT DEFAULT NULL,
  weight     DECIMAL(5,2) DEFAULT NULL,
  height     DECIMAL(5,2) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- WORKOUTS TABLE
CREATE TABLE IF NOT EXISTS workouts (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  type         VARCHAR(100) NOT NULL,
  duration     INT NOT NULL,
  calories     INT NOT NULL,
  status       ENUM('done','pending','new') DEFAULT 'new',
  workout_date DATE NOT NULL DEFAULT (CURDATE()),
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- GOALS TABLE  (current_val — "current" reserved word se bachne ke liye)
CREATE TABLE IF NOT EXISTS goals (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  title       VARCHAR(200) NOT NULL,
  target      DECIMAL(10,2) NOT NULL,
  current_val DECIMAL(10,2) DEFAULT 0,
  unit        VARCHAR(50) DEFAULT '',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- NUTRITION TABLE
CREATE TABLE IF NOT EXISTS nutrition (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  protein    DECIMAL(6,2) DEFAULT 0,
  carbs      DECIMAL(6,2) DEFAULT 0,
  fat        DECIMAL(6,2) DEFAULT 0,
  water_cups INT DEFAULT 0,
  log_date   DATE NOT NULL DEFAULT (CURDATE()),
  UNIQUE KEY unique_user_date (user_id, log_date),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
