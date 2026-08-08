<?php

declare(strict_types=1);

function homepageStatisticsAllowedIcons(): array
{
    return [
        'experience',
        'projects',
        'clients',
        'employees',
        'divisions',
        'support',
    ];
}

function homepageStatisticsLoad(
    PDO $pdo,
    string $languageCode
): array {
    $languageCode =
        $languageCode === 'ar'
            ? 'ar'
            : 'en';

    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            i.id,
            i.item_key,
            i.display_order,
            i.settings_json,
            t.label
        FROM website_section_items i
        INNER JOIN website_page_sections s
            ON s.id = i.section_id
        INNER JOIN website_pages p
            ON p.id = s.page_id
        INNER JOIN website_section_item_translations t
            ON t.item_id = i.id
           AND t.language_code = ?
        WHERE p.page_key = 'home'
          AND s.section_key = 'statistics'
          AND s.section_type = 'STATISTICS'
          AND s.is_enabled = 1
          AND s.status = 'PUBLISHED'
          AND i.item_type = 'STATISTIC'
          AND i.is_enabled = 1
          AND i.status = 'PUBLISHED'
        ORDER BY
            i.display_order ASC,
            i.id ASC
        SQL
    );

    $statement->execute([
        $languageCode,
    ]);

    $statistics = [];
    $allowedIcons =
        homepageStatisticsAllowedIcons();

    foreach ($statement->fetchAll() as $row) {
        $settingsRaw =
            (string)($row['settings_json'] ?? '');

        if ($settingsRaw === '') {
            continue;
        }

        try {
            $settings = json_decode(
                $settingsRaw,
                true,
                16,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException $exception) {
            error_log(
                'Homepage statistic settings JSON is invalid.'
            );

            continue;
        }

        if (
            !is_array($settings)
            || !array_key_exists('value', $settings)
            || !array_key_exists('suffix', $settings)
            || !array_key_exists('icon_key', $settings)
        ) {
            continue;
        }

        $value =
            trim((string)$settings['value']);

        $suffix =
            trim((string)$settings['suffix']);

        $iconKey =
            trim((string)$settings['icon_key']);

        $label =
            trim((string)($row['label'] ?? ''));

        if (
            $value === ''
            || $label === ''
            || !in_array(
                $iconKey,
                $allowedIcons,
                true
            )
        ) {
            continue;
        }

        $statistics[] = [
            'id' =>
                (int)$row['id'],
            'item_key' =>
                (string)$row['item_key'],
            'display_order' =>
                (int)$row['display_order'],
            'value' =>
                $value,
            'suffix' =>
                $suffix,
            'icon_key' =>
                $iconKey,
            'label' =>
                $label,
        ];
    }

    return $statistics;
}

function homepageStatisticRenderIcon(
    string $iconKey
): void {
    $paths = match ($iconKey) {
        'experience' => [
            '<circle cx="24" cy="24" r="19"/>',
            '<path d="M24 13v12l8 5M16 7l-3-3M32 7l3-3"/>',
        ],

        'projects' => [
            '<path d="M10 13h28v27H10zM17 13V8h14v5M17 22h14M17 30h9"/>',
            '<path d="m30 34 3 3 6-7"/>',
        ],

        'clients' => [
            '<path d="M8 40V17h32v23M15 17V9h18v8M17 25h4M27 25h4M17 32h4M27 32h4M22 40v-5h4v5"/>',
        ],

        'employees' => [
            '<circle cx="18" cy="17" r="6"/>',
            '<circle cx="33" cy="19" r="5"/>',
            '<path d="M7 39c0-7 4.5-12 11-12s11 5 11 12M28 29c1.4-.8 3.1-1.2 5-1.2 5.4 0 9 4.2 9 10.2"/>',
        ],

        'divisions' => [
            '<circle cx="24" cy="24" r="7"/>',
            '<circle cx="24" cy="5" r="3"/>',
            '<circle cx="24" cy="43" r="3"/>',
            '<circle cx="5" cy="24" r="3"/>',
            '<circle cx="43" cy="24" r="3"/>',
            '<path d="M24 12V8M24 40v-4M12 24H8M40 24h-4"/>',
        ],

        'support' => [
            '<path d="M8 27v-5a16 16 0 0 1 32 0v5M8 27h7v12H8zM33 27h7v12h-7zM33 39c-2 3-5 4-9 4"/>',
            '<circle cx="22" cy="43" r="2"/>',
        ],

        default => [],
    };

    if ($paths === []) {
        return;
    }

    echo '<svg class="statistic-icon" viewBox="0 0 48 48" aria-hidden="true">';

    foreach ($paths as $path) {
        echo $path;
    }

    echo '</svg>';
}
