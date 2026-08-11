-- Hidayath Deccan Website
-- M10.2C4 — Seed Home Business Divisions CMS
--
-- Scope:
--   Home page -> business_divisions section only.
--   Seeds exactly 10 BUSINESS_DIVISION items.
--   Seeds EN + AR translations for every item.
--   Seeds media only for the 8 division images that physically exist.
--
-- Missing physical images intentionally NOT seeded:
--   manpower-supply.webp
--   industrial-plastic-products.webp
--
-- The migration is intentionally idempotent.

SET NAMES utf8mb4;

START TRANSACTION;

SET @home_page_id := (
    SELECT p.id
    FROM website_pages p
    WHERE p.page_key = 'home'
    LIMIT 1
);

SET @business_divisions_section_id := (
    SELECT s.id
    FROM website_page_sections s
    WHERE s.page_id = @home_page_id
      AND s.section_key = 'business_divisions'
      AND s.section_type = 'BUSINESS_DIVISIONS'
    LIMIT 1
);

-- -----------------------------------------------------
-- Business Division items
-- -----------------------------------------------------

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
    @business_divisions_section_id,
    source.item_key,
    'BUSINESS_DIVISION',
    source.display_order,
    1,
    'PUBLISHED',
    JSON_OBJECT('slug', source.item_key),
    NOW()
FROM (
    SELECT 'trading' AS item_key, 10 AS display_order
    UNION ALL SELECT 'manufacturing', 20
    UNION ALL SELECT 'contracting', 30
    UNION ALL SELECT 'general-supplies', 40
    UNION ALL SELECT 'business-setup', 50
    UNION ALL SELECT 'visa-services', 60
    UNION ALL SELECT 'government-relations', 70
    UNION ALL SELECT 'technology-solutions', 80
    UNION ALL SELECT 'manpower-supply', 90
    UNION ALL SELECT 'industrial-plastic-products', 100
) AS source
WHERE @business_divisions_section_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM website_section_items existing
      WHERE existing.section_id = @business_divisions_section_id
        AND existing.item_key = source.item_key
  );

-- -----------------------------------------------------
-- English translations
-- -----------------------------------------------------

INSERT INTO website_section_item_translations (
    item_id,
    language_code,
    title,
    description,
    button_label,
    button_url,
    alt_text
)
SELECT
    item.id,
    'en',
    source.title,
    source.description,
    'Explore Division',
    CONCAT('/businesses/', source.item_key),
    source.alt_text
FROM (
    SELECT
        'trading' AS item_key,
        'Trading' AS title,
        'Reliable sourcing and distribution partnerships that connect quality products with growing markets.' AS description,
        'Trading and distribution operations of Hidayath Deccan Company' AS alt_text

    UNION ALL SELECT
        'manufacturing',
        'Manufacturing',
        'Quality-driven production capabilities built around efficiency, consistency and responsible growth.',
        'Manufacturing operations of Hidayath Deccan Company'

    UNION ALL SELECT
        'contracting',
        'Contracting',
        'Disciplined project delivery for commercial and industrial requirements across Saudi Arabia.',
        'Contracting and project delivery operations of Hidayath Deccan Company'

    UNION ALL SELECT
        'general-supplies',
        'General Supplies',
        'Dependable procurement solutions that keep organizations equipped, productive and prepared.',
        'General supplies and procurement services of Hidayath Deccan Company'

    UNION ALL SELECT
        'business-setup',
        'Business Setup',
        'Practical support for establishing and positioning businesses in the Saudi market.',
        'Business setup services of Hidayath Deccan Company'

    UNION ALL SELECT
        'visa-services',
        'Visa Services',
        'Professional coordination for business and workforce visa requirements with attentive guidance.',
        'Visa services of Hidayath Deccan Company'

    UNION ALL SELECT
        'government-relations',
        'Government Relations',
        'Experienced liaison support for clear, timely interaction with government entities and processes.',
        'Government relations services of Hidayath Deccan Company'

    UNION ALL SELECT
        'technology-solutions',
        'Technology Solutions',
        'Integrated ERP, cloud and infrastructure solutions that strengthen modern business operations.',
        'Technology solutions of Hidayath Deccan Company'

    UNION ALL SELECT
        'manpower-supply',
        'Manpower Supply',
        'Skilled, reliable and compliant workforce solutions tailored to support projects, facilities and business operations.',
        'Manpower supply services of Hidayath Deccan Company'

    UNION ALL SELECT
        'industrial-plastic-products',
        'Industrial & Plastic Products',
        'Quality industrial materials and plastic products supplied for manufacturing, construction and diverse commercial applications.',
        'Industrial and plastic products supplied by Hidayath Deccan Company'
) AS source
INNER JOIN website_section_items item
    ON item.section_id = @business_divisions_section_id
   AND item.item_key = source.item_key
