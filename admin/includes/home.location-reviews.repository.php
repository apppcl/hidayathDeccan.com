<?php

declare(strict_types=1);

function adminHomeLocationReviewsRepositorySection(PDO $pdo, bool $forUpdate = false): ?array
{
    $sql = <<<'SQL'
        SELECT
            section.id,
            section.page_id,
            section.section_key,
            section.section_type,
            section.display_order,
            section.is_enabled,
            section.status,
            section.settings_json,
            section.published_at,
            section.updated_at,
            page.status AS page_status
        FROM website_page_sections section
        INNER JOIN website_pages page ON page.id = section.page_id
        WHERE page.page_key = 'home'
          AND section.section_key = 'location_reviews'
          AND section.section_type = 'LOCATION_REVIEWS'
        LIMIT 1
        SQL;

    if ($forUpdate) {
        $sql .= ' FOR UPDATE';
    }

    $statement = $pdo->prepare($sql);
    $statement->execute();
    $section = $statement->fetch();

    return is_array($section) ? $section : null;
}

function adminHomeLocationReviewsRepositoryTranslations(PDO $pdo, int $sectionId): array
{
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT language_code, kicker, heading, subheading, updated_at
        FROM website_page_section_translations
        WHERE section_id = ?
          AND language_code IN ('en', 'ar')
        SQL
    );
    $statement->execute([$sectionId]);
    $translations = [];
    foreach ($statement->fetchAll() as $translation) {
        $translations[(string)$translation['language_code']] = $translation;
    }

    return $translations;
}

function adminHomeLocationReviewsRepositoryUpdateTranslation(
    PDO $pdo,
    int $sectionId,
    string $languageCode,
    array $translation
): void {
    if (!in_array($languageCode, ['en', 'ar'], true)) {
        throw new InvalidArgumentException('Invalid Location Reviews language.');
    }

    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_page_section_translations
        SET kicker = ?, heading = ?, subheading = ?, updated_at = CURRENT_TIMESTAMP
        WHERE section_id = ?
          AND language_code = ?
        SQL
    );
    $statement->execute([
        $translation['kicker'],
        $translation['heading'],
        $translation['description'],
        $sectionId,
        $languageCode,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException('Unexpected Location Reviews translation update count.');
    }
}

function adminHomeLocationReviewsRepositoryUpdateSection(
    PDO $pdo,
    int $sectionId,
    array $section,
    int $administratorId
): void {
    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_page_sections
        SET
            is_enabled = ?,
            status = ?,
            settings_json = ?,
            published_at = CASE
                WHEN ? = 'PUBLISHED' THEN COALESCE(published_at, CURRENT_TIMESTAMP)
                ELSE published_at
            END,
            updated_by = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
          AND section_key = 'location_reviews'
          AND section_type = 'LOCATION_REVIEWS'
        SQL
    );
    $statement->execute([
        $section['is_enabled'],
        $section['status'],
        $section['settings_json'],
        $section['status'],
        $administratorId,
        $sectionId,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException('Unexpected Location Reviews section update count.');
    }
}
