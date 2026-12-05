-- ============================================================
-- Run this in phpMyAdmin → SQL tab
-- OR import this file directly
-- ============================================================

CREATE DATABASE IF NOT EXISTS embs
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE embs;

-- Admin credentials table
CREATE TABLE IF NOT EXISTS admin_credentials (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin (password: admin@123)
INSERT IGNORE INTO admin_credentials (username, password) VALUES ('admin', 'admin@123');

-- Employees table
CREATE TABLE IF NOT EXISTS employees (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(150) NOT NULL UNIQUE,
    default_wage DECIMAL(10,2) NOT NULL DEFAULT 0,
    password     VARCHAR(100) NOT NULL DEFAULT 'emp123',
    enabled      TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Machines table
CREATE TABLE IF NOT EXISTS machines (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    machine_no  VARCHAR(100) NOT NULL,
    description VARCHAR(255),
    enabled     TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Daily entries table
CREATE TABLE IF NOT EXISTS daily_entries (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    entry_date       DATE NOT NULL,
    employee_id      INT NOT NULL,
    employee_name    VARCHAR(150) NOT NULL,
    attendance       TINYINT(1) NOT NULL DEFAULT 0,
    machine_id       INT DEFAULT NULL,
    machine_no       VARCHAR(100) DEFAULT NULL,
    machine_workhour INT NOT NULL DEFAULT 0,
    machine_expenses INT NOT NULL DEFAULT 0,
    emp_wage         INT NOT NULL DEFAULT 0,
    description      TEXT,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Customers table
CREATE TABLE IF NOT EXISTS customers (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    customer_date  DATE NOT NULL,
    name           VARCHAR(150) NOT NULL,
    phone_no       VARCHAR(15) DEFAULT NULL,
    work_day       DECIMAL(10,2) NOT NULL DEFAULT 0,
    payment_method VARCHAR(50) DEFAULT NULL,
    amount         DECIMAL(10,2) NOT NULL DEFAULT 0,
    discount       DECIMAL(10,2) NOT NULL DEFAULT 0,
    total_amount   DECIMAL(10,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