WHERE NOT EXISTS (
    SELECT 1
    FROM website_section_item_translations existing
    WHERE existing.item_id = item.id
      AND existing.language_code = 'en'
);

-- -----------------------------------------------------
-- Arabic translations
-- -----------------------------------------------------

INSERT INTO website_section_item_translations (
    item_id,
    language_code,
    title,
    description,
    button_label,
    button_url,
    alt_text
)
SELECT
    item.id,
    'ar',
    source.title,
    source.description,
    'استكشف القطاع',
    CONCAT('/businesses/', source.item_key),
    source.alt_text
FROM (
    SELECT
        'trading' AS item_key,
        'التجارة' AS title,
        'شراكات موثوقة في التوريد والتوزيع تربط المنتجات عالية الجودة بالأسواق المتنامية.' AS description,
        'عمليات التجارة والتوزيع في شركة هداية ديكان' AS alt_text

    UNION ALL SELECT
        'manufacturing',
        'التصنيع',
        'قدرات إنتاجية قائمة على الجودة والكفاءة والاستمرارية والنمو المسؤول.',
        'عمليات التصنيع في شركة هداية ديكان'

    UNION ALL SELECT
        'contracting',
        'المقاولات',
        'تنفيذ منضبط للمشاريع لتلبية المتطلبات التجارية والصناعية في مختلف أنحاء المملكة العربية السعودية.',
        'عمليات المقاولات وتنفيذ المشاريع في شركة هداية ديكان'

    UNION ALL SELECT
        'general-supplies',
        'التوريدات العامة',
        'حلول توريد موثوقة تساعد المنشآت على الاستمرار في العمل بكفاءة وجاهزية وإنتاجية.',
        'خدمات التوريدات العامة والمشتريات في شركة هداية ديكان'

    UNION ALL SELECT
        'business-setup',
        'تأسيس الأعمال',
        'دعم عملي لتأسيس الشركات وتجهيزها للانطلاق والنمو في السوق السعودي.',
        'خدمات تأسيس الأعمال في شركة هداية ديكان'

    UNION ALL SELECT
        'visa-services',
        'خدمات التأشيرات',
        'تنسيق مهني لمتطلبات تأشيرات الأعمال والقوى العاملة مع متابعة دقيقة وإرشاد مستمر.',
        'خدمات التأشيرات في شركة هداية ديكان'

    UNION ALL SELECT
        'government-relations',
        'العلاقات الحكومية',
        'دعم متخصص للتواصل والمتابعة بكفاءة ووضوح مع الجهات الحكومية والإجراءات ذات الصلة.',
        'خدمات العلاقات الحكومية في شركة هداية ديكان'

    UNION ALL SELECT
        'technology-solutions',
        'الحلول التقنية',
        'حلول متكاملة لتخطيط موارد المؤسسات والحوسبة السحابية والبنية التحتية لتعزيز كفاءة الأعمال الحديثة.',
        'الحلول التقنية في شركة هداية ديكان'

    UNION ALL SELECT
        'manpower-supply',
        'توفير القوى العاملة',
        'حلول موثوقة ومتوافقة لتوفير القوى العاملة الماهرة بما يلائم احتياجات المشاريع والمنشآت وعمليات الأعمال.',
        'خدمات توفير القوى العاملة في شركة هداية ديكان'

    UNION ALL SELECT
        'industrial-plastic-products',
        'المنتجات الصناعية والبلاستيكية',
        'توريد مواد صناعية ومنتجات بلاستيكية عالية الجودة لقطاعات التصنيع والإنشاءات ومختلف الاستخدامات التجارية.',
        'المنتجات الصناعية والبلاستيكية المقدمة من شركة هداية ديكان'
) AS source
INNER JOIN website_section_items item
    ON item.section_id = @business_divisions_section_id
   AND item.item_key = source.item_key
