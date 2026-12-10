-- Personal Budget & Expense Tracker - database script (MySQL / MariaDB)
-- Import in phpMyAdmin: Import tab -> choose this file -> Go

CREATE DATABASE IF NOT EXISTS budget_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE budget_tracker;

DROP TABLE IF EXISTS expenses;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100)  NOT NULL,
    email         VARCHAR(150)  NOT NULL UNIQUE,
    password_hash VARCHAR(255)  NOT NULL,
    created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE expenses (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT            NOT NULL,
    title         VARCHAR(100)   NOT NULL,
    amount        DECIMAL(10,2)  NOT NULL,
    category      VARCHAR(30)    NOT NULL,
    expense_date  DATE           NOT NULL,
    note          VARCHAR(255)   NULL,
    created_at    TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_expense_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_date (user_id, expense_date)
) ENGINE=InnoDB;

-- Demo account: demo@example.com / Demo@1234
INSERT INTO users (name, email, password_hash) VALUES
('Demo User', 'demo@example.com', '$2y$10$floipGPOHIgmqHCcgUWt0O87xxS1xYR0StXLsBS3dbPEl0..7ZNTG');

INSERT INTO expenses (user_id, title, amount, category, expense_date, note) VALUES
(1, 'Groceries', 245.50, 'Food',          CURDATE() - INTERVAL 1 DAY,  'Weekly shopping'),
(1, 'Fuel',      90.00,  'Transport',     CURDATE() - INTERVAL 2 DAY,  NULL),
(1, 'Mobile bill', 115.00, 'Bills',       CURDATE() - INTERVAL 5 DAY,  'Monthly plan'),
(1, 'Textbook',  160.00, 'Education',     CURDATE() - INTERVAL 9 DAY,  'SENG 362 reference'),
(1, 'Pharmacy',  42.75,  'Health',        CURDATE() - INTERVAL 12 DAY, NULL),
(1, 'Cinema',    65.00,  'Entertainment', CURDATE() - INTERVAL 20 DAY, 'Weekend'),
(1, 'Restaurant', 130.00, 'Food',         CURDATE() - INTERVAL 35 DAY, NULL);
