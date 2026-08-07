<?php

declare(strict_types=1);

function adminHomeHeroRepositoryFindSection(PDO $pdo): ?array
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
            section.settings_json,
            section.published_at,
            section.created_at,
            section.updated_at
        FROM website_page_sections section
        INNER JOIN website_pages page
            ON page.id = section.page_id
        WHERE page.page_key = ?
          AND section.section_key = ?
        LIMIT 1
        SQL
    );

    $statement->execute([
        'home',
        'hero',
    ]);

    $row = $statement->fetch();

    return is_array($row) ? $row : null;
}

function adminHomeHeroRepositorySectionTranslations(
    PDO $pdo,
    int $sectionId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            language_code,
            kicker,
            heading,
            subheading,
            body,
            button_label,
            button_url,
            extra_json,
            created_at,
            updated_at
        FROM website_page_section_translations
        WHERE section_id = ?
        ORDER BY
            CASE language_code
                WHEN 'en' THEN 1
                WHEN 'ar' THEN 2
                ELSE 3
            END,
            language_code
        SQL
    );

    $statement->execute([$sectionId]);

    $translations = [];

    foreach ($statement->fetchAll() as $row) {
        $language = trim(
            (string)($row['language_code'] ?? '')
        );

        if (!in_array($language, ['en', 'ar'], true)) {
            continue;
        }

        $translations[$language] = $row;
    }

    return $translations;
}

function adminHomeHeroRepositoryScenes(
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
          AND item_type = ?
        ORDER BY
            display_order ASC,
            id ASC
        SQL
    );

    $statement->execute([
        $sectionId,
        'HERO_SCENE',
    ]);

    return $statement->fetchAll();
}

function adminHomeHeroRepositorySceneTranslations(
    PDO $pdo,
    int $itemId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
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
        ORDER BY
            CASE language_code
                WHEN 'en' THEN 1
                WHEN 'ar' THEN 2
                ELSE 3
            END,
            language_code
        SQL
    );

    $statement->execute([$itemId]);

    $translations = [];

    foreach ($statement->fetchAll() as $row) {
        $language = trim(
            (string)($row['language_code'] ?? '')
        );

        if (!in_array($language, ['en', 'ar'], true)) {
            continue;
        }

        $translations[$language] = $row;
    }

    return $translations;
}

function adminHomeHeroRepositorySceneMedia(
    PDO $pdo,
    int $itemId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            id,
            item_id,
            media_key,
            media_type,
            file_path,
            alt_text_en,
            alt_text_ar,
            display_order,
            is_enabled,
            created_at,
            updated_at
        FROM website_page_media
        WHERE item_id = ?
        ORDER BY
            display_order ASC,
            id ASC
        SQL
    );

    $statement->execute([$itemId]);

    return $statement->fetchAll();
}

function adminHomeHeroRepositoryFindMediaForScene(
    PDO $pdo,
    int $sectionId,
    int $sceneId,
    int $mediaId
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
        WHERE media.id = ?
          AND media.section_id = ?
          AND media.item_id = ?
          AND page.page_key = 'home'
          AND section.section_key = 'hero'
        LIMIT 1
        SQL
    );

    $statement->execute([$mediaId, $sectionId, $sceneId]);
    $row = $statement->fetch();

    return is_array($row) ? $row : null;
}

function adminHomeHeroRepositoryUpdateMediaMetadata(
    PDO $pdo,
    int $sectionId,
    int $sceneId,
    int $mediaId,
    array $media,
    int $administratorId
): void {
    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_page_media
        SET
            file_path = ?,
            alt_text_en = ?,
            alt_text_ar = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
          AND section_id = ?
          AND item_id = ?
        SQL
    );

    $statement->execute([
        $media['file_path'],
        $media['alt_text_en'],
        $media['alt_text_ar'],
        $mediaId,
        $sectionId,
        $sceneId,
    ]);

    if ($statement->rowCount() !== 1) {
        throw new RuntimeException('Unexpected Hero media update count.');
    }

    $touch = $pdo->prepare(
        <<<'SQL'
        UPDATE website_page_sections
        SET
            updated_by = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
        SQL
    );

    $touch->execute([$administratorId, $sectionId]);
}

function adminHomeHeroRepositoryUpdateSectionTranslation(
    PDO $pdo,
    int $sectionId,
    string $languageCode,
    array $translation,
    int $administratorId
): void {
    if (!in_array($languageCode, ['en', 'ar'], true)) {
        throw new InvalidArgumentException(
            'Unsupported Hero translation language.'
        );
    }

    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_page_section_translations
        SET
            kicker = ?,
            heading = ?,
            subheading = ?,
            body = ?,
            button_label = ?,
            button_url = ?,
            extra_json = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE section_id = ?
          AND language_code = ?
        SQL
    );

    $statement->execute([
        $translation['kicker'],
        $translation['heading'],
        $translation['subheading'],
        $translation['body'],
        $translation['button_label'],
        $translation['button_url'],
        $translation['extra_json'],
        $sectionId,
        $languageCode,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException(
            'Unexpected Hero section translation update count.'
        );
    }

    $touch = $pdo->prepare(
        <<<'SQL'
        UPDATE website_page_sections
        SET
            updated_by = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
        SQL
    );

    $touch->execute([
        $administratorId,
        $sectionId,
    ]);
}

function adminHomeHeroRepositoryUpdateScene(
    PDO $pdo,
    int $sectionId,
    int $itemId,
    array $scene,
    int $administratorId
): void {
    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_section_items
        SET
            display_order = ?,
            is_enabled = ?,
            status = ?,
            published_at = CASE
                WHEN ? = 'PUBLISHED'
                    THEN COALESCE(published_at, CURRENT_TIMESTAMP)
                ELSE published_at
            END,
            updated_by = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
          AND section_id = ?
          AND item_type = 'HERO_SCENE'
        SQL
    );

    $statement->execute([
        $scene['display_order'],
        $scene['is_enabled'],
        $scene['status'],
        $scene['status'],
        $administratorId,
        $itemId,
        $sectionId,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException(
            'Unexpected Hero scene update count.'
        );
    }
}

function adminHomeHeroRepositoryUpdateSceneTranslation(
    PDO $pdo,
    int $itemId,
    string $languageCode,
    array $translation
): void {
    if (!in_array($languageCode, ['en', 'ar'], true)) {
        throw new InvalidArgumentException(
            'Unsupported Hero scene translation language.'
        );
    }

    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_section_item_translations
        SET
            title = ?,
            description = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE item_id = ?
          AND language_code = ?
        SQL
    );

    $statement->execute([
        $translation['title'],
        $translation['description'],
        $itemId,
        $languageCode,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException(
            'Unexpected Hero scene translation update count.'
        );
    }
}
