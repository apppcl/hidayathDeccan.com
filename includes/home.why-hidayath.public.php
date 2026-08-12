<?php

declare(strict_types=1);

function homepageWhyHidayathFallbackContent(): array
{
    return [
        'en' => [
            'kicker' => 'Why Hidayath Deccan',
            'headline' => 'A Trusted Partner for Integrated Business Growth',
            'introduction' => 'Hidayath Deccan brings together industry knowledge, operational capability and technology-driven solutions to help organizations establish, operate and grow with confidence in Saudi Arabia.',
            'visual_eyebrow' => 'Multi-sector capability',
            'visual_label' => 'Integrated Capabilities. One Trusted Partner.',
            'strengths' => [
                ['key' => 'saudi-market', 'title' => 'Saudi Market Expertise', 'description' => 'Practical understanding of the Kingdom’s business environment, regulations and market requirements.'],
                ['key' => 'integrated-solutions', 'title' => 'Integrated Business Solutions', 'description' => 'Coordinated services across trading, manufacturing, contracting, technology and business support.'],
                ['key' => 'quality-compliance', 'title' => 'Quality & Compliance', 'description' => 'Responsible delivery aligned with professional standards, regulatory expectations and client requirements.'],
                ['key' => 'technology-delivery', 'title' => 'Technology-Driven Delivery', 'description' => 'Modern systems, digital tools and practical innovation that improve visibility, efficiency and control.'],
                ['key' => 'reliable-execution', 'title' => 'Reliable Execution', 'description' => 'Structured planning, accountable coordination and disciplined delivery across every engagement.'],
                ['key' => 'partnership', 'title' => 'Long-Term Partnership', 'description' => 'A relationship-focused approach built around trust, responsiveness and sustainable client success.'],
            ],
        ],
        'ar' => [
            'kicker' => 'لماذا هداية الدكن',
            'headline' => 'شريك موثوق لنمو الأعمال المتكامل',
            'introduction' => 'تجمع شركة هداية الدكن بين المعرفة بالسوق والقدرات التشغيلية والحلول المدعومة بالتقنية لمساعدة المنشآت على التأسيس والتشغيل والنمو بثقة في المملكة العربية السعودية.',
            'visual_eyebrow' => 'قدرات متعددة القطاعات',
            'visual_label' => 'قدرات متكاملة. شريك واحد موثوق.',
            'strengths' => [
                ['key' => 'saudi-market', 'title' => 'خبرة بالسوق السعودي', 'description' => 'فهم عملي لبيئة الأعمال في المملكة ومتطلباتها التنظيمية واحتياجات السوق.'],
                ['key' => 'integrated-solutions', 'title' => 'حلول أعمال متكاملة', 'description' => 'خدمات مترابطة تشمل التجارة والتصنيع والمقاولات والتقنية ودعم الأعمال.'],
                ['key' => 'quality-compliance', 'title' => 'الجودة والامتثال', 'description' => 'تنفيذ مسؤول يراعي المعايير المهنية والمتطلبات التنظيمية واحتياجات العملاء.'],
                ['key' => 'technology-delivery', 'title' => 'تنفيذ مدعوم بالتقنية', 'description' => 'أنظمة حديثة وأدوات رقمية وابتكار عملي يعزز الكفاءة والوضوح والتحكم.'],
                ['key' => 'reliable-execution', 'title' => 'تنفيذ موثوق', 'description' => 'تخطيط منظم وتنسيق مسؤول وتنفيذ منضبط في مختلف مراحل العمل.'],
                ['key' => 'partnership', 'title' => 'شراكة طويلة الأمد', 'description' => 'نهج يركز على بناء علاقات مستدامة قائمة على الثقة والاستجابة ونجاح العملاء.'],
            ],
        ],
    ];
}

function homepageWhyHidayathFallbackShowcase(): array
{
    return [
        ['key' => 'trading', 'labels' => ['en' => 'Trading', 'ar' => 'التجارة'], 'image' => '/assets/images/divisions/trading.webp'],
        ['key' => 'manufacturing', 'labels' => ['en' => 'Manufacturing', 'ar' => 'التصنيع'], 'image' => '/assets/images/divisions/manufacturing.webp'],
        ['key' => 'contracting', 'labels' => ['en' => 'Contracting', 'ar' => 'المقاولات'], 'image' => '/assets/images/divisions/contracting.webp'],
        ['key' => 'general-supplies', 'labels' => ['en' => 'General Supplies', 'ar' => 'التوريدات العامة'], 'image' => '/assets/images/divisions/general-supplies.webp'],
        ['key' => 'business-setup', 'labels' => ['en' => 'Business Setup', 'ar' => 'تأسيس الأعمال'], 'image' => '/assets/images/divisions/business-setup.webp'],
        ['key' => 'government-relations', 'labels' => ['en' => 'Government Relations', 'ar' => 'العلاقات الحكومية'], 'image' => '/assets/images/divisions/government-relations.webp'],
        ['key' => 'visa-services', 'labels' => ['en' => 'Visa Services', 'ar' => 'خدمات التأشيرات'], 'image' => '/assets/images/divisions/visa-services.webp'],
        ['key' => 'technology-solutions', 'labels' => ['en' => 'Professional Services', 'ar' => 'الخدمات المهنية'], 'image' => '/assets/images/divisions/technology-solutions.webp'],
    ];
}

