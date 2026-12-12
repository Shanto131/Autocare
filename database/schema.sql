CREATE DATABASE IF NOT EXISTS vehicle_service_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vehicle_service_db;

-- WARNING: This script drops existing project tables. Back up data before rerunning.
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS service_records;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS vehicles;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('customer','mechanic','admin') NOT NULL DEFAULT 'customer',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_users_role(role), INDEX idx_users_name(full_name)
) ENGINE=InnoDB;

CREATE TABLE vehicles (
 vehicle_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 owner_id INT UNSIGNED NOT NULL,
 brand VARCHAR(60) NOT NULL,
 model VARCHAR(60) NOT NULL,
 registration_number VARCHAR(30) NOT NULL UNIQUE,
 production_year SMALLINT UNSIGNED NOT NULL,
 CONSTRAINT fk_vehicles_owner FOREIGN KEY(owner_id) REFERENCES users(user_id)
  ON UPDATE CASCADE ON DELETE RESTRICT,
 INDEX idx_vehicles_owner(owner_id), INDEX idx_vehicles_brand_model(brand,model)
) ENGINE=InnoDB;

CREATE TABLE services (
 service_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 service_name VARCHAR(100) NOT NULL UNIQUE,
 description TEXT NOT NULL,
 price DECIMAL(10,2) UNSIGNED NOT NULL,
 CONSTRAINT chk_services_price CHECK(price >= 0),
 INDEX idx_services_name(service_name)
) ENGINE=InnoDB;

CREATE TABLE appointments (
 appointment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 vehicle_id INT UNSIGNED NOT NULL,
 service_id INT UNSIGNED NOT NULL,
 mechanic_id INT UNSIGNED NULL,
 appointment_date DATETIME NOT NULL,
 notes TEXT NULL,
 status ENUM('Pending','Approved','In Progress','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_appointments_vehicle FOREIGN KEY(vehicle_id) REFERENCES vehicles(vehicle_id)
  ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT fk_appointments_service FOREIGN KEY(service_id) REFERENCES services(service_id)
  ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT fk_appointments_mechanic FOREIGN KEY(mechanic_id) REFERENCES users(user_id)
  ON UPDATE CASCADE ON DELETE RESTRICT,
 INDEX idx_appointments_vehicle(vehicle_id), INDEX idx_appointments_service(service_id),
 INDEX idx_appointments_mechanic(mechanic_id), INDEX idx_appointments_date(appointment_date),
 INDEX idx_appointments_status_date(status,appointment_date)
) ENGINE=InnoDB;

CREATE TABLE service_records (
 record_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 appointment_id INT UNSIGNED NOT NULL UNIQUE,
 repair_description TEXT NOT NULL,
 labour_cost DECIMAL(10,2) UNSIGNED NOT NULL DEFAULT 0.00,
 final_cost DECIMAL(10,2) UNSIGNED NOT NULL,
 completed_at DATETIME NOT NULL,
 CONSTRAINT fk_records_appointment FOREIGN KEY(appointment_id) REFERENCES appointments(appointment_id)
  ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT chk_records_labour CHECK(labour_cost >= 0),
 CONSTRAINT chk_records_final CHECK(final_cost >= 0),
 INDEX idx_records_completed(completed_at)
) ENGINE=InnoDB;
