CREATE DATABASE IF NOT EXISTS calmcampus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE calmcampus;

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

-- Goals and their check-ins used by addgoal.php, mygoals.php and goalcheckin.php.
CREATE TABLE IF NOT EXISTS goals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  goal_title VARCHAR(100) NOT NULL,
  category VARCHAR(20) NOT NULL,
  target VARCHAR(20) NOT NULL,
  frequency VARCHAR(20) NOT NULL,
  start_date DATE NOT NULL,
  target_date DATE DEFAULT NULL,
  why_matters VARCHAR(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS goal_checkins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  goal_id INT NOT NULL,
  checkin_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  what_u_did ENUM('Done','Partly done','Skipped') NOT NULL,
  minutes SMALLINT UNSIGNED NOT NULL,
  mood TINYINT UNSIGNED DEFAULT NULL,
  note VARCHAR(100) DEFAULT NULL,
  INDEX goal_checkins_goal_date (goal_id, checkin_date),
  CONSTRAINT goal_checkins_goal_fk FOREIGN KEY (goal_id)
    REFERENCES goals (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
