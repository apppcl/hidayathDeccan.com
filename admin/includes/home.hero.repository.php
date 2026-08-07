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
