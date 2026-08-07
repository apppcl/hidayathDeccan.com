-- M10.2A1 — Seed Home Hero CMS
-- Generated from the approved hard-coded Hero source.
-- Target database must be verified externally before execution.

START TRANSACTION;

INSERT INTO website_page_section_translations (
    section_id,
    language_code,
    kicker,
    heading,
    subheading,
    body,
    button_label,
    button_url,
    extra_json
)
SELECT
    s.id,
    seed.language_code,
    seed.kicker,
    seed.heading,
    seed.subheading,
    seed.body,
    seed.button_label,
    seed.button_url,
    seed.extra_json
FROM website_page_sections s
INNER JOIN website_pages p
    ON p.id = s.page_id
CROSS JOIN (
    SELECT
        'en' AS language_code,
        'Hidayath Deccan Company' AS kicker,
        'Building Saudi Arabia''s' AS heading,
        'Future with Excellence' AS subheading,
        NULL AS body,
        'Request Quote' AS button_label,
        NULL AS button_url,
        '{"business_lines":[["Trading","Manufacturing","Contracting","General Supplies"],["IT Solutions","ERP","Cloud","Infrastructure"]],"secondary_cta":{"label":"Explore Businesses","url":"#businesses"}}' AS extra_json

    UNION ALL

    SELECT
        'ar',
        'Hidayath Deccan Company',
        'Building Saudi Arabia''s',
        'Future with Excellence',
        NULL,
        'Request Quote',
        NULL,
        '{"business_lines":[["Trading","Manufacturing","Contracting","General Supplies"],["IT Solutions","ERP","Cloud","Infrastructure"]],"secondary_cta":{"label":"Explore Businesses","url":"#businesses"}}'
) seed
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
ON DUPLICATE KEY UPDATE
    kicker = VALUES(kicker),
    heading = VALUES(heading),
    subheading = VALUES(subheading),
    body = VALUES(body),
    button_label = VALUES(button_label),
    button_url = VALUES(button_url),
    extra_json = VALUES(extra_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_section_items (
    section_id,
    item_key,
    item_type,
    display_order,
    is_enabled,
    status,
    settings_json,
    published_at
)
SELECT
    s.id,
    'scene_01',
    'HERO_SCENE',
    10,
    1,
    'PUBLISHED',
    '{"main":{"width":1200,"height":798},"support_1":{"width":1200,"height":800},"support_2":{"width":1200,"height":750}}',
    NOW()
FROM website_page_sections s
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
ON DUPLICATE KEY UPDATE
    item_type = VALUES(item_type),
    display_order = VALUES(display_order),
    is_enabled = VALUES(is_enabled),
    status = VALUES(status),
    settings_json = VALUES(settings_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_section_item_translations (
    item_id,
    language_code,
    title,
    description,
    extra_json
)
SELECT
    i.id,
    'en',
    'Industrial Delivery',
    'Integrated contracting, manufacturing and trading capabilities.',
    '{"main_label":"Contracting","support_1_label":"Manufacturing","support_2_label":"Trading","main_alt":"Contracting team delivering a major industrial project","support_1_alt":"Modern manufacturing operations","support_2_alt":"International trading and logistics operations"}'
FROM website_section_items i
INNER JOIN website_page_sections s
    ON s.id = i.section_id
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_01'
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    extra_json = VALUES(extra_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_section_item_translations (
    item_id,
    language_code,
    title,
    description,
    extra_json
)
SELECT
    i.id,
    'ar',
    'التنفيذ الصناعي',
    'قدرات متكاملة في المقاولات والتصنيع والتجارة.',
    '{"main_label":"المقاولات","support_1_label":"التصنيع","support_2_label":"التجارة","main_alt":"فريق مقاولات ينفذ مشروعًا صناعيًا كبيرًا","support_1_alt":"عمليات تصنيع حديثة","support_2_alt":"عمليات التجارة والخدمات اللوجستية الدولية"}'
FROM website_section_items i
INNER JOIN website_page_sections s
    ON s.id = i.section_id
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_01'
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    extra_json = VALUES(extra_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'main',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-01-contracting-main.webp',
    10,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_01'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'main'
    );

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'support_1',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-01-manufacturing-support.webp',
    20,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_01'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'support_1'
    );

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'support_2',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-01-trading-support.webp',
    30,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_01'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'support_2'
    );

INSERT INTO website_section_items (
    section_id,
    item_key,
    item_type,
    display_order,
    is_enabled,
    status,
    settings_json,
    published_at
)
SELECT
    s.id,
    'scene_02',
    'HERO_SCENE',
    20,
    1,
    'PUBLISHED',
    '{"main":{"width":1200,"height":800},"support_1":{"width":1200,"height":768},"support_2":{"width":1200,"height":800}}',
    NOW()
FROM website_page_sections s
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
ON DUPLICATE KEY UPDATE
    item_type = VALUES(item_type),
    display_order = VALUES(display_order),
    is_enabled = VALUES(is_enabled),
    status = VALUES(status),
    settings_json = VALUES(settings_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_section_item_translations (
    item_id,
    language_code,
    title,
    description,
    extra_json
)
SELECT
    i.id,
    'en',
    'Saudi Business Enablement',
    'Practical support for establishing and operating businesses in Saudi Arabia.',
    '{"main_label":"Business Setup","support_1_label":"Government Relations","support_2_label":"Visa Services","main_alt":"Business professionals planning a Saudi market launch","support_1_alt":"Government relations support in Saudi Arabia","support_2_alt":"Professional visa services coordination"}'
FROM website_section_items i
INNER JOIN website_page_sections s
    ON s.id = i.section_id
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_02'
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    extra_json = VALUES(extra_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_section_item_translations (
    item_id,
    language_code,
    title,
    description,
    extra_json
)
SELECT
    i.id,
    'ar',
    'تمكين الأعمال في المملكة',
    'دعم عملي لتأسيس الأعمال وتشغيلها في المملكة العربية السعودية.',
    '{"main_label":"تأسيس الأعمال","support_1_label":"العلاقات الحكومية","support_2_label":"خدمات التأشيرات","main_alt":"متخصصون يخططون لإطلاق أعمال في السوق السعودي","support_1_alt":"دعم العلاقات الحكومية في المملكة العربية السعودية","support_2_alt":"تنسيق مهني لخدمات التأشيرات"}'
FROM website_section_items i
INNER JOIN website_page_sections s
    ON s.id = i.section_id
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_02'
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    extra_json = VALUES(extra_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'main',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-02-business-setup-main.webp',
    10,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_02'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'main'
    );

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'support_1',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-02-government-relations-support.webp',
    20,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_02'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'support_1'
    );

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'support_2',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-02-visa-services-support.webp',
    30,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_02'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'support_2'
    );

INSERT INTO website_section_items (
    section_id,
    item_key,
    item_type,
    display_order,
    is_enabled,
    status,
    settings_json,
    published_at
)
SELECT
    s.id,
    'scene_03',
    'HERO_SCENE',
    30,
    1,
    'PUBLISHED',
    '{"main":{"width":1200,"height":800},"support_1":{"width":1200,"height":800},"support_2":{"width":1200,"height":800}}',
    NOW()
FROM website_page_sections s
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
ON DUPLICATE KEY UPDATE
    item_type = VALUES(item_type),
    display_order = VALUES(display_order),
    is_enabled = VALUES(is_enabled),
    status = VALUES(status),
    settings_json = VALUES(settings_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_section_item_translations (
    item_id,
    language_code,
    title,
    description,
    extra_json
)
SELECT
    i.id,
    'en',
    'Technology & Commerce',
    'Modern technology, sourcing and supply solutions for growing organizations.',
    '{"main_label":"Technology Solutions","support_1_label":"Trading","support_2_label":"General Supplies","main_alt":"Technology specialists supporting modern commerce","support_1_alt":"Coordinated commercial trading activity","support_2_alt":"Organized general supplies operation"}'
FROM website_section_items i
INNER JOIN website_page_sections s
    ON s.id = i.section_id
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_03'
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    extra_json = VALUES(extra_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_section_item_translations (
    item_id,
    language_code,
    title,
    description,
    extra_json
)
SELECT
    i.id,
    'ar',
    'التقنية والتجارة',
    'حلول حديثة في التقنية والتوريد والإمداد لدعم نمو المنشآت.',
    '{"main_label":"الحلول التقنية","support_1_label":"التجارة","support_2_label":"التوريدات العامة","main_alt":"متخصصون في التقنية يدعمون التجارة الحديثة","support_1_alt":"نشاط تجاري منسق","support_2_alt":"عمليات منظمة للتوريدات العامة"}'
FROM website_section_items i
INNER JOIN website_page_sections s
    ON s.id = i.section_id
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_03'
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    extra_json = VALUES(extra_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'main',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-03-technology-main.webp',
    10,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_03'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'main'
    );

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'support_1',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-03-trading-support.webp',
    20,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_03'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'support_1'
    );

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'support_2',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-03-general-supplies-support.webp',
    30,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_03'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'support_2'
    );

INSERT INTO website_section_items (
    section_id,
    item_key,
    item_type,
    display_order,
    is_enabled,
    status,
    settings_json,
    published_at
)
SELECT
    s.id,
    'scene_04',
    'HERO_SCENE',
    40,
    1,
    'PUBLISHED',
    '{"main":{"width":1200,"height":800},"support_1":{"width":1200,"height":800},"support_2":{"width":1200,"height":800}}',
    NOW()
FROM website_page_sections s
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
ON DUPLICATE KEY UPDATE
    item_type = VALUES(item_type),
    display_order = VALUES(display_order),
    is_enabled = VALUES(is_enabled),
    status = VALUES(status),
    settings_json = VALUES(settings_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_section_item_translations (
    item_id,
    language_code,
    title,
    description,
    extra_json
)
SELECT
    i.id,
    'en',
    'Workforce & Operations',
    'Reliable workforce and operational support for projects and organizations.',
    '{"main_label":"Manpower Supply","support_1_label":"Workforce Solutions","support_2_label":"Operational Supplies","main_alt":"Skilled workforce supporting industrial operations","support_1_alt":"Workforce professionals prepared for project delivery","support_2_alt":"Operational supplies prepared for delivery"}'
FROM website_section_items i
INNER JOIN website_page_sections s
    ON s.id = i.section_id
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_04'
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    extra_json = VALUES(extra_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_section_item_translations (
    item_id,
    language_code,
    title,
    description,
    extra_json
)
SELECT
    i.id,
    'ar',
    'القوى العاملة والعمليات',
    'دعم موثوق للقوى العاملة والعمليات للمشاريع والمنشآت.',
    '{"main_label":"توريد القوى العاملة","support_1_label":"حلول القوى العاملة","support_2_label":"التوريدات التشغيلية","main_alt":"قوى عاملة ماهرة تدعم العمليات الصناعية","support_1_alt":"كوادر مهنية مستعدة لتنفيذ المشاريع","support_2_alt":"توريدات تشغيلية مجهزة للتسليم"}'
FROM website_section_items i
INNER JOIN website_page_sections s
    ON s.id = i.section_id
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_04'
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    extra_json = VALUES(extra_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'main',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-04-manpower-main.webp',
    10,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_04'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'main'
    );

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'support_1',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-04-manpower-support.webp',
    20,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_04'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'support_1'
    );

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'support_2',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-04-supplies-support.webp',
    30,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_04'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'support_2'
    );

INSERT INTO website_section_items (
    section_id,
    item_key,
    item_type,
    display_order,
    is_enabled,
    status,
    settings_json,
    published_at
)
SELECT
    s.id,
    'scene_05',
    'HERO_SCENE',
    50,
    1,
    'PUBLISHED',
    '{"main":{"width":1200,"height":800},"support_1":{"width":1200,"height":800},"support_2":{"width":1200,"height":800}}',
    NOW()
FROM website_page_sections s
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
ON DUPLICATE KEY UPDATE
    item_type = VALUES(item_type),
    display_order = VALUES(display_order),
    is_enabled = VALUES(is_enabled),
    status = VALUES(status),
    settings_json = VALUES(settings_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_section_item_translations (
    item_id,
    language_code,
    title,
    description,
    extra_json
)
SELECT
    i.id,
    'en',
    'Supply Chain & Infrastructure',
    'Coordinated supply, trading and technology capabilities for business continuity.',
    '{"main_label":"Supply Chain","support_1_label":"Trading","support_2_label":"Technology","main_alt":"Integrated logistics and supply chain operations","support_1_alt":"Trading network supporting business continuity","support_2_alt":"Technology infrastructure supporting connected operations"}'
FROM website_section_items i
INNER JOIN website_page_sections s
    ON s.id = i.section_id
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_05'
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    extra_json = VALUES(extra_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_section_item_translations (
    item_id,
    language_code,
    title,
    description,
    extra_json
)
SELECT
    i.id,
    'ar',
    'سلاسل الإمداد والبنية التحتية',
    'قدرات مترابطة في الإمداد والتجارة والتقنية لدعم استمرارية الأعمال.',
    '{"main_label":"سلاسل الإمداد","support_1_label":"التجارة","support_2_label":"التقنية","main_alt":"عمليات متكاملة للخدمات اللوجستية وسلاسل الإمداد","support_1_alt":"شبكة تجارية تدعم استمرارية الأعمال","support_2_alt":"بنية تقنية تدعم العمليات المترابطة"}'
FROM website_section_items i
INNER JOIN website_page_sections s
    ON s.id = i.section_id
INNER JOIN website_pages p
    ON p.id = s.page_id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_05'
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    extra_json = VALUES(extra_json),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'main',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-05-supply-chain-main.webp',
    10,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_05'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'main'
    );

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'support_1',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-05-trading-support.webp',
    20,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_05'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'support_1'
    );

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    display_order,
    is_enabled
)
SELECT
    p.id,
    s.id,
    i.id,
    'support_2',
    'IMAGE',
    '/assets/images/hero-slides-webp/scene-05-technology-support.webp',
    30,
    1
FROM website_pages p
INNER JOIN website_page_sections s
    ON s.page_id = p.id
INNER JOIN website_section_items i
    ON i.section_id = s.id
WHERE
    p.page_key = 'home'
    AND s.section_key = 'hero'
    AND i.item_key = 'scene_05'
    AND NOT EXISTS (
        SELECT 1
        FROM website_page_media existing
        WHERE
            existing.item_id = i.id
            AND existing.media_key = 'support_2'
    );

COMMIT;
