-- M10.2B2
-- Seed Home Statistics CMS
-- Existing statistics section is reused.
-- Safe/idempotent: item keys and translations are updated in place.

START TRANSACTION;

SET @statistics_section_id := (
    SELECT s.id
    FROM website_page_sections s
    INNER JOIN website_pages p
        ON p.id = s.page_id
    WHERE p.page_key = 'home'
      AND s.section_key = 'statistics'
    LIMIT 1
);

-- Refuse to continue logically if the required section does not exist.
-- The following INSERT...SELECT statements simply affect zero rows if
-- @statistics_section_id is NULL; production verification must require 6 items.

INSERT INTO website_section_items
(
    section_id,
    item_key,
    item_type,
    display_order,
    is_enabled,
    status,
    settings_json
)
SELECT
    @statistics_section_id,
    seed.item_key,
    'STATISTIC',
    seed.display_order,
    1,
    'PUBLISHED',
    seed.settings_json
FROM
(
    SELECT
        'years_experience' AS item_key,
        10 AS display_order,
        '{"value":"15","suffix":"+","icon_key":"experience"}' AS settings_json

    UNION ALL

    SELECT
        'completed_projects',
        20,
        '{"value":"500","suffix":"+","icon_key":"projects"}'

    UNION ALL

    SELECT
        'corporate_clients',
        30,
        '{"value":"100","suffix":"+","icon_key":"clients"}'

    UNION ALL

    SELECT
        'employees',
        40,
        '{"value":"50","suffix":"+","icon_key":"employees"}'

    UNION ALL

    SELECT
        'business_divisions',
        50,
        '{"value":"10","suffix":"","icon_key":"divisions"}'

    UNION ALL

    SELECT
        'customer_support',
        60,
        '{"value":"24","suffix":"/7","icon_key":"support"}'
) AS seed
WHERE @statistics_section_id IS NOT NULL
ON DUPLICATE KEY UPDATE
    item_type = VALUES(item_type),
    display_order = VALUES(display_order),
    is_enabled = VALUES(is_enabled),
    status = VALUES(status),
    settings_json = VALUES(settings_json);


INSERT INTO website_section_item_translations
(
    item_id,
    language_code,
    label
)
SELECT
    i.id,
    translations.language_code,
    translations.label
FROM website_section_items i
INNER JOIN
(
    SELECT
        'years_experience' AS item_key,
        'en' AS language_code,
        'Years Experience' AS label

    UNION ALL
    SELECT 'years_experience', 'ar', 'سنوات الخبرة'

    UNION ALL
    SELECT 'completed_projects', 'en', 'Completed Projects'

    UNION ALL
    SELECT 'completed_projects', 'ar', 'المشاريع المنجزة'

    UNION ALL
    SELECT 'corporate_clients', 'en', 'Corporate Clients'

    UNION ALL
    SELECT 'corporate_clients', 'ar', 'عملاء الشركات'

    UNION ALL
    SELECT 'employees', 'en', 'Employees'

    UNION ALL
    SELECT 'employees', 'ar', 'الموظفون'

    UNION ALL
    SELECT 'business_divisions', 'en', 'Business Divisions'

    UNION ALL
    SELECT 'business_divisions', 'ar', 'قطاعات الأعمال'

    UNION ALL
    SELECT 'customer_support', 'en', 'Customer Support'

    UNION ALL
    SELECT 'customer_support', 'ar', 'دعم العملاء'
) AS translations
    ON translations.item_key = i.item_key
WHERE i.section_id = @statistics_section_id
ON DUPLICATE KEY UPDATE
    label = VALUES(label);

COMMIT;
