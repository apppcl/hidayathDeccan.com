-- Hidayath Deccan Company
-- M09.5A Employee QR management foundation.
--
-- Existing analytics rows are ordinary profile views unless a future event is
-- explicitly recorded as a QR scan. Existing QR records and counters are kept.

SET NAMES utf8mb4;
SET time_zone = '+03:00';


ALTER TABLE website_employee_profile_views
    ADD COLUMN event_type ENUM(
        'PROFILE_VIEW',
        'QR_SCAN'
    ) NOT NULL DEFAULT 'PROFILE_VIEW'
        AFTER qr_code_id,

    ADD COLUMN language_code VARCHAR(10) NULL
        AFTER event_type,

    ADD KEY idx_website_employee_views_qr_history (
        qr_code_id,
        event_type,
        viewed_at,
        id
    );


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
    'employee_qr.view',
    'employee_qr',
    'View employee QR codes',
    'عرض رموز QR للموظفين',
    'View employee QR status and previews.',
    'عرض حالة رموز QR للموظفين ومعايناتها.',
    'ACTIVE',
    10
),
(
    'employee_qr.manage',
    'employee_qr',
    'Manage employee QR codes',
    'إدارة رموز QR للموظفين',
    'Generate, regenerate, enable and disable employee QR codes.',
    'إنشاء رموز QR للموظفين وإعادة إنشائها وتفعيلها وتعطيلها.',
    'ACTIVE',
    20
),
(
    'employee_qr.download',
    'employee_qr',
    'Download employee QR codes',
    'تنزيل رموز QR للموظفين',
    'Download employee QR images in approved formats.',
    'تنزيل صور رموز QR للموظفين بالتنسيقات المعتمدة.',
    'ACTIVE',
    30
),
(
    'employee_qr.analytics',
    'employee_qr',
    'View employee QR analytics',
    'عرض تحليلات رموز QR للموظفين',
    'View employee QR scan totals and history.',
    'عرض إجماليات مسح رموز QR للموظفين وسجلها.',
    'ACTIVE',
    40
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
INNER JOIN website_admin_permissions p
    ON p.permission_code IN (
        'employee_qr.view',
        'employee_qr.manage',
        'employee_qr.download',
        'employee_qr.analytics'
    )
WHERE r.role_code IN (
    'SUPER_ADMIN',
    'ADMINISTRATOR',
    'HR_MANAGER'
)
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
    ON p.permission_code = 'employee_qr.analytics'
WHERE r.role_code = 'ANALYST'
ON DUPLICATE KEY UPDATE
    permission_id = VALUES(permission_id);
