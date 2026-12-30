//Adriana
CREATE DATABASE IF NOT EXISTS calmcampus_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE calmcampus_db;

-- Keep the existing users table created by the team's registration module.
-- The booking table references the same user_id used by login.php and journal_api.php.
CREATE TABLE IF NOT EXISTS counselling_bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  counsellor_name VARCHAR(100) NOT NULL,
  session_date DATE NOT NULL,
  session_time TIME NOT NULL,
  session_mode ENUM('In person','Video call') NOT NULL DEFAULT 'In person',
  reason VARCHAR(1000) NULL,
  status ENUM('Pending','Confirmed','Cancelled','Completed') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_booking_user_date (user_id, session_date)
) ENGINE=InnoDB;

-- Optional: create the daily journal table if the group has not created it yet.
CREATE TABLE IF NOT EXISTS daily_journals (
  journal_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  entry_date DATE NOT NULL,
  mood ENUM('Calm','Happy','Stressed','Anxious','Tired') NOT NULL,
  energy_level TINYINT NOT NULL,
  content TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_journal_user_date (user_id, entry_date)
) ENGINE=InnoDB;

-- Student accounts used by login.php, register.php and journal_api.php.
-- If the team already has a users table, keep its existing table and verify
-- that it contains these compatible columns instead of importing a duplicate.
CREATE TABLE IF NOT EXISTS users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  matric_no VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
