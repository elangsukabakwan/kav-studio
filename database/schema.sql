CREATE DATABASE IF NOT EXISTS kav_studio
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE kav_studio;

CREATE TABLE IF NOT EXISTS consultation_leads (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(70) NOT NULL,
  business_name VARCHAR(90) NOT NULL,
  website_type VARCHAR(40) NOT NULL,
  needs VARCHAR(600) NOT NULL,
  budget_estimate VARCHAR(100) NULL,
  additional_info VARCHAR(400) NULL,
  ip_hash CHAR(64) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_created_at (created_at),
  KEY idx_ip_created (ip_hash, created_at)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
