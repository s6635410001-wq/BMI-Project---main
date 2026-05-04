CREATE DATABASE IF NOT EXISTS bmi_project
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bmi_project;

-- Recreate tables cleanly (fixes broken engine metadata issues)
DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS password_history;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS foods;
DROP TABLE IF EXISTS bmi_records;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(30) NOT NULL UNIQUE,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  reset_token VARCHAR(255) NULL,
  reset_expires DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_role (role),
  INDEX idx_reset_token (reset_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE bmi_records (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  birth_year INT NOT NULL,
  birth_month INT NOT NULL,
  birth_day INT NOT NULL,
  age INT NOT NULL,
  gender VARCHAR(20) NOT NULL,
  height_cm DECIMAL(6,2) NOT NULL,
  weight_kg DECIMAL(6,2) NOT NULL,
  activity_level VARCHAR(50) NOT NULL,
  activity_factor DECIMAL(4,2) NOT NULL DEFAULT 1.20,
  goal VARCHAR(50) NOT NULL,
  bmi DECIMAL(6,2) NOT NULL,
  bmi_status VARCHAR(50) NOT NULL,
  bmr DECIMAL(8,2) NOT NULL,
  tdee DECIMAL(8,2) NOT NULL,
  daily_goal_kcal DECIMAL(8,2) NOT NULL,
  protein_g DECIMAL(8,2) NOT NULL,
  carbs_g DECIMAL(8,2) NOT NULL,
  fat_g DECIMAL(8,2) NOT NULL,
  health_score INT NOT NULL DEFAULT 0,
  calculated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_bmi_user (user_id),
  INDEX idx_bmi_calc_at (calculated_at),
  CONSTRAINT fk_bmi_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE foods (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  name VARCHAR(190) NOT NULL,
  serving_size DECIMAL(8,2) NOT NULL,
  calories DECIMAL(8,2) NOT NULL DEFAULT 0,
  protein DECIMAL(8,2) NOT NULL DEFAULT 0,
  carbs DECIMAL(8,2) NOT NULL DEFAULT 0,
  fat DECIMAL(8,2) NOT NULL DEFAULT 0,
  fiber DECIMAL(8,2) NULL,
  notes TEXT NULL,
  category VARCHAR(50) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_foods_user_id (user_id),
  INDEX idx_foods_created_at (created_at),
  CONSTRAINT fk_foods_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(30) NULL,
  subject VARCHAR(255) NOT NULL,
  message TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_contact_user_id (user_id),
  INDEX idx_contact_created_at (created_at),
  CONSTRAINT fk_contact_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE password_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  email VARCHAR(190) NOT NULL,
  old_password VARCHAR(255) NOT NULL,
  new_password VARCHAR(255) NOT NULL,
  change_type VARCHAR(30) NOT NULL DEFAULT 'reset',
  changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_password_history_user (user_id),
  INDEX idx_password_history_changed_at (changed_at),
  CONSTRAINT fk_password_history_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE audit_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  actor_user_id INT NULL,
  actor_role VARCHAR(20) NULL,
  target_user_id INT NULL,
  action VARCHAR(64) NOT NULL,
  entity VARCHAR(64) NULL,
  entity_id INT NULL,
  details TEXT NULL,
  ip VARCHAR(64) NULL,
  user_agent VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_target_user (target_user_id, created_at),
  INDEX idx_actor_user (actor_user_id, created_at),
  INDEX idx_action (action, created_at),
  CONSTRAINT fk_audit_actor FOREIGN KEY (actor_user_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_audit_target FOREIGN KEY (target_user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