function homepageWhyHidayathSafeImagePath(mixed $value): string
{
    $path = trim(is_string($value) ? $value : '');
    if (
        $path === ''
        || $path[0] !== '/'
        || str_starts_with($path, '//')
        || str_contains($path, '..')
    ) {
        return '';
    }

    $absolutePath = dirname(__DIR__)
        . str_replace('/', DIRECTORY_SEPARATOR, $path);
    if (!is_file($absolutePath)) {
        return '';
    }

    return $path;
}

function homepageWhyHidayathLoadShowcase(
    PDO $pdo,
    string $languageCode
): array {
    $showcase = homepageWhyHidayathFallbackShowcase();
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            item.item_key,
            requested.title AS requested_title,
            english.title AS english_title,
            media.file_path
        FROM website_section_items item
        INNER JOIN website_page_sections section
            ON section.id = item.section_id
        INNER JOIN website_pages page
            ON page.id = section.page_id
        LEFT JOIN website_section_item_translations requested
            ON requested.item_id = item.id
           AND requested.language_code = ?
        LEFT JOIN website_section_item_translations english
            ON english.item_id = item.id
           AND english.language_code = 'en'
        LEFT JOIN website_page_media media
            ON media.id = (
                SELECT candidate.id
                FROM website_page_media candidate
                WHERE candidate.page_id = page.id
                  AND candidate.section_id = section.id
                  AND candidate.item_id = item.id
                  AND candidate.media_key = 'image'
                  AND candidate.media_type = 'IMAGE'
                  AND candidate.is_enabled = 1
                ORDER BY candidate.display_order ASC, candidate.id ASC
                LIMIT 1
            )
        WHERE page.page_key = 'home'
          AND section.section_key = 'business_divisions'
          AND section.section_type = 'BUSINESS_DIVISIONS'
          AND item.item_type = 'BUSINESS_DIVISION'
        SQL
    );
    $statement->execute([$languageCode]);

    $cms = [];
    foreach ($statement->fetchAll() as $row) {
        $cms[(string)$row['item_key']] = $row;
    }

    foreach ($showcase as &$tile) {
        $row = $cms[$tile['key']] ?? null;
        if (!is_array($row)) {
            continue;
        }

        $title = trim((string)($row['requested_title'] ?? ''));
        if ($title === '') {
            $title = trim((string)($row['english_title'] ?? ''));
        }
        if ($title !== '') {
            $tile['labels'][$languageCode] = $title;
        }

        $image = homepageWhyHidayathSafeImagePath($row['file_path'] ?? null);
        if ($image !== '') {
            $tile['image'] = $image;
        }
    }
    unset($tile);

    return $showcase;
}

