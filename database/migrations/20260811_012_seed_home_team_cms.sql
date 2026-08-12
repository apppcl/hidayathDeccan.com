-- Hidayath Deccan Website
-- M10.2D — Seed Home Team Showcase CMS
--
-- Reuses only the existing home / team / TEAM_SHOWCASE section.
-- Inserts missing translations and initializes missing settings without
-- overwriting legitimate CMS edits.

SET NAMES utf8mb4;

START TRANSACTION;

SET @home_team_section_id := (
    SELECT section.id
    FROM website_page_sections section
    INNER JOIN website_pages page
        ON page.id = section.page_id
    WHERE page.page_key = 'home'
      AND section.section_key = 'team'
      AND section.section_type = 'TEAM_SHOWCASE'
    LIMIT 1
);

UPDATE website_page_sections
SET settings_json = CASE
    WHEN settings_json IS NULL OR TRIM(settings_json) = '' THEN JSON_OBJECT('display_limit', 0, 'carousel_speed', 3)
    WHEN JSON_TYPE(JSON_EXTRACT(settings_json, '$.display_limit')) IS NULL
      AND JSON_TYPE(JSON_EXTRACT(settings_json, '$.carousel_speed')) IS NULL THEN JSON_SET(settings_json, '$.display_limit', 0, '$.carousel_speed', 3)
    WHEN JSON_TYPE(JSON_EXTRACT(settings_json, '$.display_limit')) IS NULL THEN JSON_SET(settings_json, '$.display_limit', 0)
    WHEN JSON_TYPE(JSON_EXTRACT(settings_json, '$.carousel_speed')) IS NULL THEN JSON_SET(settings_json, '$.carousel_speed', 3)
    ELSE settings_json
END
WHERE id = @home_team_section_id
  AND section_key = 'team'
  AND section_type = 'TEAM_SHOWCASE';

INSERT INTO website_page_section_translations (
    section_id,
    language_code,
    kicker,
    heading,
    subheading
)
SELECT
    @home_team_section_id,
    source.language_code,
    source.kicker,
    source.heading,
    source.subheading
FROM (
    SELECT
        'en' AS language_code,
        'Our People' AS kicker,
        'Meet Our Team' AS heading,
        'Meet the professionals driving Hidayath Deccan forward through experience, commitment and service excellence.' AS subheading

    UNION ALL

    SELECT
        'ar',
        'فريقنا',
        'تعرّف على فريقنا',
        'تعرّف على الخبرات التي تقود هداية الدكن إلى الأمام من خلال الخبرة والالتزام والتميّز في الخدمة.'
) AS source
WHERE @home_team_section_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM website_page_section_translations existing
      WHERE existing.section_id = @home_team_section_id
        AND existing.language_code = source.language_code
  );

COMMIT;
