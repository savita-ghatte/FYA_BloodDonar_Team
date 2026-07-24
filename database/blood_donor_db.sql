-- ============================================
-- BLOOD DONOR FINDER - COMPLETE DATABASE
-- ============================================
-- Database Name: blood_donor_db
-- Created: 2026-07-24
-- For XAMPP: MySQL 8 / MariaDB 10.4
-- ============================================

-- ============================================
-- STEP 1: DROP EXISTING TABLES (if any)
-- ============================================
-- This removes old tables so we can start fresh

DROP TABLE IF EXISTS login_logs;
DROP TABLE IF EXISTS reports;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS camps;
DROP TABLE IF EXISTS donations;
DROP TABLE IF EXISTS blood_requests;
DROP TABLE IF EXISTS blood_inventory;
DROP TABLE IF EXISTS donors;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS cities;
DROP TABLE IF EXISTS blood_groups;

-- ============================================
-- STEP 2: CREATE TABLES
-- ============================================

-- ============================================
-- Table 1: blood_groups
-- Stores all blood types (A+, A-, B+, etc.)
-- ============================================
CREATE TABLE blood_groups (
    group_id INT AUTO_INCREMENT PRIMARY KEY,
    group_name VARCHAR(10) NOT NULL UNIQUE,
    description VARCHAR(100)
);

-- ============================================
-- Table 2: cities
-- Stores city names for location-based search
-- ============================================
CREATE TABLE cities (
    city_id INT AUTO_INCREMENT PRIMARY KEY,
    city_name VARCHAR(100) NOT NULL,
    state VARCHAR(100),
    country VARCHAR(100) DEFAULT 'India'
);

-- ============================================
-- Table 3: admins
-- Stores administrator accounts
-- ============================================
CREATE TABLE admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role ENUM('Super Admin', 'Manager', 'Staff') DEFAULT 'Staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Active', 'Inactive') DEFAULT 'Active'
);

-- ============================================
-- Table 4: users
-- Stores regular user accounts
-- ============================================
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT,
    city_id INT,
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    blood_group_id INT,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    FOREIGN KEY (city_id) REFERENCES cities(city_id) ON DELETE SET NULL,
    FOREIGN KEY (blood_group_id) REFERENCES blood_groups(group_id) ON DELETE SET NULL
);

-- ============================================
-- Table 5: donors
-- Stores blood donor information (MOST IMPORTANT!)
-- ============================================
CREATE TABLE donors (
    donor_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    blood_group_id INT NOT NULL,
    city_id INT NOT NULL,
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    weight DECIMAL(5,2),
    last_donation_date DATE,
    total_donations INT DEFAULT 0,
    availability ENUM('Available', 'Unavailable') DEFAULT 'Available',
    verified ENUM('Yes', 'No') DEFAULT 'No',
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (blood_group_id) REFERENCES blood_groups(group_id),
    FOREIGN KEY (city_id) REFERENCES cities(city_id)
);

-- ============================================
-- Table 6: blood_inventory
-- Tracks blood stock levels in the blood bank
-- ============================================
CREATE TABLE blood_inventory (
    inventory_id INT AUTO_INCREMENT PRIMARY KEY,
    blood_group_id INT NOT NULL,
    quantity INT DEFAULT 0,
    expiry_date DATE,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (blood_group_id) REFERENCES blood_groups(group_id)
);

-- ============================================
-- Table 7: blood_requests
-- Stores all blood requests from users
-- ============================================
CREATE TABLE blood_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    patient_name VARCHAR(100) NOT NULL,
    blood_group_id INT NOT NULL,
    city_id INT NOT NULL,
    quantity_needed INT DEFAULT 1,
    urgency ENUM('Low', 'Medium', 'High') DEFAULT 'Medium',
    hospital_name VARCHAR(200),
    contact_person VARCHAR(100),
    phone VARCHAR(20),
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    required_by DATE,
    status ENUM('Pending', 'Accepted', 'Rejected', 'Completed') DEFAULT 'Pending',
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (blood_group_id) REFERENCES blood_groups(group_id),
    FOREIGN KEY (city_id) REFERENCES cities(city_id)
);

