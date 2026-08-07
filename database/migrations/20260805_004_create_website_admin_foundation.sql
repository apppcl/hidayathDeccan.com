-- Hidayath Deccan Company
-- M08.1 Premium Administration Portal database foundation.
--
-- This migration creates:
--   1. Administrator users
--   2. Roles
--   3. Permissions
--   4. User-role assignments
--   5. Role-permission assignments
--   6. Administrator sessions
--   7. Remember-me tokens
--   8. Password-reset tokens
--   9. Login and security history
--
-- No administrator account or password is inserted by this migration.

SET NAMES utf8mb4;
SET time_zone = '+03:00';


CREATE TABLE IF NOT EXISTS website_admin_users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,

    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,

    display_name_en VARCHAR(190) NOT NULL,
    display_name_ar VARCHAR(190) NULL,

    preferred_language ENUM(
        'en',
        'ar'
    ) NOT NULL DEFAULT 'en',

    avatar_path VARCHAR(255) NULL,

    status ENUM(
        'ACTIVE',
        'INACTIVE',
        'LOCKED',
        'SUSPENDED'
    ) NOT NULL DEFAULT 'ACTIVE',

    must_change_password TINYINT(1) NOT NULL DEFAULT 0,
    email_verified_at DATETIME NULL,

    failed_login_attempts SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    locked_until DATETIME NULL,

    last_login_at DATETIME NULL,
    last_login_ip_hash CHAR(64) NULL,
    password_changed_at DATETIME NULL,

    created_by INT UNSIGNED NULL,
    updated_by INT UNSIGNED NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_website_admin_users_email (
        email
    ),

    KEY idx_website_admin_users_status (
        status
    ),

    KEY idx_website_admin_users_display_name_en (
        display_name_en
    ),

    KEY idx_website_admin_users_locked_until (
        locked_until
    ),

    KEY idx_website_admin_users_last_login_at (
        last_login_at
    )
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS website_admin_roles (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,

    role_code VARCHAR(100) NOT NULL,
    role_name_en VARCHAR(150) NOT NULL,
    role_name_ar VARCHAR(150) NULL,

    description_en VARCHAR(500) NULL,
    description_ar VARCHAR(500) NULL,

    is_system_role TINYINT(1) NOT NULL DEFAULT 0,

    status ENUM(
        'ACTIVE',
        'INACTIVE'
    ) NOT NULL DEFAULT 'ACTIVE',

    display_order INT UNSIGNED NOT NULL DEFAULT 0,

    created_by INT UNSIGNED NULL,
    updated_by INT UNSIGNED NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_website_admin_roles_code (
        role_code
    ),

    KEY idx_website_admin_roles_status_order (
        status,
        display_order
    )
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS website_admin_permissions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,

    permission_code VARCHAR(150) NOT NULL,
    module_code VARCHAR(100) NOT NULL,

    permission_name_en VARCHAR(190) NOT NULL,
    permission_name_ar VARCHAR(190) NULL,

    description_en VARCHAR(500) NULL,
    description_ar VARCHAR(500) NULL,

    status ENUM(
        'ACTIVE',
        'INACTIVE'
    ) NOT NULL DEFAULT 'ACTIVE',

    display_order INT UNSIGNED NOT NULL DEFAULT 0,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_website_admin_permissions_code (
        permission_code
    ),

    KEY idx_website_admin_permissions_module (
        module_code,
        status,
        display_order
    )
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS website_admin_user_roles (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    admin_user_id INT UNSIGNED NOT NULL,
    role_id INT UNSIGNED NOT NULL,

    assigned_by INT UNSIGNED NULL,
    assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_website_admin_user_roles_assignment (
        admin_user_id,
        role_id
    ),

    KEY idx_website_admin_user_roles_role (
        role_id
    ),

    CONSTRAINT fk_website_admin_user_roles_user
        FOREIGN KEY (admin_user_id)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_website_admin_user_roles_role
        FOREIGN KEY (role_id)
        REFERENCES website_admin_roles (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_website_admin_user_roles_assigned_by
        FOREIGN KEY (assigned_by)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS website_admin_role_permissions (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    role_id INT UNSIGNED NOT NULL,
    permission_id INT UNSIGNED NOT NULL,

    assigned_by INT UNSIGNED NULL,
    assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_website_admin_role_permissions_assignment (
        role_id,
        permission_id
    ),

    KEY idx_website_admin_role_permissions_permission (
        permission_id
    ),

    CONSTRAINT fk_website_admin_role_permissions_role
        FOREIGN KEY (role_id)
        REFERENCES website_admin_roles (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_website_admin_role_permissions_permission
        FOREIGN KEY (permission_id)
        REFERENCES website_admin_permissions (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_website_admin_role_permissions_assigned_by
        FOREIGN KEY (assigned_by)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS website_admin_sessions (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    admin_user_id INT UNSIGNED NOT NULL,

    session_token_hash CHAR(64) NOT NULL,
    csrf_token_hash CHAR(64) NULL,

    ip_hash CHAR(64) NULL,
    user_agent VARCHAR(500) NULL,

    last_activity_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL,

    revoked_at DATETIME NULL,
    revoke_reason VARCHAR(255) NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_website_admin_sessions_token (
        session_token_hash
    ),

    KEY idx_website_admin_sessions_user (
        admin_user_id,
        expires_at
    ),

    KEY idx_website_admin_sessions_expiry (
        expires_at,
        revoked_at
    ),

    CONSTRAINT fk_website_admin_sessions_user
        FOREIGN KEY (admin_user_id)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS website_admin_remember_tokens (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    admin_user_id INT UNSIGNED NOT NULL,

    selector CHAR(24) NOT NULL,
    validator_hash CHAR(64) NOT NULL,

    ip_hash CHAR(64) NULL,
    user_agent VARCHAR(500) NULL,

    expires_at DATETIME NOT NULL,
    last_used_at DATETIME NULL,
    revoked_at DATETIME NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_website_admin_remember_tokens_selector (
        selector
    ),

    KEY idx_website_admin_remember_tokens_user (
        admin_user_id
    ),

    KEY idx_website_admin_remember_tokens_expiry (
        expires_at,
        revoked_at
    ),

    CONSTRAINT fk_website_admin_remember_tokens_user
        FOREIGN KEY (admin_user_id)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS website_admin_password_reset_tokens (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    admin_user_id INT UNSIGNED NOT NULL,

    selector CHAR(24) NOT NULL,
    validator_hash CHAR(64) NOT NULL,

    requested_ip_hash CHAR(64) NULL,
    requested_user_agent VARCHAR(500) NULL,

    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    revoked_at DATETIME NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_website_admin_password_reset_selector (
        selector
    ),

    KEY idx_website_admin_password_reset_user (
        admin_user_id
    ),

    KEY idx_website_admin_password_reset_expiry (
        expires_at,
        used_at,
        revoked_at
    ),

    CONSTRAINT fk_website_admin_password_reset_user
        FOREIGN KEY (admin_user_id)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS website_admin_login_history (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    admin_user_id INT UNSIGNED NULL,
    attempted_email VARCHAR(190) NULL,

    event_type ENUM(
        'LOGIN_SUCCESS',
        'LOGIN_FAILED',
        'LOGOUT',
        'SESSION_EXPIRED',
        'SESSION_REVOKED',
        'ACCOUNT_LOCKED',
        'PASSWORD_RESET_REQUESTED',
        'PASSWORD_RESET_COMPLETED',
        'PASSWORD_CHANGED'
    ) NOT NULL,

    failure_reason VARCHAR(100) NULL,

    ip_hash CHAR(64) NULL,
    user_agent VARCHAR(500) NULL,

    occurred_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_website_admin_login_history_user_date (
        admin_user_id,
        occurred_at
    ),

    KEY idx_website_admin_login_history_email_date (
        attempted_email,
        occurred_at
    ),

    KEY idx_website_admin_login_history_event_date (
        event_type,
        occurred_at
    ),

    CONSTRAINT fk_website_admin_login_history_user
        FOREIGN KEY (admin_user_id)
        REFERENCES website_admin_users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


INSERT INTO website_admin_roles (
    role_code,
    role_name_en,
    role_name_ar,
    description_en,
    description_ar,
    is_system_role,
    status,
    display_order
)
VALUES
(
    'SUPER_ADMIN',
    'Super Administrator',
    'مدير النظام الرئيسي',
    'Complete administration portal access.',
    'صلاحية كاملة لإدارة بوابة الموقع.',
    1,
    'ACTIVE',
    10
),
(
    'ADMINISTRATOR',
    'Administrator',
    'مدير',
    'General website administration access.',
    'صلاحيات عامة لإدارة الموقع.',
    1,
    'ACTIVE',
    20
),
(
    'CONTENT_MANAGER',
    'Content Manager',
    'مدير المحتوى',
    'Website content and publishing management.',
    'إدارة محتوى الموقع والنشر.',
    1,
    'ACTIVE',
    30
),
(
    'HR_MANAGER',
    'HR Manager',
    'مدير الموارد البشرية',
    'Employee, career and application management.',
    'إدارة الموظفين والوظائف وطلبات التوظيف.',
    1,
    'ACTIVE',
    40
),
(
    'ANALYST',
    'Analyst',
    'محلل',
    'Read-only analytics and reporting access.',
    'صلاحية قراءة التحليلات والتقارير.',
    1,
    'ACTIVE',
    50
)
ON DUPLICATE KEY UPDATE
    role_name_en = VALUES(role_name_en),
    role_name_ar = VALUES(role_name_ar),
    description_en = VALUES(description_en),
    description_ar = VALUES(description_ar),
    is_system_role = VALUES(is_system_role),
    status = VALUES(status),
    display_order = VALUES(display_order);


INSERT INTO website_admin_permissions (
    permission_code,
    module_code,
    permission_name_en,
    permission_name_ar,
    description_en,
    description_ar,
    status,
    display_order
)
VALUES
(
    'dashboard.view',
    'dashboard',
    'View dashboard',
    'عرض لوحة التحكم',
    'View administration dashboard and KPIs.',
    'عرض لوحة التحكم ومؤشرات الأداء.',
    'ACTIVE',
    10
),
(
    'website.view',
    'website',
    'View website content',
    'عرض محتوى الموقع',
    'View website content modules.',
    'عرض وحدات محتوى الموقع.',
    'ACTIVE',
    10
),
(
    'website.edit',
    'website',
    'Edit website content',
    'تعديل محتوى الموقع',
    'Create and update website content.',
    'إنشاء وتعديل محتوى الموقع.',
    'ACTIVE',
    20
),
(
    'website.publish',
    'website',
    'Publish website content',
    'نشر محتوى الموقع',
    'Publish or unpublish website content.',
    'نشر أو إلغاء نشر محتوى الموقع.',
    'ACTIVE',
    30
),
(
    'menus.view',
    'menus',
    'View menus',
    'عرض القوائم',
    'View website navigation menus.',
    'عرض قوائم التنقل بالموقع.',
    'ACTIVE',
    10
),
(
    'menus.manage',
    'menus',
    'Manage menus',
    'إدارة القوائم',
    'Create and update website navigation menus.',
    'إنشاء وتعديل قوائم التنقل بالموقع.',
    'ACTIVE',
    20
),
(
    'employees.view',
    'employees',
    'View employees',
    'عرض الموظفين',
    'View employee and digital-card records.',
    'عرض سجلات الموظفين والبطاقات الرقمية.',
    'ACTIVE',
    10
),
(
    'employees.manage',
    'employees',
    'Manage employees',
    'إدارة الموظفين',
    'Create and update employees and digital cards.',
    'إنشاء وتعديل الموظفين والبطاقات الرقمية.',
    'ACTIVE',
    20
),
(
    'employees.publish',
    'employees',
    'Publish employee profiles',
    'نشر ملفات الموظفين',
    'Publish or unpublish public employee profiles.',
    'نشر أو إلغاء نشر ملفات الموظفين العامة.',
    'ACTIVE',
    30
),
(
    'analytics.view',
    'analytics',
    'View analytics',
    'عرض التحليلات',
    'View visitors, QR scans and reporting data.',
    'عرض الزوار ومسح رموز QR وبيانات التقارير.',
    'ACTIVE',
    10
),
(
    'leads.view',
    'crm',
    'View leads and requests',
    'عرض العملاء والطلبات',
    'View leads, messages and quotation requests.',
    'عرض العملاء والرسائل وطلبات عروض الأسعار.',
    'ACTIVE',
    10
),
(
    'leads.manage',
    'crm',
    'Manage leads and requests',
    'إدارة العملاء والطلبات',
    'Update leads, messages and quotation requests.',
    'تحديث العملاء والرسائل وطلبات عروض الأسعار.',
    'ACTIVE',
    20
),
(
    'careers.view',
    'careers',
    'View careers',
    'عرض الوظائف',
    'View jobs and applications.',
    'عرض الوظائف وطلبات التوظيف.',
    'ACTIVE',
    10
),
(
    'careers.manage',
    'careers',
    'Manage careers',
    'إدارة الوظائف',
    'Manage jobs and applications.',
    'إدارة الوظائف وطلبات التوظيف.',
    'ACTIVE',
    20
),
(
    'media.view',
    'media',
    'View media',
    'عرض الوسائط',
    'View media-library files.',
    'عرض ملفات مكتبة الوسائط.',
    'ACTIVE',
    10
),
(
    'media.manage',
    'media',
    'Manage media',
    'إدارة الوسائط',
    'Upload, update and remove media-library files.',
    'رفع وتعديل وحذف ملفات مكتبة الوسائط.',
    'ACTIVE',
    20
),
(
    'settings.view',
    'settings',
    'View settings',
    'عرض الإعدادات',
    'View website and system settings.',
    'عرض إعدادات الموقع والنظام.',
    'ACTIVE',
    10
),
(
    'settings.manage',
    'settings',
    'Manage settings',
    'إدارة الإعدادات',
    'Update website and system settings.',
    'تحديث إعدادات الموقع والنظام.',
    'ACTIVE',
    20
),
(
    'users.view',
    'security',
    'View administrator users',
    'عرض مستخدمي الإدارة',
    'View administrator users and roles.',
    'عرض مستخدمي الإدارة والأدوار.',
    'ACTIVE',
    10
),
(
    'users.manage',
    'security',
    'Manage administrator users',
    'إدارة مستخدمي الإدارة',
    'Create and update administrator users and roles.',
    'إنشاء وتعديل مستخدمي الإدارة والأدوار.',
    'ACTIVE',
    20
),
(
    'system.view',
    'system',
    'View system health',
    'عرض حالة النظام',
    'View system-health and diagnostic information.',
    'عرض حالة النظام ومعلومات التشخيص.',
    'ACTIVE',
    10
),
(
    'system.manage',
    'system',
    'Manage system',
    'إدارة النظام',
    'Perform restricted system-administration actions.',
    'تنفيذ إجراءات إدارة النظام المقيدة.',
    'ACTIVE',
    20
)
ON DUPLICATE KEY UPDATE
    module_code = VALUES(module_code),
    permission_name_en = VALUES(permission_name_en),
    permission_name_ar = VALUES(permission_name_ar),
    description_en = VALUES(description_en),
    description_ar = VALUES(description_ar),
    status = VALUES(status),
    display_order = VALUES(display_order);


INSERT INTO website_admin_role_permissions (
    role_id,
    permission_id,
    assigned_by
)
SELECT
    r.id,
    p.id,
    NULL
FROM website_admin_roles r
CROSS JOIN website_admin_permissions p
WHERE r.role_code = 'SUPER_ADMIN'
ON DUPLICATE KEY UPDATE
    permission_id = VALUES(permission_id);


INSERT INTO website_admin_role_permissions (
    role_id,
    permission_id,
    assigned_by
)
SELECT
    r.id,
    p.id,
    NULL
FROM website_admin_roles r
INNER JOIN website_admin_permissions p
    ON p.permission_code IN (
        'dashboard.view',
        'website.view',
        'website.edit',
        'website.publish',
        'menus.view',
        'menus.manage',
        'employees.view',
        'employees.manage',
        'employees.publish',
        'analytics.view',
        'leads.view',
        'leads.manage',
        'careers.view',
        'careers.manage',
        'media.view',
        'media.manage',
        'settings.view'
    )
WHERE r.role_code = 'ADMINISTRATOR'
ON DUPLICATE KEY UPDATE
    permission_id = VALUES(permission_id);


INSERT INTO website_admin_role_permissions (
    role_id,
    permission_id,
    assigned_by
)
SELECT
    r.id,
    p.id,
    NULL
FROM website_admin_roles r
INNER JOIN website_admin_permissions p
    ON p.permission_code IN (
        'dashboard.view',
        'website.view',
        'website.edit',
        'website.publish',
        'menus.view',
        'menus.manage',
        'media.view',
        'media.manage'
    )
WHERE r.role_code = 'CONTENT_MANAGER'
ON DUPLICATE KEY UPDATE
    permission_id = VALUES(permission_id);


INSERT INTO website_admin_role_permissions (
    role_id,
    permission_id,
    assigned_by
)
SELECT
    r.id,
    p.id,
    NULL
FROM website_admin_roles r
INNER JOIN website_admin_permissions p
    ON p.permission_code IN (
        'dashboard.view',
        'employees.view',
        'employees.manage',
        'employees.publish',
        'careers.view',
        'careers.manage',
        'analytics.view'
    )
WHERE r.role_code = 'HR_MANAGER'
ON DUPLICATE KEY UPDATE
    permission_id = VALUES(permission_id);


INSERT INTO website_admin_role_permissions (
    role_id,
    permission_id,
    assigned_by
)
SELECT
    r.id,
    p.id,
    NULL
FROM website_admin_roles r
INNER JOIN website_admin_permissions p
    ON p.permission_code IN (
        'dashboard.view',
        'analytics.view',
        'system.view'
    )
WHERE r.role_code = 'ANALYST'
ON DUPLICATE KEY UPDATE
    permission_id = VALUES(permission_id);