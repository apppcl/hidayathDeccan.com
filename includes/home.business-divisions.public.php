<?php

declare(strict_types=1);

/**
 * Load published Home Business Divisions for the public website.
 *
 * The public website consumes only:
 * - published Home page
 * - published/enabled Business Divisions section
 * - published/enabled BUSINESS_DIVISION items
 * - requested EN/AR translation
 * - enabled image media
 */
function homepageBusinessDivisionsLoad(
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
            t.title,
            t.description,
            t.button_label,
            t.button_url,
            t.alt_text,
            m.file_path AS image,
            m.alt_text_en,
            m.alt_text_ar
        FROM website_section_items i
        INNER JOIN website_page_sections s
            ON s.id = i.section_id
        INNER JOIN website_pages p
            ON p.id = s.page_id
        INNER JOIN website_section_item_translations t
            ON t.item_id = i.id
           AND t.language_code = ?
        LEFT JOIN website_page_media m
            ON m.id = (
                SELECT media.id
                FROM website_page_media media
                WHERE media.page_id = p.id
                  AND media.section_id = s.id
                  AND media.item_id = i.id
                  AND media.media_key = 'image'
                  AND media.media_type = 'IMAGE'
                  AND media.is_enabled = 1
                ORDER BY
                    media.display_order ASC,
                    media.id ASC
                LIMIT 1
            )
        WHERE p.page_key = 'home'
          AND p.status = 'PUBLISHED'
          AND s.section_key = 'business_divisions'
          AND s.section_type = 'BUSINESS_DIVISIONS'
          AND s.is_enabled = 1
          AND s.status = 'PUBLISHED'
          AND i.item_type = 'BUSINESS_DIVISION'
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

    $divisions = [];

    foreach ($statement->fetchAll() as $row) {
        $slug = trim(
            (string)($row['item_key'] ?? '')
        );

        $settingsRaw = trim(
            (string)($row['settings_json'] ?? '')
        );

        if ($settingsRaw !== '') {
            try {
                $settings = json_decode(
                    $settingsRaw,
                    true,
                    16,
                    JSON_THROW_ON_ERROR
                );

                if (
                    is_array($settings)
                    && isset($settings['slug'])
                    && is_string($settings['slug'])
                    && trim($settings['slug']) !== ''
                ) {
                    $slug = trim(
                        $settings['slug']
                    );
                }
            } catch (JsonException $exception) {
                error_log(
                    'Homepage Business Division settings JSON is invalid.'
                );
            }
        }

        $title = trim(
            (string)($row['title'] ?? '')
        );

        $description = trim(
            (string)($row['description'] ?? '')
        );

        $buttonLabel = trim(
            (string)($row['button_label'] ?? '')
        );

        $buttonUrl = trim(
            (string)($row['button_url'] ?? '')
        );

        $image = trim(
            (string)($row['image'] ?? '')
        );

        $translationAlt = trim(
            (string)($row['alt_text'] ?? '')
        );

        $mediaAlt =
            $languageCode === 'ar'
                ? trim((string)($row['alt_text_ar'] ?? ''))
                : trim((string)($row['alt_text_en'] ?? ''));

        $altText =
            $translationAlt !== ''
                ? $translationAlt
                : $mediaAlt;

        if (
            $slug === ''
            || $title === ''
            || $description === ''
        ) {
            continue;
        }

        if (
            preg_match(
                '/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                $slug
            ) !== 1
        ) {
            error_log(
                'Homepage Business Division contains an invalid slug.'
            );

            continue;
        }

        if (
            $buttonUrl === ''
            || !str_starts_with($buttonUrl, '/')
            || str_starts_with($buttonUrl, '//')
        ) {
            $buttonUrl =
                '/businesses/' .
                rawurlencode($slug);
        }

        if ($buttonLabel === '') {
            $buttonLabel =
                $languageCode === 'ar'
                    ? 'استكشف القسم'
                    : 'Explore Division';
        }

        if (
            $image !== ''
            && (
                $image[0] !== '/'
                || str_contains($image, '..')
            )
        ) {
            $image = '';
        }

        $divisions[] = [
            'id' =>
                (int)$row['id'],

            'slug' =>
                $slug,

            'title' =>
                $title,

            'description' =>
                $description,

            'image' =>
                $image,

            'alt_text' =>
                $altText,

            'button_label' =>
                $buttonLabel,

            'button_url' =>
                $buttonUrl,

            'display_order' =>
                (int)$row['display_order'],
        ];
    }

    return $divisions;
}