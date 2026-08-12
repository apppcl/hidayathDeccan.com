<?php

declare(strict_types=1);

function homepageTeamFallbackContent(): array
{
    return [
        'en' => [
            'kicker' => 'Our People',
            'heading' => 'Meet Our Team',
            'description' => 'Meet the professionals driving Hidayath Deccan forward through experience, commitment and service excellence.',
        ],
        'ar' => [
            'kicker' => 'فريقنا',
            'heading' => 'تعرّف على فريقنا',
            'description' => 'تعرّف على الخبرات التي تقود هداية الدكن إلى الأمام من خلال الخبرة والالتزام والتميّز في الخدمة.',
        ],
    ];
}

function homepageTeamContentFromTranslation(array $translation): ?array
{
    $content = [
        'kicker' => trim((string)($translation['kicker'] ?? '')),
        'heading' => trim((string)($translation['heading'] ?? '')),
        'description' => trim((string)($translation['subheading'] ?? '')),
    ];

    foreach ($content as $value) {
        if ($value === '') {
            return null;
        }
    }

    return $content;
}

function homepageTeamDisplayLimit(mixed $settingsJson): array
{
    $raw = trim(is_string($settingsJson) ? $settingsJson : '');

    if ($raw === '') {
        return ['value' => 0, 'used_fallback' => true];
    }

    try {
        $settings = json_decode($raw, true, 8, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        return ['value' => 0, 'used_fallback' => true];
    }

    $displayLimit = is_array($settings)
        ? filter_var(
            $settings['display_limit'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0, 'max_range' => 50]]
        )
        : false;

    return is_int($displayLimit)
        ? ['value' => $displayLimit, 'used_fallback' => false]
        : ['value' => 0, 'used_fallback' => true];
}

function homepageTeamCarouselSpeed(mixed $settingsJson): int
{
    $raw = trim(is_string($settingsJson) ? $settingsJson : '');
    if ($raw === '') {
        return 3;
    }

    try {
        $settings = json_decode($raw, true, 8, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        return 3;
    }

    $speed = is_array($settings)
        ? filter_var(
            $settings['carousel_speed'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 5]]
        )
        : false;

    return is_int($speed) ? $speed : 3;
}

