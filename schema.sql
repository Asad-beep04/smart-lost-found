-- Smart Lost & Found — MySQL schema
-- Import this file into an EMPTY database (phpMyAdmin > Import, or: mysql -u USER -p DBNAME < schema.sql)

CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  uid           VARCHAR(20)  NOT NULL,                 -- university ID, e.g. 231ADB295
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,                 -- bcrypt from password_hash()
  role          ENUM('student','staff','admin') NOT NULL DEFAULT 'student',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE items (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT NOT NULL,                          -- who reported it
  type          ENUM('lost','found') NOT NULL,
  title         VARCHAR(100) NOT NULL,
  description   TEXT NULL,
  category      VARCHAR(50)  NOT NULL,
  building      VARCHAR(10)  NOT NULL,                 -- key from config.php buildings
  item_date     DATE NOT NULL,                         -- day it was lost / found
  photo         VARCHAR(255) NULL,                     -- uploads/<random>.jpg
  hidden_detail VARCHAR(255) NULL,                     -- private: only owner + admin see it
  status        ENUM('open','matched','returned') NOT NULL DEFAULT 'open',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_items_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_match (category, building, type, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE claims (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  item_id       INT NOT NULL,
  claimant_id   INT NOT NULL,
  secret_answer VARCHAR(500) NOT NULL,                 -- what the claimant says only the owner knows
  status        ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_claims_item FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
  CONSTRAINT fk_claims_user FOREIGN KEY (claimant_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE logs (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  item_id       INT NOT NULL,
  admin_id      INT NOT NULL,                          -- admin who made the decision
  action        VARCHAR(30)  NOT NULL,                 -- 'handover' or 'rejected'
  details       VARCHAR(255) NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_logs_item  FOREIGN KEY (item_id)  REFERENCES items(id) ON DELETE CASCADE,
  CONSTRAINT fk_logs_admin FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- To make yourself admin: register on the website first, then run
--   UPDATE users SET role = 'admin' WHERE email = 'your@email.com';
-- and log out / log in again.
