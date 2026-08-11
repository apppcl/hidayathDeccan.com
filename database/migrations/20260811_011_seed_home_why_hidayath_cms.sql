-- Hidayath Deccan Website
-- M10.2C — Seed Home Why Hidayath Deccan CMS
--
-- Reuses the existing home / why_hidayath / WHY_HIDAYATH section.
-- Inserts only missing records so legitimate CMS edits survive reruns.

SET NAMES utf8mb4;

START TRANSACTION;

SET @home_page_id := (
    SELECT p.id
    FROM website_pages p
    WHERE p.page_key = 'home'
    LIMIT 1
);

SET @why_hidayath_section_id := (
    SELECT s.id
    FROM website_page_sections s
    WHERE s.page_id = @home_page_id
      AND s.section_key = 'why_hidayath'
      AND s.section_type = 'WHY_HIDAYATH'
    LIMIT 1
);

INSERT INTO website_page_section_translations (
    section_id,
    language_code,
    kicker,
    heading,
    body,
    extra_json
)
SELECT
    @why_hidayath_section_id,
    source.language_code,
    source.kicker,
    source.heading,
    source.body,
    source.extra_json
FROM (
    SELECT
        'en' AS language_code,
        'Why Hidayath Deccan' AS kicker,
        'A Trusted Partner for Integrated Business Growth' AS heading,
        'Hidayath Deccan brings together industry knowledge, operational capability and technology-driven solutions to help organizations establish, operate and grow with confidence in Saudi Arabia.' AS body,
        JSON_OBJECT(
            'visual_eyebrow', 'Multi-sector capability',
            'visual_label', 'Integrated Capabilities. One Trusted Partner.'
        ) AS extra_json

    UNION ALL

    SELECT
        'ar',
        'لماذا هداية الدكن',
        'شريك موثوق لنمو الأعمال المتكامل',
        'تجمع شركة هداية الدكن بين المعرفة بالسوق والقدرات التشغيلية والحلول المدعومة بالتقنية لمساعدة المنشآت على التأسيس والتشغيل والنمو بثقة في المملكة العربية السعودية.',
        JSON_OBJECT(
            'visual_eyebrow', 'قدرات متعددة القطاعات',
            'visual_label', 'قدرات متكاملة. شريك واحد موثوق.'
        )
) AS source
WHERE @why_hidayath_section_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM website_page_section_translations existing
      WHERE existing.section_id = @why_hidayath_section_id
        AND existing.language_code = source.language_code
  );

INSERT INTO website_section_items (
    section_id,
    item_key,
    item_type,
    display_order,
    is_enabled,
    status,
    published_at
)
SELECT
    @why_hidayath_section_id,
    source.item_key,
    'WHY_STRENGTH',
    source.display_order,
    1,
    'PUBLISHED',
    NOW()
FROM (
    SELECT 'saudi-market' AS item_key, 10 AS display_order
    UNION ALL SELECT 'integrated-solutions', 20
    UNION ALL SELECT 'quality-compliance', 30
    UNION ALL SELECT 'technology-delivery', 40
    UNION ALL SELECT 'reliable-execution', 50
    UNION ALL SELECT 'partnership', 60
) AS source
WHERE @why_hidayath_section_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM website_section_items existing
      WHERE existing.section_id = @why_hidayath_section_id
        AND existing.item_key = source.item_key
  );

INSERT INTO website_section_item_translations (
    item_id,
    language_code,
    title,
    description
)
SELECT
    item.id,
    source.language_code,
    source.title,
    source.description
FROM (
    SELECT
        'saudi-market' AS item_key,
        'en' AS language_code,
        'Saudi Market Expertise' AS title,
        'Practical understanding of the Kingdom’s business environment, regulations and market requirements.' AS description
    UNION ALL SELECT 'saudi-market', 'ar', 'خبرة بالسوق السعودي', 'فهم عملي لبيئة الأعمال في المملكة ومتطلباتها التنظيمية واحتياجات السوق.'

    UNION ALL SELECT 'integrated-solutions', 'en', 'Integrated Business Solutions', 'Coordinated services across trading, manufacturing, contracting, technology and business support.'
    UNION ALL SELECT 'integrated-solutions', 'ar', 'حلول أعمال متكاملة', 'خدمات مترابطة تشمل التجارة والتصنيع والمقاولات والتقنية ودعم الأعمال.'

    UNION ALL SELECT 'quality-compliance', 'en', 'Quality & Compliance', 'Responsible delivery aligned with professional standards, regulatory expectations and client requirements.'
    UNION ALL SELECT 'quality-compliance', 'ar', 'الجودة والامتثال', 'تنفيذ مسؤول يراعي المعايير المهنية والمتطلبات التنظيمية واحتياجات العملاء.'

    UNION ALL SELECT 'technology-delivery', 'en', 'Technology-Driven Delivery', 'Modern systems, digital tools and practical innovation that improve visibility, efficiency and control.'
    UNION ALL SELECT 'technology-delivery', 'ar', 'تنفيذ مدعوم بالتقنية', 'أنظمة حديثة وأدوات رقمية وابتكار عملي يعزز الكفاءة والوضوح والتحكم.'

    UNION ALL SELECT 'reliable-execution', 'en', 'Reliable Execution', 'Structured planning, accountable coordination and disciplined delivery across every engagement.'
    UNION ALL SELECT 'reliable-execution', 'ar', 'تنفيذ موثوق', 'تخطيط منظم وتنسيق مسؤول وتنفيذ منضبط في مختلف مراحل العمل.'

    UNION ALL SELECT 'partnership', 'en', 'Long-Term Partnership', 'A relationship-focused approach built around trust, responsiveness and sustainable client success.'
    UNION ALL SELECT 'partnership', 'ar', 'شراكة طويلة الأمد', 'نهج يركز على بناء علاقات مستدامة قائمة على الثقة والاستجابة ونجاح العملاء.'
) AS source
INNER JOIN website_section_items item
    ON item.section_id = @why_hidayath_section_id
   AND item.item_key = source.item_key
   AND item.item_type = 'WHY_STRENGTH'
WHERE NOT EXISTS (
    SELECT 1
    FROM website_section_item_translations existing
    WHERE existing.item_id = item.id
      AND existing.language_code = source.language_code
);

COMMIT;