function homepageWhyHidayathLoad(
    PDO $pdo,
    string $languageCode
): array {
    $languageCode = $languageCode === 'ar' ? 'ar' : 'en';
    $fallbacks = homepageWhyHidayathFallbackContent();
    $fallback = $fallbacks[$languageCode];
    $showcase = homepageWhyHidayathLoadShowcase($pdo, $languageCode);

    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            section.id,
            page.status AS page_status,
            section.is_enabled,
            section.status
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

    if (!is_array($section)) {
        return [
            'found' => false,
            'visible' => true,
            'content_available' => true,
            'used_fallback' => true,
            'failure' => 'missing_section',
            'content' => $fallback,
            'showcase' => $showcase,
        ];
    }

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
            'content' => null,
            'showcase' => [],
        ];
    }

    $translationStatement = $pdo->prepare(
        <<<'SQL'
        SELECT language_code, kicker, heading, body, extra_json
        FROM website_page_section_translations
        WHERE section_id = ?
          AND language_code IN (?, 'en')
        SQL
    );
    $translationStatement->execute([(int)$section['id'], $languageCode]);
    $translations = [];
    foreach ($translationStatement->fetchAll() as $row) {
        $translations[(string)$row['language_code']] = $row;
    }
    $usedTranslationFallback =
        !isset($translations[$languageCode])
        && isset($translations['en']);
    $translation = $translations[$languageCode] ?? $translations['en'] ?? null;

    if (!is_array($translation)) {
        return [
            'found' => true,
            'visible' => true,
            'content_available' => true,
            'used_fallback' => true,
            'failure' => 'missing_section_translation',
            'content' => $fallback,
            'showcase' => $showcase,
        ];
    }

    try {
        $extra = json_decode(
            (string)($translation['extra_json'] ?? ''),
            true,
            16,
            JSON_THROW_ON_ERROR
        );
    } catch (JsonException $exception) {
        $extra = null;
    }

    $content = [
        'kicker' => trim((string)($translation['kicker'] ?? '')),
        'headline' => trim((string)($translation['heading'] ?? '')),
        'introduction' => trim((string)($translation['body'] ?? '')),
        'visual_eyebrow' => is_array($extra)
            ? trim((string)($extra['visual_eyebrow'] ?? ''))
            : '',
        'visual_label' => is_array($extra)
            ? trim((string)($extra['visual_label'] ?? ''))
            : '',
        'strengths' => [],
    ];

    foreach (['kicker', 'headline', 'introduction', 'visual_eyebrow', 'visual_label'] as $field) {
        if ($content[$field] === '') {
            return [
                'found' => true,
                'visible' => true,
                'content_available' => true,
                'used_fallback' => true,
                'failure' => 'invalid_section_content',
                'content' => $fallback,
                'showcase' => $showcase,
            ];
        }
    }

    $itemStatement = $pdo->prepare(
        <<<'SQL'
        SELECT
            item.item_key,
            item.display_order,
            item.is_enabled,
            item.status,
            requested.title AS requested_title,
            requested.description AS requested_description,
            english.title AS english_title,
            english.description AS english_description
        FROM website_section_items item
        LEFT JOIN website_section_item_translations requested
            ON requested.item_id = item.id
           AND requested.language_code = ?
        LEFT JOIN website_section_item_translations english
            ON english.item_id = item.id
           AND english.language_code = 'en'
        WHERE item.section_id = ?
          AND item.item_type = 'WHY_STRENGTH'
        ORDER BY item.display_order ASC, item.id ASC
        SQL
    );
    $itemStatement->execute([$languageCode, (int)$section['id']]);
    $items = [];
    foreach ($itemStatement->fetchAll() as $row) {
        $items[(string)$row['item_key']] = $row;
    }

    $fallbackStrengths = [];
    $strengthCandidates = [];
    foreach ($fallback['strengths'] as $fallbackIndex => $strength) {
        $itemKey = (string)$strength['key'];
        $fallbackStrengths[$itemKey] = $strength;
        $row = $items[$itemKey] ?? null;
        $strengthCandidates[] = [
            'key' => $itemKey,
            'order' => is_array($row)
                ? (int)$row['display_order']
                : (($fallbackIndex + 1) * 10),
            'fallback_index' => $fallbackIndex,
        ];
    }
    usort(
        $strengthCandidates,
        static fn (array $left, array $right): int =>
            [$left['order'], $left['fallback_index']]
            <=> [$right['order'], $right['fallback_index']]
    );

    $usedStrengthFallback = false;
    foreach ($strengthCandidates as $candidate) {
        $itemKey = (string)$candidate['key'];
        $row = $items[$itemKey] ?? null;
        if (!is_array($row)) {
            $content['strengths'][] = $fallbackStrengths[$itemKey];
            $usedStrengthFallback = true;
            continue;
        }
        if ((int)$row['is_enabled'] !== 1 || (string)$row['status'] !== 'PUBLISHED') {
            continue;
        }

        $title = trim((string)($row['requested_title'] ?? ''));
        $description = trim((string)($row['requested_description'] ?? ''));
        if ($title === '' || $description === '') {
            $title = trim((string)($row['english_title'] ?? ''));
            $description = trim((string)($row['english_description'] ?? ''));
            $usedStrengthFallback = true;
        }

        if ($title !== '' && $description !== '') {
            $content['strengths'][] = [
                'key' => $itemKey,
                'title' => $title,
                'description' => $description,
            ];
        } else {
            $content['strengths'][] = $fallbackStrengths[$itemKey];
            $usedStrengthFallback = true;
        }
    }

    $usedPartialFallback =
        $usedTranslationFallback || $usedStrengthFallback;

    return [
        'found' => true,
        'visible' => true,
        'content_available' => true,
        'used_fallback' => $usedPartialFallback,
        'failure' => $usedPartialFallback
            ? 'partial_content_fallback'
            : null,
        'content' => $content,
        'showcase' => $showcase,
    ];
}