-- ============================================
-- Table 8: donations
-- Records actual blood donations
-- ============================================
CREATE TABLE donations (
    donation_id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NOT NULL,
    request_id INT NULL,
    blood_group_id INT NOT NULL,
    quantity INT DEFAULT 1,
    donation_date DATE NOT NULL,
    location VARCHAR(200),
    collected_by VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES donors(donor_id),
    FOREIGN KEY (request_id) REFERENCES blood_requests(request_id) ON DELETE SET NULL,
    FOREIGN KEY (blood_group_id) REFERENCES blood_groups(group_id)
);

-- ============================================
-- Table 9: camps
-- Stores blood donation camp information
-- ============================================
CREATE TABLE camps (
    camp_id INT AUTO_INCREMENT PRIMARY KEY,
    camp_name VARCHAR(200) NOT NULL,
    organizer VARCHAR(100),
    location VARCHAR(200),
    city_id INT NOT NULL,
    start_date DATE,
    end_date DATE,
    contact_person VARCHAR(100),
    phone VARCHAR(20),
    status ENUM('Upcoming', 'Ongoing', 'Completed') DEFAULT 'Upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (city_id) REFERENCES cities(city_id)
);

-- ============================================
-- Table 10: notifications
-- Stores user notifications and alerts
-- ============================================
CREATE TABLE notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    donor_id INT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('Request', 'Donation', 'Camp', 'General') DEFAULT 'General',
    is_read ENUM('Read', 'Unread') DEFAULT 'Unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (donor_id) REFERENCES donors(donor_id) ON DELETE SET NULL
);

-- ============================================
-- Table 11: reports
-- Stores generated reports
-- ============================================
CREATE TABLE reports (
    report_id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    report_type ENUM('Donor', 'Request', 'Donation', 'Stock') NOT NULL,
    title VARCHAR(200) NOT NULL,
    date_range_from DATE,
    date_range_to DATE,
    report_data JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(admin_id)
);

-- ============================================
-- Table 12: login_logs
-- Tracks user login history for security
-- ============================================
CREATE TABLE login_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    user_type ENUM('Admin', 'User', 'Donor') NOT NULL,
    login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    user_agent TEXT
);

-- ============================================
-- STEP 3: INSERT SAMPLE DATA
-- ============================================

-- ============================================
-- 1. Add Blood Groups
-- ============================================
INSERT INTO blood_groups (group_name, description) VALUES
('A+', 'A Positive - Most common blood type'),
('A-', 'A Negative - Rare blood type'),
('B+', 'B Positive - Common blood type'),
('B-', 'B Negative - Rare blood type'),
('AB+', 'AB Positive - Universal recipient'),
('AB-', 'AB Negative - Rare universal recipient'),
('O+', 'O Positive - Most common donor'),
('O-', 'O Negative - Universal donor (can give to everyone)');

-- ============================================
-- 2. Add Cities
-- ============================================
INSERT INTO cities (city_name, state, country) VALUES
('Mumbai', 'Maharashtra', 'India'),
('Delhi', 'Delhi', 'India'),
('Bangalore', 'Karnataka', 'India'),
('Chennai', 'Tamil Nadu', 'India'),
('Hyderabad', 'Telangana', 'India'),
('Pune', 'Maharashtra', 'India'),
('Ahmedabad', 'Gujarat', 'India'),
('Kolkata', 'West Bengal', 'India');

-- ============================================
-- 3. Add Admin Account
-- Password: Admin@123
-- ============================================
INSERT INTO admins (username, email, password, full_name, phone, role, status) VALUES
('admin', 'admin@blooddonor.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Admin', '9876543210', 'Super Admin', 'Active');

