<?php

declare(strict_types=1);

function adminHomeWhyHidayathRepositorySection(PDO $pdo): ?array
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
            section.updated_at
        FROM website_page_sections section
        INNER JOIN website_pages page
            ON page.id = section.page_id
        WHERE page.page_key = 'home'
          AND section.section_key = 'why_hidayath'
          AND section.section_type = 'WHY_HIDAYATH'
        LIMIT 1
        SQL
    );

    $statement->execute();
    $section = $statement->fetch();

    return is_array($section) ? $section : null;
}

function adminHomeWhyHidayathRepositorySectionTranslations(
    PDO $pdo,
    int $sectionId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            language_code,
            kicker,
            heading,
            body,
            extra_json,
            updated_at
        FROM website_page_section_translations
        WHERE section_id = ?
          AND language_code IN ('en', 'ar')
        SQL
    );
    $statement->execute([$sectionId]);

    $translations = [];
    foreach ($statement->fetchAll() as $row) {
        $translations[(string)$row['language_code']] = $row;
    }

    return $translations;
}

function adminHomeWhyHidayathRepositoryItems(
    PDO $pdo,
    int $sectionId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            id,
            item_key,
            item_type,
            display_order,
            is_enabled,
            status,
            published_at,
            updated_by,
            updated_at
        FROM website_section_items
        WHERE section_id = ?
          AND item_type = 'WHY_STRENGTH'
        ORDER BY display_order ASC, id ASC
        SQL
    );
    $statement->execute([$sectionId]);

    return $statement->fetchAll();
}

function adminHomeWhyHidayathRepositoryItemTranslations(
    PDO $pdo,
    int $itemId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            language_code,
            title,
            description,
            updated_at
        FROM website_section_item_translations
        WHERE item_id = ?
          AND language_code IN ('en', 'ar')
        SQL
    );
    $statement->execute([$itemId]);

    $translations = [];
    foreach ($statement->fetchAll() as $row) {
        $translations[(string)$row['language_code']] = $row;
    }

    return $translations;
}

function adminHomeWhyHidayathRepositoryFindItem(
    PDO $pdo,
    int $sectionId,
    int $itemId
): ?array {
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
            published_at
        FROM website_section_items
        WHERE id = ?
          AND section_id = ?
          AND item_type = 'WHY_STRENGTH'
        LIMIT 1
        SQL
    );
    $statement->execute([$itemId, $sectionId]);
    $item = $statement->fetch();

    return is_array($item) ? $item : null;
}

function adminHomeWhyHidayathRepositoryUpdateSectionTranslation(
    PDO $pdo,
    int $sectionId,
    string $languageCode,
    array $record
): void {
    if (!in_array($languageCode, ['en', 'ar'], true)) {
        throw new InvalidArgumentException('Invalid Why section language.');
    }

    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_page_section_translations
        SET
            kicker = ?,
            heading = ?,
            body = ?,
            extra_json = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE section_id = ?
          AND language_code = ?
        SQL
    );
    $statement->execute([
        $record['kicker'],
        $record['heading'],
        $record['body'],
        $record['extra_json'],
        $sectionId,
        $languageCode,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException('Unexpected Why section translation update count.');
    }
}

function adminHomeWhyHidayathRepositoryTouchSection(
    PDO $pdo,
    int $sectionId,
    int $administratorId
): void {
    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_page_sections
        SET updated_by = ?, updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
          AND section_key = 'why_hidayath'
          AND section_type = 'WHY_HIDAYATH'
        SQL
    );
    $statement->execute([$administratorId, $sectionId]);
}

function adminHomeWhyHidayathRepositoryUpdateItem(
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
            published_at = CASE
                WHEN ? = 'PUBLISHED'
                    THEN COALESCE(published_at, CURRENT_TIMESTAMP)
                ELSE published_at
            END,
            updated_by = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
          AND section_id = ?
          AND item_type = 'WHY_STRENGTH'
        SQL
    );
    $statement->execute([
        $record['display_order'],
        $record['is_enabled'],
        $record['status'],
        $record['status'],
        $administratorId,
        $itemId,
        $sectionId,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException('Unexpected Why strength update count.');
    }
}

function adminHomeWhyHidayathRepositoryUpdateItemTranslation(
    PDO $pdo,
    int $itemId,
    string $languageCode,
    array $record
): void {
    if (!in_array($languageCode, ['en', 'ar'], true)) {
        throw new InvalidArgumentException('Invalid Why strength language.');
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
        $record['title'],
        $record['description'],
        $itemId,
        $languageCode,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException('Unexpected Why strength translation update count.');
    }
}
