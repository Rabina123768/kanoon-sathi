-- =========================================================
-- Nepal Legal Assistant - Database Schema
-- =========================================================
CREATE DATABASE IF NOT EXISTS legal_assistant_np
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE legal_assistant_np;

-- ---------------------------------------------------------
-- 1. USERS  (holds all three roles: user / lawyer / admin)
-- ---------------------------------------------------------
CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(100)  NOT NULL,
    email         VARCHAR(150)  NOT NULL UNIQUE,
    phone         VARCHAR(20)   NOT NULL,
    password      VARCHAR(255)  NOT NULL,
    role          ENUM('user','lawyer','admin') NOT NULL DEFAULT 'user',
    address       VARCHAR(255)  DEFAULT NULL,
    district      VARCHAR(100)  DEFAULT NULL,
    status        ENUM('active','inactive','banned') NOT NULL DEFAULT 'active',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 2. LAWYER PROFILE  (extra info, needs admin approval)
-- ---------------------------------------------------------
CREATE TABLE lawyer_profiles (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    user_id            INT NOT NULL,
    license_number     VARCHAR(50) NOT NULL,
    specialization     VARCHAR(150) NOT NULL,      -- e.g. Criminal, Family, Property
    experience_years   INT NOT NULL DEFAULT 0,
    bio                TEXT,
    consultation_fee   DECIMAL(10,2) NOT NULL DEFAULT 0,
    license_doc        VARCHAR(255) DEFAULT NULL,   -- uploaded certificate path
    approval_status    ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    rejection_reason   VARCHAR(255) DEFAULT NULL,
    created_at         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_lawyer_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 3. DOCUMENT CATEGORIES (Birth Certificate, Death Certificate...)
-- ---------------------------------------------------------
CREATE TABLE document_categories (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL UNIQUE,
    icon          VARCHAR(50)  DEFAULT 'file-text'
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 4. DOCUMENT REQUIREMENTS (searchable content, managed by admin)
-- ---------------------------------------------------------
CREATE TABLE document_requirements (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    category_id       INT NOT NULL,
    title             VARCHAR(150) NOT NULL,       -- "Birth Certificate Registration"
    description       TEXT NOT NULL,
    requirements_list TEXT NOT NULL,               -- newline separated list of documents needed
    process_steps     TEXT,                        -- newline separated steps
    responsible_office VARCHAR(150) DEFAULT NULL,  --  Ward Office / District Administration Office
    fee_estimate      VARCHAR(100) DEFAULT NULL,
    processing_time   VARCHAR(100) DEFAULT NULL,
    created_by        INT DEFAULT NULL,
    created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_doc_category FOREIGN KEY (category_id) REFERENCES document_categories(id) ON DELETE CASCADE,
    FULLTEXT KEY ft_search (title, description, requirements_list)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 5. CONSULTATIONS (user books a lawyer)
-- ---------------------------------------------------------
CREATE TABLE consultations (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    lawyer_id      INT NOT NULL,                  -- references users.id (role=lawyer)
    subject        VARCHAR(150) NOT NULL,
    message        TEXT NOT NULL,
    preferred_date DATE DEFAULT NULL,
    status         ENUM('pending','accepted','rejected','completed') NOT NULL DEFAULT 'pending',
    lawyer_reply   TEXT DEFAULT NULL,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_cons_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_cons_lawyer FOREIGN KEY (lawyer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 6. CONTACT / SUPPORT MESSAGES (optional, simple feedback box)
-- ---------------------------------------------------------
CREATE TABLE contact_messages (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    message     TEXT NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================================
-- SEED DATA
-- =========================================================

-- Default admin account  (email: admin@legalnepal.com / password: Admin@123)
INSERT INTO users (full_name, email, phone, password, role, status)
VALUES ('System Admin', 'admin@legalnepal.com', '9800000000',
        '$2y$10$92IXUNpkjO0rOQ5byMi.YeIH.8vBqZ2j3PdPD31E5jkX5v6i3iiwK', -- Admin@123
        'admin', 'active');

-- Document categories
INSERT INTO document_categories (name, icon) VALUES
('Birth Certificate', 'file-plus'),
('Death Certificate', 'file-minus'),
('Citizenship Certificate', 'id-card'),
('Marriage Certificate', 'heart'),
('Migration Certificate', 'move'),
('Passport', 'book-open'),
('PAN Registration', 'hash');

-- Sample document requirement entries
INSERT INTO document_requirements
(category_id, title, description, requirements_list, process_steps, responsible_office, fee_estimate, processing_time)
VALUES
(1, 'New Birth Certificate Registration',
 'Registering the birth of a child within Nepal to obtain an official birth certificate.',
 'Application form from Ward Office\nParents citizenship certificate (original + copy)\nMarriage certificate of parents\nHospital birth report / Sifaris from health institution (if born in hospital)\nWard recommendation letter (if born at home)',
 'Collect birth registration form from your local Ward Office\nFill the form with child and parent details\nAttach required documents\nSubmit to Ward Office within 35 days of birth for free registration\nCollect the certificate after verification',
 'Ward Office (Local Government)',
 'Free within 35 days, minor fee after',
 '1-3 working days'),
(2, 'Death Certificate Registration',
 'Registering a death within Nepal to obtain an official death certificate, required for legal and property matters.',
 'Application form from Ward Office\nCitizenship certificate of deceased (original + copy)\nCitizenship certificate of informant/relative\nHospital death report (if applicable)\nWard recommendation letter',
 'Collect death registration form from Ward Office\nFill details of deceased and informant\nAttach required documents\nSubmit within 35 days of death for free registration\nCollect certificate after verification',
 'Ward Office (Local Government)',
 'Free within 35 days, minor fee after',
 '1-3 working days'),
(3, 'Citizenship Certificate (First Time)',
 'Obtaining Nepali citizenship certificate by descent for individuals 16 years or older.',
 'Recommendation letter from Ward Office\nBirth certificate\nCitizenship certificate of father/mother (original + copy)\nRelationship certificate (Nata Pramanit)\n2 passport-size photographs',
 'Get recommendation letter from Ward Office\nVisit District Administration Office (DAO)\nSubmit application with documents\nAttend interview/verification\nCollect citizenship certificate',
 'District Administration Office (DAO)',
 'Nominal government fee',
 'Same day to 1 week'),
(4, 'Marriage Certificate Registration',
 'Registering marriage to obtain an official marriage certificate.',
 'Application form from Ward Office\nCitizenship certificates of both spouses\n2 witnesses with citizenship certificates\nMarriage photographs\nWard recommendation letter',
 'Collect marriage registration form from Ward Office\nBoth spouses appear in person with witnesses\nSubmit documents and photographs\nVerification by Ward Office\nCollect marriage certificate',
 'Ward Office (Local Government)',
 'Minor registration fee',
 '1-2 working days');

-- =========================================================
-- NOTE: Default admin password is "Admin@123"
-- Change it immediately after first login in production.
-- =========================================================
