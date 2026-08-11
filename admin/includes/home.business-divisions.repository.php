<?php

declare(strict_types=1);

function adminHomeBusinessDivisionsRepositorySection(PDO $pdo): ?array
{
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
            section.published_at,
            section.created_at,
            section.updated_at
        FROM website_page_sections section
        INNER JOIN website_pages page
            ON page.id = section.page_id
        WHERE page.page_key = 'home'
          AND section.section_key = 'business_divisions'
          AND section.section_type = 'BUSINESS_DIVISIONS'
        LIMIT 1
        SQL
    );

    $statement->execute();

    $row = $statement->fetch(PDO::FETCH_ASSOC);

    return is_array($row) ? $row : null;
}

function adminHomeBusinessDivisionsRepositoryItems(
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
            created_by,
            updated_by,
            created_at,
            updated_at
        FROM website_section_items
        WHERE section_id = ?
          AND item_type = 'BUSINESS_DIVISION'
        ORDER BY
            display_order ASC,
            id ASC
        SQL
    );

    $statement->execute([$sectionId]);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function adminHomeBusinessDivisionsRepositoryTranslations(
    PDO $pdo,
    int $itemId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            id,
            item_id,
            language_code,
            title,
            subtitle,
            description,
            label,
            button_label,
            button_url,
            alt_text,
            extra_json,
            created_at,
            updated_at
        FROM website_section_item_translations
        WHERE item_id = ?
          AND language_code IN ('en', 'ar')
        ORDER BY
            FIELD(language_code, 'en', 'ar')
        SQL
    );

    $statement->execute([$itemId]);

    $translations = [];

    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $languageCode = (string)($row['language_code'] ?? '');

        if (!in_array($languageCode, ['en', 'ar'], true)) {
            continue;
        }

        $translations[$languageCode] = $row;
    }

    return $translations;
}

function adminHomeBusinessDivisionsRepositoryMedia(
    PDO $pdo,
    int $sectionId,
    int $itemId
): ?array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            media.id,
            media.page_id,
            media.section_id,
            media.item_id,
            media.media_key,
            media.media_type,
            media.file_path,
            media.alt_text_en,
            media.alt_text_ar,
            media.display_order,
            media.is_enabled,
            media.metadata_json,
            media.created_at,
            media.updated_at
        FROM website_page_media media
        INNER JOIN website_page_sections section
            ON section.id = media.section_id
        INNER JOIN website_pages page
            ON page.id = media.page_id
        WHERE page.page_key = 'home'
          AND section.id = ?
          AND section.section_key = 'business_divisions'
          AND section.section_type = 'BUSINESS_DIVISIONS'
          AND media.item_id = ?
          AND media.media_key = 'image'
          AND media.media_type = 'IMAGE'
        ORDER BY media.id ASC
        LIMIT 1
        SQL
    );

    $statement->execute([
        $sectionId,
        $itemId,
    ]);

    $row = $statement->fetch(PDO::FETCH_ASSOC);

    return is_array($row) ? $row : null;
}

function adminHomeBusinessDivisionsRepositoryFindItem(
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
            item.created_by,
            item.updated_by,
            item.created_at,
            item.updated_at
        FROM website_section_items item
        INNER JOIN website_page_sections section
            ON section.id = item.section_id
        INNER JOIN website_pages page
            ON page.id = section.page_id
        WHERE page.page_key = 'home'
          AND section.id = ?
          AND section.section_key = 'business_divisions'
          AND section.section_type = 'BUSINESS_DIVISIONS'
          AND item.id = ?
          AND item.item_type = 'BUSINESS_DIVISION'
        LIMIT 1
        SQL
    );

    $statement->execute([
        $sectionId,
        $itemId,
    ]);

    $row = $statement->fetch(PDO::FETCH_ASSOC);

    return is_array($row) ? $row : null;
}

function adminHomeBusinessDivisionsRepositoryUpdateItem(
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
            published_at =
                CASE
                    WHEN ? = 'PUBLISHED'
                        THEN COALESCE(published_at, CURRENT_TIMESTAMP)
                    ELSE published_at
                END,
            updated_by = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
          AND section_id = ?
          AND item_type = 'BUSINESS_DIVISION'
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
            'Unexpected Business Division item update count.'
        );
    }
}

function adminHomeBusinessDivisionsRepositoryUpdateTranslation(
    PDO $pdo,
    int $itemId,
    string $languageCode,
    array $record
): void {
    if (!in_array($languageCode, ['en', 'ar'], true)) {
        throw new InvalidArgumentException(
            'Invalid Business Division translation language.'
        );
    }

    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_section_item_translations
        SET
            title = ?,
            description = ?,
            button_label = ?,
            button_url = ?,
            alt_text = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE item_id = ?
          AND language_code = ?
        SQL
    );

    $statement->execute([
        $record['title'],
        $record['description'],
        $record['button_label'],
        $record['button_url'],
        $record['alt_text'],
        $itemId,
        $languageCode,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException(
            'Unexpected Business Division translation update count.'
        );
    }
}

function adminHomeBusinessDivisionsRepositoryFindMedia(
    PDO $pdo,
    int $sectionId,
    int $itemId
): ?array {
    return adminHomeBusinessDivisionsRepositoryMedia(
        $pdo,
        $sectionId,
        $itemId
    );
}

function adminHomeBusinessDivisionsRepositoryInsertMedia(
    PDO $pdo,
    int $pageId,
    int $sectionId,
    int $itemId,
    array $media
): int {
    $statement = $pdo->prepare(
        <<<'SQL'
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
            is_enabled,
            metadata_json
        )
        VALUES (
            ?,
            ?,
            ?,
            'image',
            'IMAGE',
            ?,
            ?,
            ?,
            10,
            1,
            NULL
        )
        SQL
    );

    $statement->execute([
        $pageId,
        $sectionId,
        $itemId,
        $media['file_path'],
        $media['alt_text_en'],
        $media['alt_text_ar'],
    ]);

    $id = (int)$pdo->lastInsertId();

    if ($id < 1) {
        throw new RuntimeException(
            'Business Division media insert failed.'
        );
    }

    return $id;
}

function adminHomeBusinessDivisionsRepositoryUpdateMedia(
    PDO $pdo,
    int $sectionId,
    int $itemId,
    int $mediaId,
    array $media
): void {
    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_page_media
        SET
            file_path = ?,
            alt_text_en = ?,
            alt_text_ar = ?,
            is_enabled = 1,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
          AND section_id = ?
          AND item_id = ?
          AND media_key = 'image'
          AND media_type = 'IMAGE'
        SQL
    );

    $statement->execute([
        $media['file_path'],
        $media['alt_text_en'],
        $media['alt_text_ar'],
        $mediaId,
        $sectionId,
        $itemId,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException(
            'Unexpected Business Division media update count.'
        );
    }
}