-- ============================================
-- 4. Add User Accounts
-- Password for all users: Test@123
-- ============================================
INSERT INTO users (first_name, last_name, email, password, phone, address, city_id, date_of_birth, gender, blood_group_id, status) VALUES
('Rahul', 'Sharma', 'rahul@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543211', '123, MG Road, Mumbai', 1, '1990-05-15', 'Male', 7, 'Active'),
('Priya', 'Patel', 'priya@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543212', '456, Park Street, Delhi', 2, '1992-08-20', 'Female', 1, 'Active'),
('Amit', 'Singh', 'amit@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543213', '789, Brigade Road, Bangalore', 3, '1988-12-10', 'Male', 7, 'Active'),
('Sunita', 'Verma', 'sunita@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543220', '321, Lake View, Chennai', 4, '1993-03-25', 'Female', 3, 'Active'),
('Vikram', 'Reddy', 'vikram@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543221', '567, Cyber City, Hyderabad', 5, '1987-07-18', 'Male', 8, 'Active');

-- ============================================
-- 5. Add Donors
-- Password for all donors: Test@123
-- ============================================
INSERT INTO donors (user_id, first_name, last_name, email, phone, password, blood_group_id, city_id, date_of_birth, gender, weight, last_donation_date, total_donations, availability, verified, status) VALUES
(1, 'Rahul', 'Sharma', 'rahul@email.com', '9876543211', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 7, 1, '1990-05-15', 'Male', 72.5, '2026-06-01', 5, 'Available', 'Yes', 'Active'),
(2, 'Priya', 'Patel', 'priya@email.com', '9876543212', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 2, '1992-08-20', 'Female', 65.0, '2026-05-20', 3, 'Available', 'Yes', 'Active'),
(NULL, 'Suresh', 'Kumar', 'suresh@donor.com', '9876543214', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 3, '1985-03-25', 'Male', 80.0, '2026-04-15', 8, 'Available', 'Yes', 'Active'),
(NULL, 'Meena', 'Reddy', 'meena@donor.com', '9876543215', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 8, 4, '1995-07-12', 'Female', 58.0, '2026-03-10', 2, 'Available', 'Yes', 'Active'),
(NULL, 'Vikram', 'Joshi', 'vikram@donor.com', '9876543216', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 5, 5, '1980-11-30', 'Male', 75.0, '2026-02-28', 10, 'Unavailable', 'Yes', 'Active'),
(NULL, 'Anjali', 'Desai', 'anjali@donor.com', '9876543222', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4, 6, '1994-09-10', 'Female', 62.0, '2026-06-15', 4, 'Available', 'Yes', 'Active'),
(NULL, 'Ravi', 'Nair', 'ravi@donor.com', '9876543223', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 6, 7, '1989-12-01', 'Male', 78.0, '2026-05-01', 6, 'Available', 'Yes', 'Active'),
(NULL, 'Shweta', 'Goyal', 'shweta@donor.com', '9876543224', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 8, '1997-01-25', 'Female', 55.0, '2026-04-20', 1, 'Available', 'Yes', 'Active');

-- ============================================
-- 6. Add Blood Inventory
-- ============================================
INSERT INTO blood_inventory (blood_group_id, quantity, expiry_date) VALUES
(1, 50, '2026-12-31'),
(2, 20, '2026-11-30'),
(3, 45, '2026-12-31'),
(4, 15, '2026-10-31'),
(5, 10, '2026-09-30'),
(6, 5, '2026-08-31'),
(7, 80, '2026-12-31'),
(8, 30, '2026-12-31');

