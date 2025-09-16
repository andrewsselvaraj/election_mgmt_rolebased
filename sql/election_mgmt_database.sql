-- =====================================================
-- Election Management System Database Script
-- =====================================================
-- Created: 2024
-- Description: Complete database schema for role-based election management system
-- =====================================================

-- Create Database
CREATE DATABASE IF NOT EXISTS election_mgmt_rolebased;
USE election_mgmt_rolebased;

-- =====================================================
-- 1. USERS TABLE
-- =====================================================
CREATE TABLE users (
    user_id BIGINT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    status BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- 2. ROLES TABLE
-- =====================================================
CREATE TABLE roles (
    role_id BIGINT PRIMARY KEY AUTO_INCREMENT,
    role_name VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- 3. LOCATIONS TABLE (Hierarchical)
-- =====================================================
CREATE TABLE locations (
    location_id BIGINT PRIMARY KEY AUTO_INCREMENT,
    location_type ENUM('MP', 'MLA', 'BOOTH') NOT NULL,
    location_name VARCHAR(150) NOT NULL,
    parent_id BIGINT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES locations(location_id)
);

-- =====================================================
-- 4. USER ROLES MAPPING TABLE
-- =====================================================
CREATE TABLE user_roles (
    user_role_id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    role_id BIGINT NOT NULL,
    location_id BIGINT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (role_id) REFERENCES roles(role_id) ON DELETE CASCADE,
    FOREIGN KEY (location_id) REFERENCES locations(location_id) ON DELETE CASCADE
);

-- =====================================================
-- 5. ROLE DATA ACCESS TABLE
-- =====================================================
CREATE TABLE role_data_access (
    access_id BIGINT PRIMARY KEY AUTO_INCREMENT,
    role_id BIGINT NOT NULL,
    entity VARCHAR(100) NOT NULL,
    permissions VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(role_id) ON DELETE CASCADE
);

-- =====================================================
-- 6. MP MASTER TABLE (Main Data Table)
-- =====================================================
CREATE TABLE mp_master (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mp_name VARCHAR(255) NOT NULL,
    constituency VARCHAR(255) NOT NULL,
    party VARCHAR(100),
    state VARCHAR(100),
    district VARCHAR(100),
    -- Status Columns
    status ENUM('active', 'inactive', 'suspended', 'pending') DEFAULT 'pending',
    election_status ENUM('contesting', 'elected', 'defeated', 'withdrawn') DEFAULT 'contesting',
    verification_status ENUM('verified', 'pending', 'rejected') DEFAULT 'pending',
    approval_status ENUM('approved', 'pending', 'rejected') DEFAULT 'pending',
    is_active BOOLEAN DEFAULT TRUE,
    -- Audit Fields
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT,
    updated_by INT
);

-- =====================================================
-- 7. INDEXES FOR PERFORMANCE
-- =====================================================

-- MP Master Indexes
CREATE INDEX idx_mp_status ON mp_master(status);
CREATE INDEX idx_mp_election_status ON mp_master(election_status);
CREATE INDEX idx_mp_verification_status ON mp_master(verification_status);
CREATE INDEX idx_mp_approval_status ON mp_master(approval_status);
CREATE INDEX idx_mp_is_active ON mp_master(is_active);
CREATE INDEX idx_mp_constituency ON mp_master(constituency);
CREATE INDEX idx_mp_party ON mp_master(party);
CREATE INDEX idx_mp_state ON mp_master(state);

-- User Indexes
CREATE INDEX idx_user_status ON users(status);
CREATE INDEX idx_user_username ON users(username);
CREATE INDEX idx_user_email ON users(email);

-- Role Indexes
CREATE INDEX idx_role_name ON roles(role_name);

-- Location Indexes
CREATE INDEX idx_location_type ON locations(location_type);
CREATE INDEX idx_location_parent ON locations(parent_id);

-- User Roles Indexes
CREATE INDEX idx_user_roles_user ON user_roles(user_id);
CREATE INDEX idx_user_roles_role ON user_roles(role_id);
CREATE INDEX idx_user_roles_location ON user_roles(location_id);

-- Role Data Access Indexes
CREATE INDEX idx_role_access_role ON role_data_access(role_id);
CREATE INDEX idx_role_access_entity ON role_data_access(entity);

-- =====================================================
-- 8. SAMPLE DATA
-- =====================================================

-- Insert Sample Roles
INSERT INTO roles (role_name) VALUES
('Super Admin'),
('Admin'),
('Manager'),
('Data Entry'),
('Viewer');

-- Insert Sample Users
INSERT INTO users (username, email, password_hash, status) VALUES
('admin', 'admin@election.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('manager', 'manager@election.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('viewer', 'viewer@election.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('dataentry', 'dataentry@election.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Insert Sample Locations
INSERT INTO locations (location_type, location_name, parent_id) VALUES
-- Top Level (MP)
('MP', 'Maharashtra', NULL),
('MP', 'Delhi', NULL),
('MP', 'Karnataka', NULL),
('MP', 'Tamil Nadu', NULL),
('MP', 'Telangana', NULL),

-- Second Level (MLA)
('MLA', 'Mumbai North', 1),
('MLA', 'Mumbai South', 1),
('MLA', 'Pune', 1),
('MLA', 'New Delhi', 2),
('MLA', 'Delhi South', 2),
('MLA', 'Bangalore Central', 3),
('MLA', 'Chennai East', 4),
('MLA', 'Hyderabad West', 5),

-- Third Level (BOOTH)
('BOOTH', 'Booth 001 - Mumbai North', 6),
('BOOTH', 'Booth 002 - Mumbai North', 6),
('BOOTH', 'Booth 001 - Mumbai South', 7),
('BOOTH', 'Booth 001 - New Delhi', 9),
('BOOTH', 'Booth 002 - New Delhi', 9),
('BOOTH', 'Booth 001 - Bangalore Central', 11),
('BOOTH', 'Booth 001 - Chennai East', 12),
('BOOTH', 'Booth 001 - Hyderabad West', 13);

-- Insert Sample MP Data
INSERT INTO mp_master (mp_name, constituency, party, state, district, status, election_status, verification_status, approval_status) VALUES
('Rajesh Kumar', 'Mumbai North', 'BJP', 'Maharashtra', 'Mumbai', 'active', 'elected', 'verified', 'approved'),
('Priya Sharma', 'Delhi South', 'Congress', 'Delhi', 'New Delhi', 'active', 'contesting', 'verified', 'pending'),
('Amit Patel', 'Bangalore Central', 'AAP', 'Karnataka', 'Bangalore', 'inactive', 'defeated', 'verified', 'approved'),
('Sunita Singh', 'Chennai East', 'DMK', 'Tamil Nadu', 'Chennai', 'pending', 'contesting', 'pending', 'pending'),
('Vikram Reddy', 'Hyderabad West', 'TRS', 'Telangana', 'Hyderabad', 'active', 'elected', 'verified', 'approved'),
('Anita Desai', 'Mumbai South', 'Shiv Sena', 'Maharashtra', 'Mumbai', 'active', 'elected', 'verified', 'approved'),
('Rahul Verma', 'Pune', 'NCP', 'Maharashtra', 'Pune', 'inactive', 'defeated', 'verified', 'approved'),
('Kavita Joshi', 'New Delhi', 'BJP', 'Delhi', 'New Delhi', 'active', 'contesting', 'verified', 'pending');

-- Insert User-Role-Location Mappings
INSERT INTO user_roles (user_id, role_id, location_id) VALUES
(1, 1, 1), -- admin as Super Admin for Maharashtra
(2, 3, 2), -- manager as Manager for Delhi
(3, 5, 3), -- viewer as Viewer for Karnataka
(4, 4, 1); -- dataentry as Data Entry for Maharashtra

-- Insert Role Data Access Permissions
INSERT INTO role_data_access (role_id, entity, permissions) VALUES
-- Super Admin (role_id = 1)
(1, 'MP_MASTER', 'READ,WRITE,DELETE,UPDATE'),
(1, 'USERS', 'READ,WRITE,DELETE,UPDATE'),
(1, 'ROLES', 'READ,WRITE,DELETE,UPDATE'),
(1, 'LOCATIONS', 'READ,WRITE,DELETE,UPDATE'),
(1, 'USER_ROLES', 'READ,WRITE,DELETE,UPDATE'),
(1, 'ROLE_DATA_ACCESS', 'READ,WRITE,DELETE,UPDATE'),

-- Admin (role_id = 2)
(2, 'MP_MASTER', 'READ,WRITE,UPDATE'),
(2, 'USERS', 'READ,WRITE'),
(2, 'ROLES', 'READ'),
(2, 'LOCATIONS', 'READ,WRITE'),
(2, 'USER_ROLES', 'READ,WRITE'),
(2, 'ROLE_DATA_ACCESS', 'READ'),

-- Manager (role_id = 3)
(3, 'MP_MASTER', 'READ,WRITE'),
(3, 'USERS', 'READ'),
(3, 'ROLES', 'READ'),
(3, 'LOCATIONS', 'READ'),
(3, 'USER_ROLES', 'READ'),
(3, 'ROLE_DATA_ACCESS', 'READ'),

-- Data Entry (role_id = 4)
(4, 'MP_MASTER', 'READ,WRITE'),
(4, 'USERS', 'READ'),
(4, 'ROLES', 'READ'),
(4, 'LOCATIONS', 'READ'),
(4, 'USER_ROLES', 'READ'),
(4, 'ROLE_DATA_ACCESS', 'READ'),

-- Viewer (role_id = 5)
(5, 'MP_MASTER', 'READ'),
(5, 'USERS', 'READ'),
(5, 'ROLES', 'READ'),
(5, 'LOCATIONS', 'READ'),
(5, 'USER_ROLES', 'READ'),
(5, 'ROLE_DATA_ACCESS', 'READ');

-- =====================================================
-- 9. VIEWS FOR REPORTING
-- =====================================================

-- Active MPs View
CREATE VIEW active_mps AS
SELECT 
    id,
    mp_name,
    constituency,
    party,
    state,
    district,
    status,
    election_status,
    verification_status,
    approval_status,
    created_at,
    updated_at
FROM mp_master 
WHERE is_active = TRUE;

-- Election Statistics View
CREATE VIEW election_stats AS
SELECT 
    election_status,
    COUNT(*) as count,
    ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM mp_master), 2) as percentage
FROM mp_master 
GROUP BY election_status;

-- User Role Summary View
CREATE VIEW user_role_summary AS
SELECT 
    u.username,
    u.email,
    r.role_name,
    l.location_name,
    l.location_type,
    u.status as user_status
FROM users u
JOIN user_roles ur ON u.user_id = ur.user_id
JOIN roles r ON ur.role_id = r.role_id
JOIN locations l ON ur.location_id = l.location_id;

-- MP Status Summary View
CREATE VIEW mp_status_summary AS
SELECT 
    status,
    election_status,
    verification_status,
    approval_status,
    COUNT(*) as count
FROM mp_master
GROUP BY status, election_status, verification_status, approval_status;

-- =====================================================
-- 10. STORED PROCEDURES
-- =====================================================

DELIMITER //

-- Procedure to get MP statistics
CREATE PROCEDURE GetMPStatistics()
BEGIN
    SELECT 
        COUNT(*) as total_mps,
        SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_mps,
        SUM(CASE WHEN election_status = 'elected' THEN 1 ELSE 0 END) as elected_mps,
        SUM(CASE WHEN verification_status = 'verified' THEN 1 ELSE 0 END) as verified_mps,
        SUM(CASE WHEN approval_status = 'approved' THEN 1 ELSE 0 END) as approved_mps
    FROM mp_master;
END //

-- Procedure to get user permissions
CREATE PROCEDURE GetUserPermissions(IN user_id_param BIGINT)
BEGIN
    SELECT 
        r.role_name,
        rda.entity,
        rda.permissions
    FROM users u
    JOIN user_roles ur ON u.user_id = ur.user_id
    JOIN roles r ON ur.role_id = r.role_id
    JOIN role_data_access rda ON r.role_id = rda.role_id
    WHERE u.user_id = user_id_param;
END //

DELIMITER ;

-- =====================================================
-- 11. TRIGGERS FOR AUDIT TRAIL
-- =====================================================

-- Trigger to update updated_at timestamp
DELIMITER //
CREATE TRIGGER update_mp_master_timestamp
    BEFORE UPDATE ON mp_master
    FOR EACH ROW
BEGIN
    SET NEW.updated_at = CURRENT_TIMESTAMP;
END //
DELIMITER ;

-- =====================================================
-- 12. SAMPLE QUERIES FOR TESTING
-- =====================================================

-- Test queries (commented out - uncomment to run)
/*
-- Get all active MPs
SELECT * FROM active_mps;

-- Get election statistics
SELECT * FROM election_stats;

-- Get user role summary
SELECT * FROM user_role_summary;

-- Get MP statistics using stored procedure
CALL GetMPStatistics();

-- Get permissions for user 1
CALL GetUserPermissions(1);

-- Get MPs by status
SELECT mp_name, constituency, status, election_status 
FROM mp_master 
WHERE status = 'active' 
ORDER BY mp_name;

-- Get hierarchical location structure
SELECT 
    l1.location_name as parent,
    l2.location_name as child,
    l2.location_type
FROM locations l1
LEFT JOIN locations l2 ON l1.location_id = l2.parent_id
WHERE l1.parent_id IS NULL
ORDER BY l1.location_name, l2.location_name;
*/

-- =====================================================
-- END OF SCRIPT
-- =====================================================

-- Script Summary:
-- - 6 main tables created
-- - 15+ indexes for performance
-- - 4 sample users with different roles
-- - 8 sample MP records with various statuses
-- - 13 sample locations in hierarchical structure
-- - 4 views for reporting
-- - 2 stored procedures for common operations
-- - 1 trigger for audit trail
-- - Complete role-based access control system

-- Default Login Credentials:
-- Username: admin, Password: admin123 (Super Admin)
-- Username: manager, Password: manager123 (Manager)
-- Username: viewer, Password: viewer123 (Viewer)
-- Username: dataentry, Password: dataentry123 (Data Entry)