function homepageTeamLoad(PDO $pdo, string $languageCode): array
{
    $languageCode = $languageCode === 'ar' ? 'ar' : 'en';
    $fallbacks = homepageTeamFallbackContent();
    $content = $fallbacks[$languageCode];
    $found = false;
    $usedFallback = false;
    $failure = null;
    $displayLimit = 0;
    $carouselSpeed = 3;
    $section = null;

    try {
        $sectionStatement = $pdo->prepare(
            <<<'SQL'
            SELECT
                section.id,
                section.is_enabled,
                section.status,
                section.settings_json,
                page.status AS page_status
            FROM website_page_sections section
            INNER JOIN website_pages page
                ON page.id = section.page_id
            WHERE page.page_key = 'home'
              AND section.section_key = 'team'
              AND section.section_type = 'TEAM_SHOWCASE'
            LIMIT 1
            SQL
        );
        $sectionStatement->execute();
        $candidate = $sectionStatement->fetch();
        $section = is_array($candidate) ? $candidate : null;
    } catch (Throwable $exception) {
        error_log('Homepage Team CMS configuration could not be loaded.');
        $usedFallback = true;
        $failure = 'section_load_failed';
    }

    if ($section !== null) {
        $found = true;

        if (
            (string)$section['page_status'] !== 'PUBLISHED'
            || (int)$section['is_enabled'] !== 1
            || (string)$section['status'] !== 'PUBLISHED'
        ) {
            return [
                'found' => true,
                'visible' => false,
                'content_available' => false,
                'used_fallback' => false,
                'failure' => null,
                'display_limit' => 0,
                'carousel_speed' => 3,
                'content' => null,
                'members' => [],
            ];
        }

        $limitResult = homepageTeamDisplayLimit($section['settings_json'] ?? null);
        $displayLimit = (int)$limitResult['value'];
        $carouselSpeed = homepageTeamCarouselSpeed($section['settings_json'] ?? null);
        if ((bool)$limitResult['used_fallback']) {
            $usedFallback = true;
            $failure = 'invalid_settings';
        }

        try {
            $translationStatement = $pdo->prepare(
                <<<'SQL'
                SELECT language_code, kicker, heading, subheading
                FROM website_page_section_translations
                WHERE section_id = ?
                  AND language_code IN (?, 'en')
                SQL
            );
            $translationStatement->execute([
                (int)$section['id'],
                $languageCode,
            ]);

            $translations = [];
            foreach ($translationStatement->fetchAll() as $translation) {
                $translations[(string)$translation['language_code']] = $translation;
            }

            $requestedTranslation = $translations[$languageCode] ?? null;
            $loadedContent = is_array($requestedTranslation)
                ? homepageTeamContentFromTranslation($requestedTranslation)
                : null;

            if ($loadedContent === null && $languageCode === 'ar') {
                $englishTranslation = $translations['en'] ?? null;
                $loadedContent = is_array($englishTranslation)
                    ? homepageTeamContentFromTranslation($englishTranslation)
                    : null;
            }

            if ($loadedContent !== null) {
                $content = $loadedContent;
                if (
                    !isset($translations[$languageCode])
                    || homepageTeamContentFromTranslation(
                        $translations[$languageCode]
                    ) === null
                ) {
                    $usedFallback = true;
                    $failure = 'english_translation_fallback';
                }
            } else {
                $usedFallback = true;
                $failure = 'content_fallback';
            }
        } catch (Throwable $exception) {
            error_log('Homepage Team CMS translation could not be loaded.');
            $usedFallback = true;
            $failure = 'translation_load_failed';
        }
    } elseif ($failure === null) {
        $usedFallback = true;
        $failure = 'missing_section';
    }

    try {
        $employeeStatement = $pdo->prepare(
            <<<'SQL'
            SELECT
                e.id,
                e.public_slug,
                e.display_name_en,
                e.display_name_ar,
                e.branch_name_en,
                e.branch_name_ar,
                e.photo_path,
                e.updated_at,
                d.name_en AS department_name_en,
                d.name_ar AS department_name_ar,
                g.name_en AS designation_name_en,
                g.name_ar AS designation_name_ar
            FROM website_employees e
            LEFT JOIN website_employee_departments d ON d.id = e.department_id
            LEFT JOIN website_employee_designations g ON g.id = e.designation_id
            WHERE e.status = 'ACTIVE'
              AND e.is_public = 1
              AND e.published_at IS NOT NULL
              AND e.show_on_homepage = 1
              AND e.public_slug <> ''
            ORDER BY
                e.homepage_display_order ASC,
                e.display_order ASC,
                e.display_name_en ASC,
                e.id ASC
            SQL
        );
        $employeeStatement->execute();

        $members = [];
        foreach ($employeeStatement->fetchAll() as $employee) {
            $slug = trim((string)($employee['public_slug'] ?? ''));
            if (preg_match('/\A[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\z/', $slug) !== 1) {
                continue;
            }

            $members[] = $employee;
        }
    } catch (Throwable $exception) {
        error_log('Homepage Team employees could not be loaded.');

        return [
            'found' => $found,
            'visible' => false,
            'content_available' => true,
            'used_fallback' => $usedFallback,
            'failure' => 'employee_load_failed',
            'display_limit' => $displayLimit,
            'carousel_speed' => $carouselSpeed,
            'content' => $content,
            'members' => [],
        ];
    }

    if ($displayLimit > 0) {
        $members = array_slice($members, 0, $displayLimit);
    }

    return [
        'found' => $found,
        'visible' => $members !== [],
        'content_available' => true,
        'used_fallback' => $usedFallback,
        'failure' => $failure,
        'display_limit' => $displayLimit,
        'carousel_speed' => $carouselSpeed,
        'content' => $content,
        'members' => $members,
    ];
}