-- ============================================
-- 7. Add Blood Requests
-- ============================================
INSERT INTO blood_requests (user_id, patient_name, blood_group_id, city_id, quantity_needed, urgency, hospital_name, contact_person, phone, required_by, status, notes) VALUES
(1, 'Rajesh Kumar', 7, 1, 2, 'High', 'City Hospital, Mumbai', 'Dr. Gupta', '9876543217', '2026-07-25', 'Pending', 'Patient needs urgent blood for surgery'),
(2, 'Sunita Devi', 1, 2, 1, 'Medium', 'AIIMS Delhi', 'Dr. Sharma', '9876543218', '2026-07-30', 'Accepted', 'Regular blood transfusion required'),
(3, 'Anand Patel', 2, 3, 3, 'High', 'Apollo Hospital, Bangalore', 'Dr. Reddy', '9876543219', '2026-07-20', 'Pending', 'Emergency surgery scheduled'),
(4, 'Kavita Singh', 3, 4, 1, 'Low', 'Government Hospital, Chennai', 'Dr. Kumar', '9876543225', '2026-08-05', 'Pending', 'Scheduled surgery next week'),
(5, 'Ramesh Rao', 8, 5, 2, 'High', 'Medicover Hospital, Hyderabad', 'Dr. Rao', '9876543226', '2026-07-28', 'Accepted', 'ICU patient needs blood'),
(1, 'Deepak Sharma', 4, 6, 1, 'Medium', 'Ruby Hall, Pune', 'Dr. Joshi', '9876543227', '2026-08-10', 'Completed', 'Donor found successfully');

-- ============================================
-- 8. Add Donations
-- ============================================
INSERT INTO donations (donor_id, request_id, blood_group_id, quantity, donation_date, location, collected_by, notes) VALUES
(1, 1, 7, 2, '2026-07-10', 'City Hospital Blood Bank, Mumbai', 'Dr. Singh', 'Regular donation - saved 2 lives'),
(2, 2, 1, 1, '2026-07-12', 'AIIMS Blood Center, Delhi', 'Dr. Verma', 'First donation of the year'),
(3, NULL, 2, 1, '2026-07-15', 'Red Cross Camp, Bangalore', 'Dr. Reddy', 'Camp donation'),
(6, NULL, 4, 1, '2026-07-18', 'Pune Blood Bank', 'Dr. Desai', 'Regular donor - 4th donation'),
(7, 5, 6, 2, '2026-07-20', 'Medicover Hospital, Hyderabad', 'Dr. Nair', 'Urgent donation for ICU patient'),
(4, NULL, 8, 1, '2026-07-05', 'Chennai Blood Center', 'Dr. Kumar', 'Regular donor'),
(5, NULL, 5, 1, '2026-07-08', 'Hyderabad Blood Bank', 'Dr. Rao', 'Unavailable due to recent donation'),
(8, NULL, 3, 1, '2026-07-01', 'Kolkata Blood Center', 'Dr. Goyal', 'First donation');

-- ============================================
-- 9. Add Blood Camps
-- ============================================
INSERT INTO camps (camp_name, organizer, location, city_id, start_date, end_date, contact_person, phone, status) VALUES
('Summer Blood Drive 2026', 'Red Cross', 'Mumbai Convention Center', 1, '2026-07-15', '2026-07-20', 'Mr. Mehta', '9876543220', 'Ongoing'),
('Corporate Blood Camp', 'TechCorp India', 'TechCorp Office, Bangalore', 3, '2026-07-25', '2026-07-25', 'Ms. Nair', '9876543221', 'Upcoming'),
('College Blood Donation', 'Youth Foundation', 'Delhi University, Delhi', 2, '2026-08-01', '2026-08-03', 'Dr. Sharma', '9876543228', 'Upcoming'),
('Rural Blood Camp', 'Rotary Club', 'Chennai Rural Health Center', 4, '2026-07-22', '2026-07-23', 'Mr. Kumar', '9876543229', 'Ongoing'),
('Blood Donation Mela', 'Health Ministry', 'Hyderabad Exhibition Ground', 5, '2026-08-10', '2026-08-12', 'Dr. Rao', '9876543230', 'Upcoming'),
('Pune City Blood Drive', 'Pune Municipal Corporation', 'Pune City Hall', 6, '2026-07-28', '2026-07-29', 'Ms. Desai', '9876543231', 'Upcoming');

