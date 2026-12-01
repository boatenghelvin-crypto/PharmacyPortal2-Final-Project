-- CIS 344 Pharmacy Portal 2.0 | Fictional data only
CREATE DATABASE IF NOT EXISTS pharmacy_portal_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pharmacy_portal_db;

CREATE TABLE IF NOT EXISTS Users (
  userId INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  userName VARCHAR(45) NOT NULL UNIQUE,
  contactInfo VARCHAR(180) NOT NULL,
  userType ENUM('patient','pharmacist') NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS Medications (
  medicationId INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  medicationName VARCHAR(100) NOT NULL,
  dosage VARCHAR(80) NOT NULL,
  manufacturer VARCHAR(100) NOT NULL,
  unitPrice DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  CONSTRAINT chk_med_price CHECK (unitPrice >= 0)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS Prescriptions (
  prescriptionId INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  userId INT UNSIGNED NOT NULL,
  medicationId INT UNSIGNED NOT NULL,
  prescribedDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  dosageInstructions VARCHAR(200) NOT NULL,
  quantity INT NOT NULL,
  refillCount INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_rx_user FOREIGN KEY (userId) REFERENCES Users(userId),
  CONSTRAINT fk_rx_med FOREIGN KEY (medicationId) REFERENCES Medications(medicationId),
  CONSTRAINT chk_rx_quantity CHECK (quantity > 0),
  CONSTRAINT chk_rx_refills CHECK (refillCount >= 0)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS Inventory (
  inventoryId INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  medicationId INT UNSIGNED NOT NULL UNIQUE,
  quantityAvailable INT NOT NULL DEFAULT 0,
  lastUpdated TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_inv_med FOREIGN KEY (medicationId) REFERENCES Medications(medicationId),
  CONSTRAINT chk_inv_quantity CHECK (quantityAvailable >= 0)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS Sales (
  saleId INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  prescriptionId INT UNSIGNED NOT NULL,
  saleDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  quantitySold INT NOT NULL,
  saleAmount DECIMAL(12,2) NOT NULL,
  CONSTRAINT fk_sale_rx FOREIGN KEY (prescriptionId) REFERENCES Prescriptions(prescriptionId),
  CONSTRAINT chk_sale_quantity CHECK (quantitySold > 0),
  CONSTRAINT chk_sale_amount CHECK (saleAmount >= 0)
) ENGINE=InnoDB;
