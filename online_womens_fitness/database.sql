CREATE DATABASE IF NOT EXISTS womens_fitness CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE womens_fitness;

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('trainer','member') NOT NULL DEFAULT 'member',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE programs (
  program_id INT AUTO_INCREMENT PRIMARY KEY,
  trainer_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  duration_weeks INT NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_program_trainer FOREIGN KEY (trainer_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE enrolments (
  enrolment_id INT AUTO_INCREMENT PRIMARY KEY,
  program_id INT NOT NULL,
  user_id INT NOT NULL,
  enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  progress_pct TINYINT UNSIGNED NOT NULL DEFAULT 0,
  UNIQUE KEY unique_enrolment (program_id, user_id),
  CONSTRAINT fk_enrol_program FOREIGN KEY (program_id) REFERENCES programs(program_id) ON DELETE CASCADE,
  CONSTRAINT fk_enrol_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE workouts (
  workout_id INT AUTO_INCREMENT PRIMARY KEY,
  program_id INT NOT NULL,
  week_no INT NOT NULL,
  description TEXT NOT NULL,
  completed TINYINT(1) NOT NULL DEFAULT 0,
  CONSTRAINT fk_workout_program FOREIGN KEY (program_id) REFERENCES programs(program_id) ON DELETE CASCADE
);

-- Completion is recorded per member, rather than globally on the workout.
CREATE TABLE workout_logs (
  log_id INT AUTO_INCREMENT PRIMARY KEY,
  workout_id INT NOT NULL,
  user_id INT NOT NULL,
  completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_workout_user (workout_id, user_id),
  CONSTRAINT fk_log_workout FOREIGN KEY (workout_id) REFERENCES workouts(workout_id) ON DELETE CASCADE,
  CONSTRAINT fk_log_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Optional starter trainer account:
-- Register normally, then change that account's role to trainer:
-- UPDATE users SET role='trainer' WHERE email='trainer@example.com';