-- ============================================
-- 10. Add Notifications
-- ============================================
INSERT INTO notifications (user_id, donor_id, title, message, type, is_read) VALUES
(1, NULL, 'Blood Request Update', 'Your blood request for Rajesh Kumar is pending approval. We will notify you once a donor is matched.', 'Request', 'Unread'),
(NULL, 1, 'Thank You!', 'Thank you for donating blood on 2026-07-10. Your donation saved lives!', 'Donation', 'Unread'),
(2, NULL, 'Blood Request Accepted', 'Your request for Sunita Devi has been accepted. A donor has been matched.', 'Request', 'Unread'),
(NULL, 3, 'Donation Reminder', 'Your last donation was on 2026-04-15. You are eligible to donate again.', 'General', 'Unread'),
(3, NULL, 'Urgent Request', 'Your request for Anand Patel is marked as High urgency. We are finding donors.', 'Request', 'Unread'),
(NULL, 6, 'Camp Invitation', 'You are invited to participate in the Summer Blood Drive 2026 at Mumbai Convention Center.', 'Camp', 'Unread'),
(NULL, 7, 'Blood Request Alert', 'A patient urgently needs AB+ blood in Hyderabad. You are matched!', 'Request', 'Unread');

-- ============================================
-- STEP 4: VIEW ALL DATA (Verification)
-- ============================================

SELECT '✅ Database Setup Complete!' AS 'Status';
SELECT 'blood_groups' AS 'Table Name', COUNT(*) AS 'Records' FROM blood_groups
UNION ALL
SELECT 'cities', COUNT(*) FROM cities
UNION ALL
SELECT 'admins', COUNT(*) FROM admins
UNION ALL
SELECT 'users', COUNT(*) FROM users
UNION ALL
SELECT 'donors', COUNT(*) FROM donors
UNION ALL
SELECT 'blood_inventory', COUNT(*) FROM blood_inventory
UNION ALL
SELECT 'blood_requests', COUNT(*) FROM blood_requests
UNION ALL
SELECT 'donations', COUNT(*) FROM donations
UNION ALL
SELECT 'camps', COUNT(*) FROM camps
UNION ALL
SELECT 'notifications', COUNT(*) FROM notifications;

-- ============================================
-- STEP 5: QUICK QUERIES FOR TESTING
-- ============================================

-- View all donors with their blood group and city
SELECT 
    d.donor_id,
    d.first_name,
    d.last_name,
    d.email,
    d.phone,
    bg.group_name AS blood_group,
    c.city_name,
    d.availability,
    d.total_donations,
    d.last_donation_date
FROM donors d
JOIN blood_groups bg ON d.blood_group_id = bg.group_id
JOIN cities c ON d.city_id = c.city_id
WHERE d.status = 'Active'
ORDER BY d.total_donations DESC;

-- View pending blood requests
SELECT 
    br.request_id,
    br.patient_name,
    bg.group_name AS blood_group,
    c.city_name,
    br.urgency,
    br.status,
    u.first_name AS requested_by,
    br.request_date
FROM blood_requests br
JOIN blood_groups bg ON br.blood_group_id = bg.group_id
JOIN cities c ON br.city_id = c.city_id
JOIN users u ON br.user_id = u.user_id
WHERE br.status = 'Pending'
ORDER BY br.request_date DESC;

-- View blood inventory summary
SELECT 
    bg.group_name,
    bi.quantity,
    bi.expiry_date
FROM blood_inventory bi
JOIN blood_groups bg ON bi.blood_group_id = bg.group_id
ORDER BY bg.group_name;

-- View recent donations
SELECT 
    d.first_name,
    d.last_name,
    bg.group_name AS blood_group,
    dn.quantity,
    dn.donation_date,
    dn.location
FROM donations dn
JOIN donors d ON dn.donor_id = d.donor_id
JOIN blood_groups bg ON dn.blood_group_id = bg.group_id
ORDER BY dn.donation_date DESC
LIMIT 5;

-- ============================================
-- END OF DATABASE SQL
-- ============================================