<?php

declare(strict_types=1);

function adminHomeRepositoryFindPage(PDO $pdo): ?array
{
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            id,
            page_key,
            slug,
            template_key,
            status,
            is_homepage,
            published_at,
            created_at,
            updated_at
        FROM website_pages
        WHERE page_key = ?
        LIMIT 1
        SQL
    );

    $statement->execute(['home']);

    $page = $statement->fetch();

    return is_array($page) ? $page : null;
}

function adminHomeRepositoryTranslations(
    PDO $pdo,
    int $pageId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            language_code,
            title,
            meta_title,
            meta_description,
            canonical_url,
            created_at,
            updated_at
        FROM website_page_translations
        WHERE page_id = ?
        ORDER BY
            CASE language_code
                WHEN 'en' THEN 1
                WHEN 'ar' THEN 2
                ELSE 3
            END,
            language_code
        SQL
    );

    $statement->execute([$pageId]);

    $translations = [];

    foreach ($statement->fetchAll() as $translation) {
        $languageCode = trim(
            (string)($translation['language_code'] ?? '')
        );

        if (!in_array($languageCode, ['en', 'ar'], true)) {
            continue;
        }

        $translations[$languageCode] = $translation;
    }

    return $translations;
}

function adminHomeRepositorySections(
    PDO $pdo,
    int $pageId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            id,
            section_key,
            section_type,
            display_order,
            is_enabled,
            status,
            published_at,
            created_at,
            updated_at
        FROM website_page_sections
        WHERE page_id = ?
        ORDER BY
            display_order ASC,
            id ASC
        SQL
    );

    $statement->execute([$pageId]);

    return $statement->fetchAll();
}

function adminHomeRepositorySectionTranslationCounts(
    PDO $pdo,
    int $pageId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            section.id AS section_id,
            COUNT(translation.id) AS translation_count
        FROM website_page_sections section
        LEFT JOIN website_page_section_translations translation
            ON translation.section_id = section.id
        WHERE section.page_id = ?
        GROUP BY section.id
        SQL
    );

    $statement->execute([$pageId]);

    $counts = [];

    foreach ($statement->fetchAll() as $row) {
        $counts[(int)$row['section_id']] =
            (int)$row['translation_count'];
    }

    return $counts;
}

function adminHomeRepositorySectionItemCounts(
    PDO $pdo,
    int $pageId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            section.id AS section_id,
            COUNT(item.id) AS item_count
        FROM website_page_sections section
        LEFT JOIN website_section_items item
            ON item.section_id = section.id
        WHERE section.page_id = ?
        GROUP BY section.id
        SQL
    );

    $statement->execute([$pageId]);

    $counts = [];

    foreach ($statement->fetchAll() as $row) {
        $counts[(int)$row['section_id']] =
            (int)$row['item_count'];
    }

    return $counts;
}
