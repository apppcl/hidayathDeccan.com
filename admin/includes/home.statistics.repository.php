<?php

declare(strict_types=1);

function adminHomeStatisticsRepositorySection(
    PDO $pdo
): ?array {
    $statement = $pdo->prepare(
        <<<'SQL'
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
            section.created_at,
            section.updated_at
        FROM website_page_sections section
        INNER JOIN website_pages page
            ON page.id = section.page_id
        WHERE page.page_key = ?
          AND section.section_key = ?
          AND section.section_type = ?
        LIMIT 1
        SQL
    );

    $statement->execute([
        'home',
        'statistics',
        'STATISTICS',
    ]);

    $row = $statement->fetch();

    return is_array($row)
        ? $row
        : null;
}

function adminHomeStatisticsRepositoryItems(
    PDO $pdo,
    int $sectionId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            id,
            section_id,
            item_key,
            item_type,
            display_order,
            is_enabled,
            status,
            settings_json,
            published_at,
            created_at,
            updated_at
        FROM website_section_items
        WHERE section_id = ?
          AND item_type = 'STATISTIC'
        ORDER BY
            display_order ASC,
            id ASC
        SQL
    );

    $statement->execute([
        $sectionId,
    ]);

    return $statement->fetchAll();
}

function adminHomeStatisticsRepositoryTranslations(
    PDO $pdo,
    int $itemId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            id,
            item_id,
            language_code,
            label,
            created_at,
            updated_at
        FROM website_section_item_translations
        WHERE item_id = ?
          AND language_code IN ('en', 'ar')
        ORDER BY
            CASE language_code
                WHEN 'en' THEN 1
                WHEN 'ar' THEN 2
                ELSE 3
            END
        SQL
    );

    $statement->execute([
        $itemId,
    ]);

    $translations = [];

    foreach ($statement->fetchAll() as $row) {
        $language =
            (string)($row['language_code'] ?? '');

        if (
            $language === 'en'
            || $language === 'ar'
        ) {
            $translations[$language] = $row;
        }
    }

    return $translations;
}

function adminHomeStatisticsRepositoryFindItem(
    PDO $pdo,
    int $sectionId,
    int $itemId
): ?array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            item.id,
            item.section_id,
            item.item_key,
            item.item_type,
            item.display_order,
            item.is_enabled,
            item.status,
            item.settings_json,
            item.published_at,
            item.created_at,
            item.updated_at
        FROM website_section_items item
        INNER JOIN website_page_sections section
            ON section.id = item.section_id
        INNER JOIN website_pages page
            ON page.id = section.page_id
        WHERE item.id = ?
          AND item.section_id = ?
          AND item.item_type = 'STATISTIC'
          AND section.section_key = 'statistics'
          AND section.section_type = 'STATISTICS'
          AND page.page_key = 'home'
        LIMIT 1
        SQL
    );

    $statement->execute([
        $itemId,
        $sectionId,
    ]);

    $row = $statement->fetch();

    return is_array($row)
        ? $row
        : null;
}

function adminHomeStatisticsRepositoryUpdateItem(
    PDO $pdo,
    int $sectionId,
    int $itemId,
    array $record,
    int $administratorId
): void {
    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_section_items
        SET
            display_order = ?,
            is_enabled = ?,
            status = ?,
            settings_json = ?,
            published_at = CASE
                WHEN ? = 'PUBLISHED'
                    THEN COALESCE(
                        published_at,
                        CURRENT_TIMESTAMP
                    )
                ELSE published_at
            END,
            updated_by = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
          AND section_id = ?
          AND item_type = 'STATISTIC'
        SQL
    );

    $statement->execute([
        $record['display_order'],
        $record['is_enabled'],
        $record['status'],
        $record['settings_json'],
        $record['status'],
        $administratorId,
        $itemId,
        $sectionId,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException(
            'Unexpected Statistics item update count.'
        );
    }
}

function adminHomeStatisticsRepositoryUpdateTranslation(
    PDO $pdo,
    int $itemId,
    string $languageCode,
    string $label
): void {
    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_section_item_translations
        SET
            label = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE item_id = ?
          AND language_code = ?
        SQL
    );

    $statement->execute([
        $label,
        $itemId,
        $languageCode,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException(
            'Unexpected Statistics translation update count.'
        );
    }
}
