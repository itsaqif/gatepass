CREATE DATABASE IF NOT EXISTS gatepass_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gatepass_tracker;

CREATE TABLE IF NOT EXISTS gate_passes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  gate_pass_number VARCHAR(100) NOT NULL,
  po_number VARCHAR(100) DEFAULT NULL,
  number_of_suits DECIMAL(12,2) DEFAULT 0,
  number_of_meters DECIMAL(12,2) DEFAULT 0,
  image_path VARCHAR(255) DEFAULT NULL,
  ocr_text MEDIUMTEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_gate_pass_number (gate_pass_number),
  INDEX idx_po_number (po_number),
  INDEX idx_created_at (created_at)
);
