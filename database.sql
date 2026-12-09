-- Clinic Appointment Booking - Database Script
-- Run in phpMyAdmin (Import) or: mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS clinic_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE clinic_db;

-- Users (patients and admins)
CREATE TABLE IF NOT EXISTS users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('patient','admin') NOT NULL DEFAULT 'patient',
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Doctors
CREATE TABLE IF NOT EXISTS doctors (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  name      VARCHAR(100) NOT NULL,
  specialty VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Appointments (main CRUD resource)
CREATE TABLE IF NOT EXISTS appointments (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  doctor_id  INT NOT NULL,
  date       DATE NOT NULL,
  time       TIME NOT NULL,
  status     ENUM('pending','confirmed','rejected','cancelled') NOT NULL DEFAULT 'pending',
  notes      VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
  FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
  -- prevents two bookings for the same doctor at the same slot
  UNIQUE KEY unique_slot (doctor_id, date, time)
) ENGINE=InnoDB;

-- Sample doctors
INSERT INTO doctors (name, specialty) VALUES
  ('Dr. Ahmed Alharbi', 'General Medicine'),
  ('Dr. Sara Alqahtani', 'Dermatology'),
  ('Dr. Khalid Alotaibi', 'Pediatrics'),
  ('Dr. Noura Alshehri', 'Dentistry');

-- To create an admin: register a normal account from the app, then run:
-- UPDATE users SET role = 'admin' WHERE email = 'your@email.com';
