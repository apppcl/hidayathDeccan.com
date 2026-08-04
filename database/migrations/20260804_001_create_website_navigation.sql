SET NAMES utf8mb4;
SET time_zone = '+03:00';

CREATE TABLE IF NOT EXISTS website_menus (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    menu_code VARCHAR(50) NOT NULL,
    internal_name VARCHAR(100) NOT NULL,
    menu_location ENUM(
        'HEADER',
        'FOOTER',
        'MOBILE',
        'UTILITY'
    ) NOT NULL DEFAULT 'HEADER',
    status ENUM(
        'ACTIVE',
        'INACTIVE'
    ) NOT NULL DEFAULT 'ACTIVE',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_website_menus_code (menu_code),
    KEY idx_website_menus_location_status (
        menu_location,
        status
    )
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_menu_items (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    menu_id BIGINT UNSIGNED NOT NULL,
    parent_id BIGINT UNSIGNED NULL,

    item_key VARCHAR(100) NOT NULL,

    link_type ENUM(
        'INTERNAL',
        'EXTERNAL',
        'ANCHOR',
        'NONE'
    ) NOT NULL DEFAULT 'INTERNAL',

    url VARCHAR(500) NULL,
    route_key VARCHAR(150) NULL,
    icon_key VARCHAR(100) NULL,

    target ENUM(
        '_self',
        '_blank'
    ) NOT NULL DEFAULT '_self',

    menu_behavior ENUM(
        'LINK',
        'DROPDOWN',
        'MEGA_MENU'
    ) NOT NULL DEFAULT 'LINK',

    display_order INT UNSIGNED NOT NULL DEFAULT 0,

    show_in_header TINYINT(1) NOT NULL DEFAULT 1,
    show_in_mobile TINYINT(1) NOT NULL DEFAULT 1,
    show_in_footer TINYINT(1) NOT NULL DEFAULT 0,

    status ENUM(
        'ACTIVE',
        'INACTIVE'
    ) NOT NULL DEFAULT 'ACTIVE',

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_website_menu_items_key (
        menu_id,
        item_key
    ),

    KEY idx_website_menu_items_parent (
        parent_id
    ),

    KEY idx_website_menu_items_render (
        menu_id,
        status,
        display_order
    ),

    CONSTRAINT fk_website_menu_items_menu
        FOREIGN KEY (menu_id)
        REFERENCES website_menus (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_website_menu_items_parent
        FOREIGN KEY (parent_id)
        REFERENCES website_menu_items (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_menu_item_translations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    menu_item_id BIGINT UNSIGNED NOT NULL,

    language_code VARCHAR(10) NOT NULL,
    label VARCHAR(150) NOT NULL,
    aria_label VARCHAR(255) NULL,
    description VARCHAR(500) NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_menu_item_translation_language (
        menu_item_id,
        language_code
    ),

    KEY idx_menu_item_translations_language (
        language_code
    ),

    CONSTRAINT fk_menu_item_translations_item
        FOREIGN KEY (menu_item_id)
        REFERENCES website_menu_items (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


INSERT INTO website_menus (
    menu_code,
    internal_name,
    menu_location,
    status
)
VALUES (
    'PRIMARY',
    'Primary Website Navigation',
    'HEADER',
    'ACTIVE'
)
ON DUPLICATE KEY UPDATE
    internal_name = VALUES(internal_name),
    menu_location = VALUES(menu_location),
    status = VALUES(status);


INSERT INTO website_menu_items (
    menu_id,
    parent_id,
    item_key,
    link_type,
    url,
    route_key,
    target,
    menu_behavior,
    display_order,
    show_in_header,
    show_in_mobile,
    show_in_footer,
    status
)
SELECT
    id,
    NULL,
    'home',
    'INTERNAL',
    '/',
    'home',
    '_self',
    'LINK',
    10,
    1,
    1,
    0,
    'ACTIVE'
FROM website_menus
WHERE menu_code = 'PRIMARY'
ON DUPLICATE KEY UPDATE
    parent_id = VALUES(parent_id),
    link_type = VALUES(link_type),
    url = VALUES(url),
    route_key = VALUES(route_key),
    target = VALUES(target),
    menu_behavior = VALUES(menu_behavior),
    display_order = VALUES(display_order),
    show_in_header = VALUES(show_in_header),
    show_in_mobile = VALUES(show_in_mobile),
    show_in_footer = VALUES(show_in_footer),
    status = VALUES(status);


INSERT INTO website_menu_items (
    menu_id,
    parent_id,
    item_key,
    link_type,
    url,
    route_key,
    target,
    menu_behavior,
    display_order,
    show_in_header,
    show_in_mobile,
    show_in_footer,
    status
)
SELECT
    id,
    NULL,
    'about',
    'ANCHOR',
    '/#about',
    'about',
    '_self',
    'LINK',
    20,
    1,
    1,
    0,
    'ACTIVE'
FROM website_menus
WHERE menu_code = 'PRIMARY'
ON DUPLICATE KEY UPDATE
    parent_id = VALUES(parent_id),
    link_type = VALUES(link_type),
    url = VALUES(url),
    route_key = VALUES(route_key),
    target = VALUES(target),
    menu_behavior = VALUES(menu_behavior),
    display_order = VALUES(display_order),
    show_in_header = VALUES(show_in_header),
    show_in_mobile = VALUES(show_in_mobile),
    show_in_footer = VALUES(show_in_footer),
    status = VALUES(status);


INSERT INTO website_menu_items (
    menu_id,
    parent_id,
    item_key,
    link_type,
    url,
    route_key,
    target,
    menu_behavior,
    display_order,
    show_in_header,
    show_in_mobile,
    show_in_footer,
    status
)
SELECT
    id,
    NULL,
    'businesses',
    'ANCHOR',
    '/#businesses',
    'businesses',
    '_self',
    'DROPDOWN',
    30,
    1,
    1,
    0,
    'ACTIVE'
FROM website_menus
WHERE menu_code = 'PRIMARY'
ON DUPLICATE KEY UPDATE
    parent_id = VALUES(parent_id),
    link_type = VALUES(link_type),
    url = VALUES(url),
    route_key = VALUES(route_key),
    target = VALUES(target),
    menu_behavior = VALUES(menu_behavior),
    display_order = VALUES(display_order),
    show_in_header = VALUES(show_in_header),
    show_in_mobile = VALUES(show_in_mobile),
    show_in_footer = VALUES(show_in_footer),
    status = VALUES(status);


INSERT INTO website_menu_items (
    menu_id,
    parent_id,
    item_key,
    link_type,
    url,
    route_key,
    target,
    menu_behavior,
    display_order,
    show_in_header,
    show_in_mobile,
    show_in_footer,
    status
)
SELECT
    id,
    NULL,
    'it-solutions',
    'ANCHOR',
    '/#it-solutions',
    'it-solutions',
    '_self',
    'DROPDOWN',
    40,
    1,
    1,
    0,
    'ACTIVE'
FROM website_menus
WHERE menu_code = 'PRIMARY'
ON DUPLICATE KEY UPDATE
    parent_id = VALUES(parent_id),
    link_type = VALUES(link_type),
    url = VALUES(url),
    route_key = VALUES(route_key),
    target = VALUES(target),
    menu_behavior = VALUES(menu_behavior),
    display_order = VALUES(display_order),
    show_in_header = VALUES(show_in_header),
    show_in_mobile = VALUES(show_in_mobile),
    show_in_footer = VALUES(show_in_footer),
    status = VALUES(status);


INSERT INTO website_menu_items (
    menu_id,
    parent_id,
    item_key,
    link_type,
    url,
    route_key,
    target,
    menu_behavior,
    display_order,
    show_in_header,
    show_in_mobile,
    show_in_footer,
    status
)
SELECT
    id,
    NULL,
    'projects',
    'ANCHOR',
    '/#projects',
    'projects',
    '_self',
    'LINK',
    50,
    1,
    1,
    0,
    'ACTIVE'
FROM website_menus
WHERE menu_code = 'PRIMARY'
ON DUPLICATE KEY UPDATE
    parent_id = VALUES(parent_id),
    link_type = VALUES(link_type),
    url = VALUES(url),
    route_key = VALUES(route_key),
    target = VALUES(target),
    menu_behavior = VALUES(menu_behavior),
    display_order = VALUES(display_order),
    show_in_header = VALUES(show_in_header),
    show_in_mobile = VALUES(show_in_mobile),
    show_in_footer = VALUES(show_in_footer),
    status = VALUES(status);


INSERT INTO website_menu_items (
    menu_id,
    parent_id,
    item_key,
    link_type,
    url,
    route_key,
    target,
    menu_behavior,
    display_order,
    show_in_header,
    show_in_mobile,
    show_in_footer,
    status
)
SELECT
    id,
    NULL,
    'careers',
    'ANCHOR',
    '/#careers',
    'careers',
    '_self',
    'LINK',
    60,
    1,
    1,
    0,
    'ACTIVE'
FROM website_menus
WHERE menu_code = 'PRIMARY'
ON DUPLICATE KEY UPDATE
    parent_id = VALUES(parent_id),
    link_type = VALUES(link_type),
    url = VALUES(url),
    route_key = VALUES(route_key),
    target = VALUES(target),
    menu_behavior = VALUES(menu_behavior),
    display_order = VALUES(display_order),
    show_in_header = VALUES(show_in_header),
    show_in_mobile = VALUES(show_in_mobile),
    show_in_footer = VALUES(show_in_footer),
    status = VALUES(status);


INSERT INTO website_menu_items (
    menu_id,
    parent_id,
    item_key,
    link_type,
    url,
    route_key,
    target,
    menu_behavior,
    display_order,
    show_in_header,
    show_in_mobile,
    show_in_footer,
    status
)
SELECT
    id,
    NULL,
    'contact',
    'ANCHOR',
    '/#contact',
    'contact',
    '_self',
    'LINK',
    70,
    1,
    1,
    0,
    'ACTIVE'
FROM website_menus
WHERE menu_code = 'PRIMARY'
ON DUPLICATE KEY UPDATE
    parent_id = VALUES(parent_id),
    link_type = VALUES(link_type),
    url = VALUES(url),
    route_key = VALUES(route_key),
    target = VALUES(target),
    menu_behavior = VALUES(menu_behavior),
    display_order = VALUES(display_order),
    show_in_header = VALUES(show_in_header),
    show_in_mobile = VALUES(show_in_mobile),
    show_in_footer = VALUES(show_in_footer),
    status = VALUES(status);


INSERT INTO website_menu_items (
    menu_id,
    parent_id,
    item_key,
    link_type,
    url,
    route_key,
    target,
    menu_behavior,
    display_order,
    show_in_header,
    show_in_mobile,
    show_in_footer,
    status
)
SELECT
    parent.menu_id,
    parent.id,
    child.item_key,
    child.link_type,
    child.url,
    child.route_key,
    '_self',
    'LINK',
    child.display_order,
    1,
    1,
    0,
    'ACTIVE'
FROM website_menu_items parent
CROSS JOIN (
    SELECT
        'trading' AS item_key,
        'ANCHOR' AS link_type,
        '/#trading' AS url,
        'trading' AS route_key,
        10 AS display_order

    UNION ALL

    SELECT
        'manufacturing',
        'ANCHOR',
        '/#manufacturing',
        'manufacturing',
        20

    UNION ALL

    SELECT
        'contracting',
        'ANCHOR',
        '/#contracting',
        'contracting',
        30

    UNION ALL

    SELECT
        'general-supplies',
        'ANCHOR',
        '/#general-supplies',
        'general-supplies',
        40
) child
WHERE parent.item_key = 'businesses'
ON DUPLICATE KEY UPDATE
    parent_id = VALUES(parent_id),
    link_type = VALUES(link_type),
    url = VALUES(url),
    route_key = VALUES(route_key),
    target = VALUES(target),
    menu_behavior = VALUES(menu_behavior),
    display_order = VALUES(display_order),
    show_in_header = VALUES(show_in_header),
    show_in_mobile = VALUES(show_in_mobile),
    show_in_footer = VALUES(show_in_footer),
    status = VALUES(status);


INSERT INTO website_menu_items (
    menu_id,
    parent_id,
    item_key,
    link_type,
    url,
    route_key,
    target,
    menu_behavior,
    display_order,
    show_in_header,
    show_in_mobile,
    show_in_footer,
    status
)
SELECT
    parent.menu_id,
    parent.id,
    child.item_key,
    child.link_type,
    child.url,
    child.route_key,
    '_self',
    'LINK',
    child.display_order,
    1,
    1,
    0,
    'ACTIVE'
FROM website_menu_items parent
CROSS JOIN (
    SELECT
        'erp-solutions' AS item_key,
        'ANCHOR' AS link_type,
        '/#erp-solutions' AS url,
        'erp-solutions' AS route_key,
        10 AS display_order

    UNION ALL

    SELECT
        'oracle-netsuite',
        'ANCHOR',
        '/#oracle-netsuite',
        'oracle-netsuite',
        20

    UNION ALL

    SELECT
        'microsoft-dynamics',
        'ANCHOR',
        '/#microsoft-dynamics',
        'microsoft-dynamics',
        30

    UNION ALL

    SELECT
        'hsd-erp-cloud',
        'ANCHOR',
        '/#hsd-erp-cloud',
        'hsd-erp-cloud',
        40

    UNION ALL

    SELECT
        'mobile-applications',
        'ANCHOR',
        '/#mobile-applications',
        'mobile-applications',
        50

    UNION ALL

    SELECT
        'cloud-solutions',
        'ANCHOR',
        '/#cloud-solutions',
        'cloud-solutions',
        60

    UNION ALL

    SELECT
        'it-infrastructure',
        'ANCHOR',
        '/#it-infrastructure',
        'it-infrastructure',
        70

    UNION ALL

    SELECT
        'managed-it-support',
        'ANCHOR',
        '/#managed-it-support',
        'managed-it-support',
        80
) child
WHERE parent.item_key = 'it-solutions'
ON DUPLICATE KEY UPDATE
    parent_id = VALUES(parent_id),
    link_type = VALUES(link_type),
    url = VALUES(url),
    route_key = VALUES(route_key),
    target = VALUES(target),
    menu_behavior = VALUES(menu_behavior),
    display_order = VALUES(display_order),
    show_in_header = VALUES(show_in_header),
    show_in_mobile = VALUES(show_in_mobile),
    show_in_footer = VALUES(show_in_footer),
    status = VALUES(status);


INSERT INTO website_menu_item_translations (
    menu_item_id,
    language_code,
    label,
    aria_label
)
SELECT
    item.id,
    translation.language_code,
    translation.label,
    translation.aria_label
FROM website_menu_items item
JOIN (
    SELECT 'home' item_key, 'en' language_code, 'Home' label, 'Go to homepage' aria_label
    UNION ALL SELECT 'home', 'ar', 'الرئيسية', 'الذهاب إلى الصفحة الرئيسية'

    UNION ALL SELECT 'about', 'en', 'About', 'Learn about Hidayath Deccan'
    UNION ALL SELECT 'about', 'ar', 'من نحن', 'تعرف على شركة هدايات دكن'

    UNION ALL SELECT 'businesses', 'en', 'Businesses', 'Explore our business divisions'
    UNION ALL SELECT 'businesses', 'ar', 'قطاعات الأعمال', 'استكشف قطاعات أعمالنا'

    UNION ALL SELECT 'it-solutions', 'en', 'IT Solutions', 'Explore our IT solutions'
    UNION ALL SELECT 'it-solutions', 'ar', 'حلول تقنية المعلومات', 'استكشف حلول تقنية المعلومات'

    UNION ALL SELECT 'projects', 'en', 'Projects', 'View our projects'
    UNION ALL SELECT 'projects', 'ar', 'المشاريع', 'عرض مشاريعنا'

    UNION ALL SELECT 'careers', 'en', 'Careers', 'Explore career opportunities'
    UNION ALL SELECT 'careers', 'ar', 'الوظائف', 'استكشف الفرص الوظيفية'

    UNION ALL SELECT 'contact', 'en', 'Contact', 'Contact Hidayath Deccan'
    UNION ALL SELECT 'contact', 'ar', 'اتصل بنا', 'تواصل مع شركة هدايات دكن'

    UNION ALL SELECT 'trading', 'en', 'Trading', 'Explore trading services'
    UNION ALL SELECT 'trading', 'ar', 'التجارة', 'استكشف خدمات التجارة'

    UNION ALL SELECT 'manufacturing', 'en', 'Manufacturing', 'Explore manufacturing services'
    UNION ALL SELECT 'manufacturing', 'ar', 'التصنيع', 'استكشف خدمات التصنيع'

    UNION ALL SELECT 'contracting', 'en', 'Contracting', 'Explore contracting services'
    UNION ALL SELECT 'contracting', 'ar', 'المقاولات', 'استكشف خدمات المقاولات'

    UNION ALL SELECT 'general-supplies', 'en', 'General Supplies', 'Explore general supplies'
    UNION ALL SELECT 'general-supplies', 'ar', 'التوريدات العامة', 'استكشف خدمات التوريدات العامة'

    UNION ALL SELECT 'erp-solutions', 'en', 'ERP Solutions', 'Explore ERP solutions'
    UNION ALL SELECT 'erp-solutions', 'ar', 'حلول تخطيط موارد المؤسسات', 'استكشف حلول تخطيط موارد المؤسسات'

    UNION ALL SELECT 'oracle-netsuite', 'en', 'Oracle NetSuite', 'Explore Oracle NetSuite services'
    UNION ALL SELECT 'oracle-netsuite', 'ar', 'أوراكل نت سويت', 'استكشف خدمات أوراكل نت سويت'

    UNION ALL SELECT 'microsoft-dynamics', 'en', 'Microsoft Dynamics 365', 'Explore Microsoft Dynamics 365'
    UNION ALL SELECT 'microsoft-dynamics', 'ar', 'مايكروسوفت دايناميكس 365', 'استكشف مايكروسوفت دايناميكس 365'

    UNION ALL SELECT 'hsd-erp-cloud', 'en', 'HSD ERP Cloud', 'Explore HSD ERP Cloud'
    UNION ALL SELECT 'hsd-erp-cloud', 'ar', 'نظام HSD ERP السحابي', 'استكشف نظام HSD ERP السحابي'

    UNION ALL SELECT 'mobile-applications', 'en', 'Mobile Applications', 'Explore mobile application services'
    UNION ALL SELECT 'mobile-applications', 'ar', 'تطبيقات الجوال', 'استكشف خدمات تطبيقات الجوال'

    UNION ALL SELECT 'cloud-solutions', 'en', 'Cloud Solutions', 'Explore cloud solutions'
    UNION ALL SELECT 'cloud-solutions', 'ar', 'الحلول السحابية', 'استكشف الحلول السحابية'

    UNION ALL SELECT 'it-infrastructure', 'en', 'IT Infrastructure', 'Explore IT infrastructure services'
    UNION ALL SELECT 'it-infrastructure', 'ar', 'البنية التحتية لتقنية المعلومات', 'استكشف خدمات البنية التحتية لتقنية المعلومات'

    UNION ALL SELECT 'managed-it-support', 'en', 'Managed IT Support', 'Explore managed IT support'
    UNION ALL SELECT 'managed-it-support', 'ar', 'الدعم التقني المُدار', 'استكشف خدمات الدعم التقني المُدار'
) translation
    ON translation.item_key = item.item_key
ON DUPLICATE KEY UPDATE
    label = VALUES(label),
    aria_label = VALUES(aria_label);
