
-- ==========================================
-- CREATE STOREFLOW DATABASE
-- ==========================================

CREATE DATABASE storeflow_db;

-- Select the database
USE storeflow_db;


-- ==========================================
-- CREATE USERS TABLE
-- Stores user account and business information
-- ==========================================

CREATE TABLE users (

    -- Unique identifier for each user
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- User personal information
    first_
-- ==========================================
-- CREATE STOREFLOW DATABASE
-- ==========================================

CREATE DATABASE storeflow_db;

-- Select the database
USE storeflow_db;


-- ==========================================
-- CREATE USERS TABLE
-- Stores user account and business information
-- ==========================================

CREATE TABLE users (

    -- Unique identifier for each user
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- User personal information
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,

    -- Login information
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,

    -- Business information
    business_name VARCHAR(150) NOT NULL,
    business_type VARCHAR(100) NOT NULL,

    -- Records acceptance of the terms and privacy policy
    terms_accepted_at DATETIME NOT NULL,

    -- Account creation and modification timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,

    -- Login information
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,

    -- Business information
    business_name VARCHAR(150) NOT NULL,
    business_type VARCHAR(100) NOT NULL,

    -- Records acceptance of the terms and privacy policy
    terms_accepted_at DATETIME NOT NULL,

    -- Account creation and modification timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;
