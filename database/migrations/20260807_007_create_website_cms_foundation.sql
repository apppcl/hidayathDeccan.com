SET NAMES utf8mb4;
SET time_zone = '+03:00';

CREATE TABLE IF NOT EXISTS website_pages (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    page_key VARCHAR(100) NOT NULL,
    slug VARCHAR(160) NOT NULL,
    template_key VARCHAR(100) NOT NULL,
    status ENUM('DRAFT','PUBLISHED','INACTIVE') NOT NULL DEFAULT 'DRAFT',
    is_homepage TINYINT(1) NOT NULL DEFAULT 0,
    published_at DATETIME NULL,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_website_pages_page_key (page_key),
    UNIQUE KEY uq_website_pages_slug (slug),
    KEY idx_website_pages_status (status),
    KEY idx_website_pages_homepage (is_homepage)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_page_translations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    page_id BIGINT UNSIGNED NOT NULL,
    language_code ENUM('en','ar') NOT NULL,
    title VARCHAR(255) NOT NULL,
    meta_title VARCHAR(255) NULL,
    meta_description VARCHAR(500) NULL,
    canonical_url VARCHAR(500) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_website_page_translations_page_language (
        page_id,
        language_code
    ),
    CONSTRAINT fk_website_page_translations_page
        FOREIGN KEY (page_id)
        REFERENCES website_pages(id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_page_sections (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    page_id BIGINT UNSIGNED NOT NULL,
    section_key VARCHAR(100) NOT NULL,
    section_type VARCHAR(100) NOT NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_enabled TINYINT(1) NOT NULL DEFAULT 1,
    status ENUM('DRAFT','PUBLISHED','INACTIVE') NOT NULL DEFAULT 'DRAFT',
    settings_json LONGTEXT NULL,
    published_at DATETIME NULL,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_website_page_sections_page_key (
        page_id,
        section_key
    ),
    KEY idx_website_page_sections_page_order (
        page_id,
        display_order
    ),
    KEY idx_website_page_sections_status (
        status,
        is_enabled
    ),
    CONSTRAINT fk_website_page_sections_page
        FOREIGN KEY (page_id)
        REFERENCES website_pages(id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_page_section_translations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    section_id BIGINT UNSIGNED NOT NULL,
    language_code ENUM('en','ar') NOT NULL,
    kicker VARCHAR(255) NULL,
    heading VARCHAR(500) NULL,
    subheading VARCHAR(500) NULL,
    body LONGTEXT NULL,
    button_label VARCHAR(255) NULL,
    button_url VARCHAR(500) NULL,
    extra_json LONGTEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_website_page_section_translations_section_language (
        section_id,
        language_code
    ),
    CONSTRAINT fk_website_page_section_translations_section
        FOREIGN KEY (section_id)
        REFERENCES website_page_sections(id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_section_items (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    section_id BIGINT UNSIGNED NOT NULL,
    item_key VARCHAR(120) NOT NULL,
    item_type VARCHAR(100) NOT NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_enabled TINYINT(1) NOT NULL DEFAULT 1,
    status ENUM('DRAFT','PUBLISHED','INACTIVE') NOT NULL DEFAULT 'DRAFT',
    settings_json LONGTEXT NULL,
    published_at DATETIME NULL,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_website_section_items_section_key (
        section_id,
        item_key
    ),
    KEY idx_website_section_items_section_order (
        section_id,
        display_order
    ),
    KEY idx_website_section_items_status (
        status,
        is_enabled
    ),
    CONSTRAINT fk_website_section_items_section
        FOREIGN KEY (section_id)
        REFERENCES website_page_sections(id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_section_item_translations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    item_id BIGINT UNSIGNED NOT NULL,
    language_code ENUM('en','ar') NOT NULL,
    title VARCHAR(500) NULL,
    subtitle VARCHAR(500) NULL,
    description LONGTEXT NULL,
    label VARCHAR(255) NULL,
    button_label VARCHAR(255) NULL,
    button_url VARCHAR(500) NULL,
    alt_text VARCHAR(500) NULL,
    extra_json LONGTEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_website_section_item_translations_item_language (
        item_id,
        language_code
    ),
    CONSTRAINT fk_website_section_item_translations_item
        FOREIGN KEY (item_id)
        REFERENCES website_section_items(id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS website_page_media (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    page_id BIGINT UNSIGNED NOT NULL,
    section_id BIGINT UNSIGNED NULL,
    item_id BIGINT UNSIGNED NULL,
    media_key VARCHAR(100) NOT NULL,
    media_type ENUM('IMAGE','VIDEO','DOCUMENT','ICON') NOT NULL DEFAULT 'IMAGE',
    file_path VARCHAR(500) NOT NULL,
    alt_text_en VARCHAR(500) NULL,
    alt_text_ar VARCHAR(500) NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_enabled TINYINT(1) NOT NULL DEFAULT 1,
    metadata_json LONGTEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_website_page_media_page (
        page_id,
        display_order
    ),
    KEY idx_website_page_media_section (
        section_id,
        display_order
    ),
    KEY idx_website_page_media_item (
        item_id,
        display_order
    ),
    CONSTRAINT fk_website_page_media_page
        FOREIGN KEY (page_id)
        REFERENCES website_pages(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_website_page_media_section
        FOREIGN KEY (section_id)
        REFERENCES website_page_sections(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_website_page_media_item
        FOREIGN KEY (item_id)
        REFERENCES website_section_items(id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

INSERT INTO website_pages (
    page_key,
    slug,
    template_key,
    status,
    is_homepage,
    published_at
)
VALUES (
    'home',
    '/',
    'home',
    'PUBLISHED',
    1,
    NOW()
)
ON DUPLICATE KEY UPDATE
    template_key = VALUES(template_key),
    is_homepage = VALUES(is_homepage),
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_page_translations (
    page_id,
    language_code,
    title,
    meta_title,
    meta_description
)
SELECT
    p.id,
    'en',
    'Home',
    'Hidayath Deccan Company',
    'Trading, manufacturing, contracting, general supplies and technology solutions across Saudi Arabia.'
FROM website_pages p
WHERE p.page_key = 'home'
ON DUPLICATE KEY UPDATE
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_page_translations (
    page_id,
    language_code,
    title,
    meta_title,
    meta_description
)
SELECT
    p.id,
    'ar',
    'الرئيسية',
    'شركة هداية الدكن',
    'حلول متكاملة في التجارة والتصنيع والمقاولات والتوريدات العامة والتقنية في المملكة العربية السعودية.'
FROM website_pages p
WHERE p.page_key = 'home'
ON DUPLICATE KEY UPDATE
    updated_at = CURRENT_TIMESTAMP;

INSERT INTO website_page_sections (
    page_id,
    section_key,
    section_type,
    display_order,
    is_enabled,
    status,
    published_at
)
SELECT
    p.id,
    section_seed.section_key,
    section_seed.section_type,
    section_seed.display_order,
    1,
    'PUBLISHED',
    NOW()
FROM website_pages p
CROSS JOIN (
    SELECT 'hero' AS section_key, 'HERO_CAROUSEL' AS section_type, 10 AS display_order
    UNION ALL SELECT 'statistics', 'STATISTICS', 20
    UNION ALL SELECT 'business_divisions', 'BUSINESS_DIVISIONS', 30
    UNION ALL SELECT 'why_hidayath', 'WHY_HIDAYATH', 40
    UNION ALL SELECT 'team', 'TEAM_SHOWCASE', 50
    UNION ALL SELECT 'cta', 'CTA', 60
) section_seed
WHERE p.page_key = 'home'
ON DUPLICATE KEY UPDATE
    section_type = VALUES(section_type),
    display_order = VALUES(display_order),
    updated_at = CURRENT_TIMESTAMP;


