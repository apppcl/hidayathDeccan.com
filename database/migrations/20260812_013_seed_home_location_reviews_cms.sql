-- Hidayath Deccan Website
-- M10.2E — Seed Home Location & Google Reviews CMS

SET NAMES utf8mb4;

START TRANSACTION;

SET @home_page_id := (
    SELECT page.id
    FROM website_pages page
    WHERE page.page_key = 'home'
    LIMIT 1
);

UPDATE website_page_sections section
INNER JOIN website_pages page ON page.id = section.page_id
SET
    section.display_order = 70,
    section.updated_at = CURRENT_TIMESTAMP
WHERE page.page_key = 'home'
  AND section.section_key = 'cta'
  AND section.section_type = 'CTA'
  AND section.display_order = 60;

INSERT INTO website_page_sections (
    page_id,
    section_key,
    section_type,
    display_order,
    is_enabled,
    status,
    settings_json,
    published_at
)
SELECT
    @home_page_id,
    'location_reviews',
    'LOCATION_REVIEWS',
    60,
    1,
    'PUBLISHED',
    JSON_OBJECT(
        'google_place_id', '',
        'review_limit', 3,
        'cache_duration_minutes', 360,
        'location_name_en', 'Hidayath Deccan',
        'location_name_ar', 'هيدايث ديكان',
        'address_en', 'Riyadh, Saudi Arabia',
        'address_ar', 'الرياض، المملكة العربية السعودية',
        'get_directions_label_en', 'Get Directions',
        'get_directions_label_ar', 'الحصول على الاتجاهات',
        'read_reviews_label_en', 'Read All Reviews',
        'read_reviews_label_ar', 'عرض جميع التقييمات'
    ),
    CURRENT_TIMESTAMP
WHERE @home_page_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM website_page_sections existing
      WHERE existing.page_id = @home_page_id
        AND existing.section_key = 'location_reviews'
  );

SET @home_location_reviews_section_id := (
    SELECT section.id
    FROM website_page_sections section
    INNER JOIN website_pages page ON page.id = section.page_id
    WHERE page.page_key = 'home'
      AND section.section_key = 'location_reviews'
      AND section.section_type = 'LOCATION_REVIEWS'
    LIMIT 1
);

UPDATE website_page_sections
SET settings_json = JSON_OBJECT(
    'google_place_id', '',
    'review_limit', 3,
    'cache_duration_minutes', 360,
    'location_name_en', 'Hidayath Deccan',
    'location_name_ar', 'هيدايث ديكان',
    'address_en', 'Riyadh, Saudi Arabia',
    'address_ar', 'الرياض، المملكة العربية السعودية',
    'get_directions_label_en', 'Get Directions',
    'get_directions_label_ar', 'الحصول على الاتجاهات',
    'read_reviews_label_en', 'Read All Reviews',
    'read_reviews_label_ar', 'عرض جميع التقييمات'
)
WHERE id = @home_location_reviews_section_id
  AND section_key = 'location_reviews'
  AND section_type = 'LOCATION_REVIEWS'
  AND (settings_json IS NULL OR TRIM(settings_json) = '');

INSERT INTO website_page_section_translations (
    section_id,
    language_code,
    kicker,
    heading,
    subheading
)
SELECT
    @home_location_reviews_section_id,
    source.language_code,
    source.kicker,
    source.heading,
    source.subheading
FROM (
    SELECT
        'en' AS language_code,
        'Location & Reviews' AS kicker,
        'Visit Hidayath Deccan' AS heading,
        'Find our Riyadh location and see what customers are saying about their experience with Hidayath Deccan.' AS subheading

    UNION ALL

    SELECT
        'ar',
        'الموقع والتقييمات',
        'تفضل بزيارة هيدايث ديكان',
        'تعرّف على موقعنا في الرياض واطّلع على تقييمات العملاء وتجاربهم مع هيدايث ديكان.'
) AS source
WHERE @home_location_reviews_section_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM website_page_section_translations existing
      WHERE existing.section_id = @home_location_reviews_section_id
        AND existing.language_code = source.language_code
  );

COMMIT;
