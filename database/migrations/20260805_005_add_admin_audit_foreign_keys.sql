-- Hidayath Deccan Company
-- M08.2 Connect existing employee audit columns to website_admin_users.
--
-- Pre-migration validation confirmed:
--   - All seven audit columns exist.
--   - All seven columns are nullable INT UNSIGNED.
--   - All current audit values are NULL.
--   - No orphaned administrator references exist.
--   - No conflicting audit foreign keys exist.

SET NAMES utf8mb4;
SET time_zone = '+03:00';


ALTER TABLE website_employees
    ADD CONSTRAINT fk_website_employees_created_by
        FOREIGN KEY (created_by)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,

    ADD CONSTRAINT fk_website_employees_updated_by
        FOREIGN KEY (updated_by)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL;


ALTER TABLE website_employee_departments
    ADD CONSTRAINT fk_website_employee_departments_created_by
        FOREIGN KEY (created_by)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,

    ADD CONSTRAINT fk_website_employee_departments_updated_by
        FOREIGN KEY (updated_by)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL;


ALTER TABLE website_employee_designations
    ADD CONSTRAINT fk_website_employee_designations_created_by
        FOREIGN KEY (created_by)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,

    ADD CONSTRAINT fk_website_employee_designations_updated_by
        FOREIGN KEY (updated_by)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL;


ALTER TABLE website_employee_qr_codes
    ADD CONSTRAINT fk_website_employee_qr_codes_generated_by
        FOREIGN KEY (generated_by)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL;