-- ============================================================================
-- CampusFind — A Campus Lost & Found Website
-- Phase 1: Complete Database Schema & Sample Data
-- Database: campusfind_db (MySQL / MariaDB with InnoDB)
-- ============================================================================

-- 1. Create the database if it does not already exist
CREATE DATABASE IF NOT EXISTS campusfind_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Select the database so all tables are created inside it
USE campusfind_db;

-- Drop tables in reverse order of dependencies (useful if re-importing)
DROP TABLE IF EXISTS reports;
DROP TABLE IF EXISTS claims;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS users;

-- ============================================================================
-- 2. USERS TABLE
-- Stores both Student accounts and Administrator accounts.
-- A single student account can act as both Item Owner and Item Finder.
-- ============================================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') NOT NULL DEFAULT 'student',
    status ENUM('active', 'deactivated') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Indexes for faster filtering by role and account status
    INDEX idx_users_role (role),
    INDEX idx_users_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. ITEMS TABLE
-- Stores both Lost item reports and Found item reports.
-- report_type distinguishes 'lost' vs 'found'.
-- status tracks approval and recovery: 'pending', 'active', 'resolved', 'rejected'.
-- ============================================================================
CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    item_name VARCHAR(150) NOT NULL,
    category ENUM(
        'Electronics',
        'Wallets and money',
        'ID cards and documents',
        'Books and stationery',
        'Bags',
        'Keys',
        'Clothing',
        'Other'
    ) NOT NULL,
    description TEXT NOT NULL,
    report_type ENUM('lost', 'found') NOT NULL,
    location VARCHAR(150) NOT NULL,
    item_date DATE NOT NULL,
    image VARCHAR(255) NOT NULL DEFAULT 'assets/images/placeholder.png',
    contact_preference VARCHAR(150) NOT NULL,
    status ENUM('pending', 'active', 'resolved', 'rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Foreign key linking each item report to the user who created it
    CONSTRAINT fk_items_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE,

    -- Indexes for frequently searched and filtered columns
    INDEX idx_items_user_id (user_id),
    INDEX idx_items_report_type (report_type),
    INDEX idx_items_category (category),
    INDEX idx_items_location (location),
    INDEX idx_items_item_date (item_date),
    INDEX idx_items_status (status),
    INDEX idx_items_name (item_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. CLAIMS TABLE
-- Stores claims submitted by students for found items.
-- status tracks: 'pending', 'accepted', 'rejected', 'completed'.
-- ============================================================================
CREATE TABLE claims (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_id INT NOT NULL,
    claimant_id INT NOT NULL,
    message TEXT NOT NULL,
    identifying_detail VARCHAR(255) NOT NULL,
    contact_info VARCHAR(150) NOT NULL,
    status ENUM('pending', 'accepted', 'rejected', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Foreign keys linking each claim to the found item and the claiming student
    CONSTRAINT fk_claims_item
        FOREIGN KEY (item_id) REFERENCES items(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_claims_claimant
        FOREIGN KEY (claimant_id) REFERENCES users(id)
        ON DELETE CASCADE,

    -- Indexes for faster lookups
    INDEX idx_claims_item_id (item_id),
    INDEX idx_claims_claimant_id (claimant_id),
    INDEX idx_claims_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 5. REPORTS TABLE
-- Stores user-submitted content/abuse reports for suspicious or fake listings
-- so the administrator can review them.
-- ============================================================================
CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_id INT NOT NULL,
    item_id INT NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('pending', 'reviewed', 'dismissed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Foreign keys linking to the reporting user and the flagged item
    CONSTRAINT fk_reports_reporter
        FOREIGN KEY (reporter_id) REFERENCES users(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_reports_item
        FOREIGN KEY (item_id) REFERENCES items(id)
        ON DELETE CASCADE,

    -- Indexes for admin review filtering
    INDEX idx_reports_reporter_id (reporter_id),
    INDEX idx_reports_item_id (item_id),
    INDEX idx_reports_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 6. SAMPLE DATA
-- Passwords are hashed using PHP password_hash(..., PASSWORD_DEFAULT):
--   Admin password   : admin123
--   Student password : student123
-- ============================================================================

INSERT INTO users (id, full_name, student_id, email, password, role, status) VALUES
(1, 'CampusFind Admin', 'ADMIN-001', 'admin@campusfind.edu', '$2y$10$A0zYwS3tCzDJ5T6lwWrG5eUrLRbnoMKateL3T7hvmcIjKZbzGQ3Si', 'admin', 'active'),
(2, 'Rahim Ahmed', '22-46101-1', 'rahim@student.edu', '$2y$10$2VpwKcmmmuXF3wW8dVYTEuYNYPUr7Jfa7kCGlthEY1Dvkzxbn7KyO', 'student', 'active'),
(3, 'Ahmed Karim', '22-46215-2', 'karim@student.edu', '$2y$10$2VpwKcmmmuXF3wW8dVYTEuYNYPUr7Jfa7kCGlthEY1Dvkzxbn7KyO', 'student', 'active'),
(4, 'Hasan Mahmud', '23-50112-1', 'hasan@student.edu', '$2y$10$2VpwKcmmmuXF3wW8dVYTEuYNYPUr7Jfa7kCGlthEY1Dvkzxbn7KyO', 'student', 'active'),
(5, 'Nusrat Jahan', '23-50445-3', 'nusrat@student.edu', '$2y$10$2VpwKcmmmuXF3wW8dVYTEuYNYPUr7Jfa7kCGlthEY1Dvkzxbn7KyO', 'student', 'active');

INSERT INTO items (id, user_id, item_name, category, description, report_type, location, item_date, image, contact_preference, status) VALUES
(1, 2, 'Black Leather Wallet', 'Wallets and money', 'Lost a slim black leather bi-fold wallet near the 2nd floor study tables.', 'lost', 'University Library', '2026-11-22', 'assets/images/placeholder.png', 'Campus Email: rahim@student.edu', 'active'),
(2, 2, 'Wireless Earbuds', 'Electronics', 'White wireless earbuds inside a charging case left on a table near the counter.', 'lost', 'Cafeteria', '2026-11-19', 'assets/images/placeholder.png', 'Phone: 01711-000111', 'resolved'),
(3, 2, 'Blue Backpack', 'Bags', 'Medium-sized navy blue backpack containing two notebooks and a pencil case.', 'lost', 'Main Building', '2026-11-17', 'assets/images/placeholder.png', 'Meet at Student Center', 'active'),
(4, 3, 'Black Leather Wallet', 'Wallets and money', 'Found a black leather wallet on a desk in the quiet reading section.', 'found', 'University Library', '2026-11-22', 'assets/images/placeholder.png', 'Campus Email: karim@student.edu', 'active'),
(5, 4, 'Silver Smartwatch', 'Electronics', 'Found a silver smartwatch with a dark grey strap next to PC-14.', 'found', 'Computer Lab', '2026-11-21', 'assets/images/placeholder.png', 'Campus Email: hasan@student.edu', 'active'),
(6, 5, 'Blue Water Bottle', 'Other', 'Insulated blue steel water bottle found near the cafeteria seating area.', 'found', 'Cafeteria', '2026-11-20', 'assets/images/placeholder.png', 'Campus Email: nusrat@student.edu', 'active'),
(7, 4, 'Wireless Earbuds', 'Electronics', 'Found white wireless earbuds near the cafeteria exit.', 'found', 'Cafeteria', '2026-11-18', 'assets/images/placeholder.png', 'Campus Email: hasan@student.edu', 'resolved'),
(8, 5, 'Student ID Card', 'ID cards and documents', 'Found a student ID card near the ground floor notice board.', 'found', 'Science Annex', '2026-11-23', 'assets/images/placeholder.png', 'Campus Email: nusrat@student.edu', 'pending');

INSERT INTO claims (id, item_id, claimant_id, message, identifying_detail, contact_info, status) VALUES
(1, 4, 2, 'I lost my black leather wallet in the library around 2 PM.', 'Inside the left card slot is a university library pass and a blue metro card.', 'rahim@student.edu | 01711-000111', 'pending'),
(2, 7, 2, 'These look like the wireless earbuds I misplaced at the cafeteria.', 'The charging case has a small scratch near the charging port.', 'rahim@student.edu | 01711-000111', 'completed');

INSERT INTO reports (id, reporter_id, item_id, reason, status) VALUES
(1, 3, 3, 'Please review listing details to confirm the exact room number in Main Building.', 'pending');
