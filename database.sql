CREATE DATABASE IF NOT EXISTS nagar_sheba_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nagar_sheba_db;

CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(20) NOT NULL DEFAULT '',
    description VARCHAR(500) NOT NULL DEFAULT '',
    status VARCHAR(10) NOT NULL DEFAULT 'active'
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(254) NULL UNIQUE,
    phone VARCHAR(20) NOT NULL DEFAULT '',
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'citizen',
    department_id INT NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'active',
    photo VARCHAR(100) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id)
);

CREATE TABLE IF NOT EXISTS citizens (
    user_id INT PRIMARY KEY,
    nid_hash CHAR(64) NOT NULL UNIQUE,
    division VARCHAR(50) NOT NULL,
    district VARCHAR(50) NOT NULL,
    upazila VARCHAR(50) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS officers (
    user_id INT PRIMARY KEY,
    officer_code VARCHAR(20) NOT NULL UNIQUE,
    dob DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    designation VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL DEFAULT '',
    id_card VARCHAR(100) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS workers (
    user_id INT PRIMARY KEY,
    worker_code VARCHAR(20) NOT NULL UNIQUE,
    gender VARCHAR(10) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    department_id INT NOT NULL,
    description VARCHAR(500) NOT NULL DEFAULT '',
    icon VARCHAR(100) NOT NULL DEFAULT '',
    status VARCHAR(10) NOT NULL DEFAULT 'active',
    FOREIGN KEY (department_id) REFERENCES departments(id)
);

CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    citizen_id INT NOT NULL,
    category_id INT NOT NULL,
    department_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    location VARCHAR(255) NOT NULL,
    description VARCHAR(1000) NOT NULL DEFAULT '',
    photo VARCHAR(100) NOT NULL DEFAULT '',
    priority VARCHAR(10) NOT NULL DEFAULT 'medium',
    status VARCHAR(25) NOT NULL DEFAULT 'pending',
    officer_remarks VARCHAR(500) NOT NULL DEFAULT '',
    worker_id INT NULL,
    due_date DATE NULL,
    instructions VARCHAR(500) NOT NULL DEFAULT '',
    worker_note VARCHAR(500) NOT NULL DEFAULT '',
    after_photo VARCHAR(100) NOT NULL DEFAULT '',
    created_at DATE NOT NULL,
    FOREIGN KEY (citizen_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (department_id) REFERENCES departments(id),
    FOREIGN KEY (worker_id) REFERENCES users(id)
) AUTO_INCREMENT = 101;

CREATE TABLE IF NOT EXISTS report_updates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL,
    user_id INT NOT NULL,
    status VARCHAR(25) NOT NULL,
    note VARCHAR(600) NOT NULL DEFAULT '',
    work_date DATE NULL,
    photo VARCHAR(100) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    action VARCHAR(20) NOT NULL,
    details VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin_invites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(12) NOT NULL UNIQUE,
    created_by INT NULL,
    expires_at DATETIME NOT NULL,
    used_by INT NULL,
    used_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (used_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(50) PRIMARY KEY,
    setting_value VARCHAR(255) NOT NULL
);

INSERT IGNORE INTO departments (id, name, email, phone, description) VALUES
(1, 'Roads and Highways', 'roads@example.com', '01700000001', 'Roads, footpaths and bridges'),
(2, 'Water Supply', 'water@example.com', '01700000002', 'Water lines and supply'),
(3, 'Electricity', 'electricity@example.com', '01700000003', 'Street lights and power lines'),
(4, 'Waste Management', 'waste@example.com', '01700000004', 'Garbage collection and cleaning'),
(5, 'Drainage and Sewerage', 'drainage@example.com', '01700000005', 'Drains and sewers');

INSERT IGNORE INTO users
    (id, name, username, email, phone, password_hash, role, department_id) VALUES
(1, 'Administrator', 'admin', 'admin@example.com', '01800000001', '$2y$12$Dm6V33y50Mle6Ju20SFqCOZyiBTKkI9v4574WyeoEpd.HRzpz9uG6', 'admin', NULL),
(2, 'Tanvir Ahmed', 'off_1001', 'tanvir@example.com', '01800000002', '$2y$10$8vRoTcyjFveonrVGkKF3AOMocAK4Q04zy2ePE3aLalLshhhi.Dcii', 'officer', 1),
(3, 'Karim Uddin', 'off_1002', 'karim@example.com', '01800000003', '$2y$10$8vRoTcyjFveonrVGkKF3AOMocAK4Q04zy2ePE3aLalLshhhi.Dcii', 'officer', 2),
(4, 'Rahim Ahmed', 'rahim', 'rahim@example.com', '01800000004', '$2y$12$Dm6V33y50Mle6Ju20SFqCOZyiBTKkI9v4574WyeoEpd.HRzpz9uG6', 'citizen', NULL),
(5, 'Fatema Begum', 'fatema', 'fatema@example.com', '01800000005', '$2y$12$Dm6V33y50Mle6Ju20SFqCOZyiBTKkI9v4574WyeoEpd.HRzpz9uG6', 'citizen', NULL),
(6, 'Abdul Karim', 'fw_204', 'abdul@example.com', '01800000006', '$2y$10$sz7B9kyTw8EIM/6wD1NIJ.71PyE1.7gsAMnKucs.H2mTrDyqciZjm', 'worker', 1),
(7, 'Salma Begum', 'fw_205', 'salma@example.com', '01800000007', '$2y$10$sz7B9kyTw8EIM/6wD1NIJ.71PyE1.7gsAMnKucs.H2mTrDyqciZjm', 'worker', 2),
(8, 'Jamal Hossain', 'fw_206', 'jamal@example.com', '01800000008', '$2y$10$sz7B9kyTw8EIM/6wD1NIJ.71PyE1.7gsAMnKucs.H2mTrDyqciZjm', 'worker', 1);

INSERT IGNORE INTO citizens (user_id, nid_hash, division, district, upazila) VALUES
(4, 'c775e7b757ede630cd0aa1113bd102661ab38829ca52a6422ab782862f268646', 'Dhaka', 'Dhaka', 'Savar'),
(5, '523aa18ecb892c51fbdbe28c57e10a92419e0a73e8931e578b98baffccf99cdd', 'Dhaka', 'Gazipur', 'Kaliakair');

INSERT IGNORE INTO officers
    (user_id, officer_code, dob, gender, designation, address, id_card) VALUES
(2, 'OFF-1001', '1990-05-14', 'male', 'senior', 'Roads Office, Mirpur, Dhaka', 'demo-card.png'),
(3, 'OFF-1002', '1988-02-20', 'male', 'assistant', 'Water Office, Khilkhet, Dhaka', 'demo-card.png');

INSERT IGNORE INTO workers (user_id, worker_code, gender) VALUES
(6, 'FW-204', 'male'),
(7, 'FW-205', 'female'),
(8, 'FW-206', 'male');

INSERT IGNORE INTO categories (id, name, department_id, description) VALUES
(1, 'Road Problem', 1, 'Potholes and damaged roads'),
(2, 'Sewerage Problem', 5, 'Blocked drains and standing water'),
(3, 'Water Problem', 2, 'Leaking pipes and water supply'),
(4, 'Electricity Problem', 3, 'Street lights and power lines'),
(5, 'Waste Problem', 4, 'Uncollected garbage'),
(6, 'Footpath Problem', 1, 'Broken footpaths and dividers');

INSERT IGNORE INTO reports
    (id, citizen_id, category_id, department_id, title, location, description, photo,
     priority, status, worker_id, due_date, worker_note, after_photo, created_at) VALUES
(101, 4, 1, 1, 'Large pothole on main road', 'Mirpur-10, Dhaka',
    'A deep pothole near the bus stop is causing accidents.', 'sample-before.png',
    'high', 'pending', NULL, NULL, '', '', '2026-12-20'),
(102, 5, 6, 1, 'Broken footpath tiles', 'Dhanmondi 27, Dhaka',
    'Many tiles are broken in front of the school. Children have to walk on the road.', '',
    'medium', 'in_progress', 6, '2027-01-10', '', '', '2026-12-18'),
(103, 4, 6, 1, 'Broken road divider', 'Uttara Sector 7, Dhaka',
    'The divider was hit by a truck.', '',
    'medium', 'pending', NULL, NULL, '', '', '2026-12-22'),
(104, 5, 1, 1, 'Faded zebra crossing', 'Banani Road 11, Dhaka',
    'The zebra crossing is not visible.', '',
    'low', 'resolved', 6, '2026-12-16', 'Painted the zebra crossing again.', 'sample-after.png', '2026-12-10'),
(105, 4, 1, 1, 'Road cracked after rain', 'Mohammadpur, Dhaka',
    'Long cracks across the road.', 'sample-before.png',
    'high', 'awaiting_verification', 8, '2026-12-30',
    'Cracks were filled and the road surface was repaired.', 'sample-after.png', '2026-12-15'),
(106, 5, 3, 2, 'Water pipe leaking', 'Road 12, Nikunja 2, Dhaka',
    'Water is leaking from the main pipe since last week.', '',
    'high', 'assigned', 7, '2027-01-08', '', '', '2026-12-21'),
(107, 4, 5, 4, 'Garbage not collected for a week', 'Kuril, Dhaka',
    'Garbage is lying beside the road.', '',
    'medium', 'pending', NULL, NULL, '', '', '2026-12-23');

INSERT IGNORE INTO report_updates
    (id, report_id, user_id, status, note, work_date, photo, created_at) VALUES
(1, 104, 2, 'assigned', 'Worker assigned. Due 2026-12-16.', '2026-12-11', '', '2026-12-11 10:00:00'),
(2, 104, 6, 'awaiting_verification', 'Painted the zebra crossing again.', '2026-12-13', 'sample-after.png', '2026-12-13 16:00:00'),
(3, 104, 2, 'resolved', 'Work verified. Thank you for reporting.', '2026-12-14', '', '2026-12-14 11:00:00'),
(4, 105, 2, 'assigned', 'Worker assigned. Due 2026-12-30.', '2026-12-16', '', '2026-12-16 10:00:00'),
(5, 105, 8, 'awaiting_verification', 'Cracks were filled and the road surface was repaired.', '2026-12-20', 'sample-after.png', '2026-12-20 15:00:00'),
(6, 102, 2, 'assigned', 'Worker assigned. Due 2027-01-10.', '2026-12-19', '', '2026-12-19 10:00:00'),
(7, 102, 6, 'in_progress', 'Visited the place and ordered new tiles.', '2026-12-21', '', '2026-12-21 12:00:00'),
(8, 106, 3, 'assigned', 'Worker assigned. Due 2027-01-08.', '2026-12-22', '', '2026-12-22 10:00:00');

INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
('site_name', 'Nagar Sheba'),
('contact_email', 'support@example.com'),
('contact_phone', '01900000000'),
('address', 'Dhaka, Bangladesh'),
('allow_registration', 'yes'),
('maintenance_mode', 'no'),
('logo', '');