WHERE NOT EXISTS (
    SELECT 1
    FROM website_section_item_translations existing
    WHERE existing.item_id = item.id
      AND existing.language_code = 'ar'
);

-- -----------------------------------------------------
-- Existing physical division media only
-- -----------------------------------------------------

INSERT INTO website_page_media (
    page_id,
    section_id,
    item_id,
    media_key,
    media_type,
    file_path,
    alt_text_en,
    alt_text_ar,
    display_order,
    is_enabled
)
SELECT
    @home_page_id,
    @business_divisions_section_id,
    item.id,
    'image',
    'IMAGE',
    source.file_path,
    source.alt_text_en,
    source.alt_text_ar,
    10,
    1
FROM (
    SELECT
        'trading' AS item_key,
        '/assets/images/divisions/trading.webp' AS file_path,
        'Trading and distribution operations of Hidayath Deccan Company' AS alt_text_en,
        'عمليات التجارة والتوزيع في شركة هداية ديكان' AS alt_text_ar

    UNION ALL SELECT
        'manufacturing',
        '/assets/images/divisions/manufacturing.webp',
        'Manufacturing operations of Hidayath Deccan Company',
        'عمليات التصنيع في شركة هداية ديكان'

    UNION ALL SELECT
        'contracting',
        '/assets/images/divisions/contracting.webp',
        'Contracting and project delivery operations of Hidayath Deccan Company',
        'عمليات المقاولات وتنفيذ المشاريع في شركة هداية ديكان'

    UNION ALL SELECT
        'general-supplies',
        '/assets/images/divisions/general-supplies.webp',
        'General supplies and procurement services of Hidayath Deccan Company',
        'خدمات التوريدات العامة والمشتريات في شركة هداية ديكان'

    UNION ALL SELECT
        'business-setup',
        '/assets/images/divisions/business-setup.webp',
        'Business setup services of Hidayath Deccan Company',
        'خدمات تأسيس الأعمال في شركة هداية ديكان'

    UNION ALL SELECT
        'visa-services',
        '/assets/images/divisions/visa-services.webp',
        'Visa services of Hidayath Deccan Company',
        'خدمات التأشيرات في شركة هداية ديكان'

    UNION ALL SELECT
        'government-relations',
        '/assets/images/divisions/government-relations.webp',
        'Government relations services of Hidayath Deccan Company',
        'خدمات العلاقات الحكومية في شركة هداية ديكان'

    UNION ALL SELECT
        'technology-solutions',
        '/assets/images/divisions/technology-solutions.webp',
        'Technology solutions of Hidayath Deccan Company',
        'الحلول التقنية في شركة هداية ديكان'
) AS source
INNER JOIN website_section_items item
    ON item.section_id = @business_divisions_section_id
   AND item.item_key = source.item_key
WHERE @home_page_id IS NOT NULL
  AND @business_divisions_section_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM website_page_media existing
      WHERE existing.page_id = @home_page_id
        AND existing.section_id = @business_divisions_section_id
        AND existing.item_id = item.id
        AND existing.media_key = 'image'
  );

COMMIT;