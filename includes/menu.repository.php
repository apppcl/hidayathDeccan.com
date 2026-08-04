<?php

declare(strict_types=1);

require_once __DIR__ . '/database.php';

/**
 * Load one active website menu and all of its active multilingual items.
 *
 * The preferred translation is selected first, with English used as fallback.
 *
 * @return array<int, array<string, mixed>>
 */
function websiteMenuRows(string $menuCode, string $languageCode): array
{
    $menuCode = strtoupper(trim($menuCode));
    $languageCode = strtolower(trim($languageCode));

    if ($menuCode === '') {
        throw new InvalidArgumentException('Menu code is required.');
    }

    if (!in_array($languageCode, ['en', 'ar'], true)) {
        $languageCode = 'en';
    }

    $statement = websiteDatabase()->prepare(
        <<<'SQL'
        SELECT
            item.id,
            item.menu_id,
            item.parent_id,
            item.item_key,
            item.link_type,
            item.url,
            item.route_key,
            item.icon_key,
            item.target,
            item.menu_behavior,
            item.display_order,
            item.show_in_header,
            item.show_in_mobile,
            item.show_in_footer,
            COALESCE(
                NULLIF(TRIM(preferred.label), ''),
                NULLIF(TRIM(english.label), ''),
                item.item_key
            ) AS label,
            COALESCE(
                NULLIF(TRIM(preferred.aria_label), ''),
                NULLIF(TRIM(english.aria_label), ''),
                NULLIF(TRIM(preferred.label), ''),
                NULLIF(TRIM(english.label), ''),
                item.item_key
            ) AS aria_label,
            COALESCE(
                NULLIF(TRIM(preferred.description), ''),
                NULLIF(TRIM(english.description), '')
            ) AS description
        FROM website_menus menu
        INNER JOIN website_menu_items item
            ON item.menu_id = menu.id
           AND item.status = 'ACTIVE'
        LEFT JOIN website_menu_item_translations preferred
            ON preferred.menu_item_id = item.id
           AND preferred.language_code = :preferred_language
        LEFT JOIN website_menu_item_translations english
            ON english.menu_item_id = item.id
           AND english.language_code = 'en'
        WHERE menu.menu_code = :menu_code
          AND menu.status = 'ACTIVE'
        ORDER BY
            CASE WHEN item.parent_id IS NULL THEN 0 ELSE 1 END,
            item.display_order,
            item.id
        SQL
    );

    $statement->execute([
        'preferred_language' => $languageCode,
        'menu_code' => $menuCode,
    ]);

    return $statement->fetchAll();
}