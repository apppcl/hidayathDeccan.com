-- Hidayath Deccan Website
-- M10.2F — Seed Home Call to Action CMS

SET NAMES utf8mb4;

START TRANSACTION;

SET @home_cta_section_id := (
    SELECT section.id
    FROM website_page_sections section
    INNER JOIN website_pages page ON page.id = section.page_id
    WHERE page.page_key = 'home'
      AND section.section_key = 'cta'
      AND section.section_type = 'CTA'
    LIMIT 1
);

UPDATE website_page_sections
SET
    settings_json = JSON_OBJECT(
        'phone', '+966114032946',
        'whatsapp', '',
        'linkedin_url', '',
        'x_url', '',
        'instagram_url', '',
        'facebook_url', '',
        'youtube_url', ''
    ),
    updated_at = CURRENT_TIMESTAMP
WHERE id = @home_cta_section_id
  AND section_key = 'cta'
  AND section_type = 'CTA'
  AND (
      settings_json IS NULL
      OR TRIM(settings_json) = ''
  );

INSERT INTO website_page_section_translations (
    section_id,
    language_code,
    kicker,
    heading,
    body,
    button_label,
    button_url,
    extra_json
)
SELECT
    @home_cta_section_id,
    source.language_code,
    source.kicker,
    source.heading,
    source.body,
    source.button_label,
    source.button_url,
    source.extra_json
FROM (
    SELECT
        'en' AS language_code,
        'Let''s Work Together' AS kicker,
        'Ready to Build What''s Next?' AS heading,
        'Partner with Hidayath Deccan for reliable trading, manufacturing, contracting, general supplies and integrated business solutions across Saudi Arabia.' AS body,
        'Request a Quote' AS button_label,
        '/contact/?subject=quote' AS button_url,
        JSON_OBJECT(
            'secondary_cta_label', 'Contact Us',
            'secondary_cta_url', '/contact/'
        ) AS extra_json

    UNION ALL

    SELECT
        'ar',
        'لنعمل معاً',
        'هل أنتم مستعدون لبناء الخطوة القادمة؟',
        'شاركوا هيدايث ديكان للحصول على حلول موثوقة في التجارة والتصنيع والمقاولات والتوريدات العامة وحلول الأعمال المتكاملة في المملكة العربية السعودية.',
        'طلب عرض سعر',
        '/contact/?subject=quote',
        JSON_OBJECT(
            'secondary_cta_label', 'تواصل معنا',
            'secondary_cta_url', '/contact/'
        )
) AS source
WHERE @home_cta_section_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM website_page_section_translations existing
      WHERE existing.section_id = @home_cta_section_id
        AND existing.language_code = source.language_code
  );

COMMIT;

