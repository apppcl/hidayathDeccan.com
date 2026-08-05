-- Hidayath Deccan Employee Cards foundation.
-- Target database: deccanpl_web_hsd
-- The target admin authentication module does not exist yet.
-- Audit columns remain nullable without website_admin_users foreign keys.

CREATE TABLE IF NOT EXISTS website_employee_departments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL,
  name_en VARCHAR(150) NOT NULL,
  name_ar VARCHAR(150) NULL,
  description_en TEXT NULL,
  description_ar TEXT NULL,
  display_order INT NOT NULL DEFAULT 0,
  status ENUM('ACTIVE','INACTIVE') NOT NULL DEFAULT 'ACTIVE',
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_website_employee_departments_code (code),
  KEY idx_website_employee_departments_status (status),
  KEY idx_website_employee_departments_display_order (display_order),
  KEY idx_website_employee_departments_name_en (name_en)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_employee_designations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL,
  name_en VARCHAR(150) NOT NULL,
  name_ar VARCHAR(150) NULL,
  description_en TEXT NULL,
  description_ar TEXT NULL,
  display_order INT NOT NULL DEFAULT 0,
  status ENUM('ACTIVE','INACTIVE') NOT NULL DEFAULT 'ACTIVE',
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_website_employee_designations_code (code),
  KEY idx_website_employee_designations_status (status),
  KEY idx_website_employee_designations_display_order (display_order),
  KEY idx_website_employee_designations_name_en (name_en)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_employees (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employee_code VARCHAR(50) NOT NULL,
  public_slug VARCHAR(190) NOT NULL,
  first_name_en VARCHAR(100) NOT NULL,
  middle_name_en VARCHAR(100) NULL,
  last_name_en VARCHAR(100) NULL,
  display_name_en VARCHAR(190) NOT NULL,
  display_name_ar VARCHAR(190) NULL,
  department_id INT UNSIGNED NULL,
  designation_id INT UNSIGNED NULL,
  manager_employee_id INT UNSIGNED NULL,
  branch_name_en VARCHAR(150) NULL,
  branch_name_ar VARCHAR(150) NULL,
  work_email VARCHAR(190) NULL,
  mobile VARCHAR(50) NULL,
  office_phone VARCHAR(50) NULL,
  extension_number VARCHAR(30) NULL,
  whatsapp_number VARCHAR(50) NULL,
  photo_path VARCHAR(255) NULL,
  office_address_en TEXT NULL,
  office_address_ar TEXT NULL,
  map_url VARCHAR(500) NULL,
  linkedin_url VARCHAR(500) NULL,
  facebook_url VARCHAR(500) NULL,
  instagram_url VARCHAR(500) NULL,
  x_url VARCHAR(500) NULL,
  website_url VARCHAR(500) NULL,
  bio_en TEXT NULL,
  bio_ar TEXT NULL,
  display_order INT NOT NULL DEFAULT 0,
  is_public TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('DRAFT','ACTIVE','INACTIVE','ARCHIVED')
    NOT NULL DEFAULT 'DRAFT',
  published_at DATETIME NULL,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_website_employees_employee_code (employee_code),
  UNIQUE KEY uq_website_employees_public_slug (public_slug),
  KEY idx_website_employees_department_id (department_id),
  KEY idx_website_employees_designation_id (designation_id),
  KEY idx_website_employees_manager_employee_id (manager_employee_id),
  KEY idx_website_employees_status (status),
  KEY idx_website_employees_is_public (is_public),
  KEY idx_website_employees_display_order (display_order),
  KEY idx_website_employees_display_name_en (display_name_en),
  KEY idx_website_employees_work_email (work_email),
  KEY idx_website_employees_status_public (status, is_public),
  CONSTRAINT fk_hdc_employees_department
    FOREIGN KEY (department_id)
    REFERENCES website_employee_departments (id)
    ON UPDATE CASCADE
    ON DELETE SET NULL,
  CONSTRAINT fk_hdc_employees_designation
    FOREIGN KEY (designation_id)
    REFERENCES website_employee_designations (id)
    ON UPDATE CASCADE
    ON DELETE SET NULL,
  CONSTRAINT fk_hdc_employees_manager
    FOREIGN KEY (manager_employee_id)
    REFERENCES website_employees (id)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_employee_qr_codes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employee_id INT UNSIGNED NOT NULL,
  qr_token CHAR(64) NOT NULL,
  profile_url VARCHAR(500) NOT NULL,
  short_url VARCHAR(500) NULL,
  file_path VARCHAR(255) NOT NULL,
  checksum VARCHAR(128) NULL,
  status ENUM('ACTIVE','INACTIVE','REVOKED')
    NOT NULL DEFAULT 'ACTIVE',
  scan_count BIGINT UNSIGNED NOT NULL DEFAULT 0,
  last_scanned_at DATETIME NULL,
  generated_by INT UNSIGNED NULL,
  generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,
  active_employee_id INT UNSIGNED GENERATED ALWAYS AS (
    CASE WHEN status = 'ACTIVE' THEN employee_id ELSE NULL END
  ) VIRTUAL,
  UNIQUE KEY uq_website_employee_qr_codes_qr_token (qr_token),
  UNIQUE KEY uq_website_employee_qr_codes_active_employee (
    active_employee_id
  ),
  KEY idx_website_employee_qr_codes_employee_id (employee_id),
  KEY idx_website_employee_qr_codes_status (status),
  KEY idx_website_employee_qr_codes_generated_at (generated_at),
  KEY idx_website_employee_qr_codes_last_scanned_at (last_scanned_at),
  CONSTRAINT fk_hdc_employee_qr_employee
    FOREIGN KEY (employee_id)
    REFERENCES website_employees (id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_employee_profile_views (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employee_id INT UNSIGNED NOT NULL,
  qr_code_id INT UNSIGNED NULL,
  viewed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ip_hash CHAR(64) NULL,
  session_hash CHAR(64) NULL,
  user_agent VARCHAR(500) NULL,
  referrer VARCHAR(500) NULL,
  country_code CHAR(2) NULL,
  city VARCHAR(150) NULL,
  device_type VARCHAR(50) NULL,
  browser_name VARCHAR(100) NULL,
  operating_system VARCHAR(100) NULL,
  KEY idx_hdc_employee_views_employee (employee_id),
  KEY idx_hdc_employee_views_qr (qr_code_id),
  KEY idx_hdc_employee_views_date (viewed_at),
  KEY idx_hdc_employee_views_country (country_code),
  KEY idx_hdc_employee_views_device (device_type),
  KEY idx_hdc_employee_views_employee_date (employee_id, viewed_at),
  CONSTRAINT fk_hdc_employee_views_employee
    FOREIGN KEY (employee_id)
    REFERENCES website_employees (id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT fk_hdc_employee_views_qr
    FOREIGN KEY (qr_code_id)
    REFERENCES website_employee_qr_codes (id)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_employee_vcard_downloads (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employee_id INT UNSIGNED NOT NULL,
  downloaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ip_hash CHAR(64) NULL,
  user_agent VARCHAR(500) NULL,
  referrer VARCHAR(500) NULL,
  KEY idx_hdc_employee_vcards_employee (employee_id),
  KEY idx_hdc_employee_vcards_date (downloaded_at),
  KEY idx_hdc_employee_vcards_employee_date (
    employee_id,
    downloaded_at
  ),
  CONSTRAINT fk_hdc_employee_vcards_employee
    FOREIGN KEY (employee_id)
    REFERENCES website_employees (id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
