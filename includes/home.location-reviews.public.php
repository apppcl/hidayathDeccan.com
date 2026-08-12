<?php

declare(strict_types=1);

require_once __DIR__ . '/google.places.service.php';

function homepageLocationReviewsFallbackContent(): array
{
    return [
        'en' => [
            'kicker' => 'Location & Reviews',
            'heading' => 'Visit Hidayath Deccan',
            'description' => 'Find our Riyadh location and see what customers are saying about their experience with Hidayath Deccan.',
        ],
        'ar' => [
            'kicker' => 'الموقع والتقييمات',
            'heading' => 'تفضل بزيارة هيدايث ديكان',
            'description' => 'تعرّف على موقعنا في الرياض واطّلع على تقييمات العملاء وتجاربهم مع هيدايث ديكان.',
        ],
    ];
}

function homepageLocationReviewsDefaultSettings(): array
{
    return [
        'google_place_id' => '',
        'review_limit' => 3,
        'cache_duration_minutes' => 360,
        'location_name_en' => 'Hidayath Deccan',
        'location_name_ar' => 'هيدايث ديكان',
        'address_en' => 'Riyadh, Saudi Arabia',
        'address_ar' => 'الرياض، المملكة العربية السعودية',
        'get_directions_label_en' => 'Get Directions',
        'get_directions_label_ar' => 'الحصول على الاتجاهات',
        'read_reviews_label_en' => 'Read All Reviews',
        'read_reviews_label_ar' => 'عرض جميع التقييمات',
    ];
}

function homepageLocationReviewsSettings(mixed $settingsJson): array
{
    $defaults = homepageLocationReviewsDefaultSettings();
    $raw = trim(is_string($settingsJson) ? $settingsJson : '');
    if ($raw === '') {
        return ['settings' => $defaults, 'used_fallback' => true];
    }

    try {
        $decoded = json_decode($raw, true, 16, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        return ['settings' => $defaults, 'used_fallback' => true];
    }

    if (!is_array($decoded)) {
        return ['settings' => $defaults, 'used_fallback' => true];
    }

    $settings = array_merge($defaults, $decoded);
    $reviewLimit = filter_var(
        $settings['review_limit'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 5]]
    );
    $cacheDuration = filter_var(
        $settings['cache_duration_minutes'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 15, 'max_range' => 1440]]
    );
    $usedFallback = false;
    if (!is_int($reviewLimit)) {
        $reviewLimit = 3;
        $usedFallback = true;
    }
    if (!is_int($cacheDuration)) {
        $cacheDuration = 360;
        $usedFallback = true;
    }

    $settings['review_limit'] = $reviewLimit;
    $settings['cache_duration_minutes'] = $cacheDuration;

    foreach (array_keys($defaults) as $key) {
        if (in_array($key, ['review_limit', 'cache_duration_minutes'], true)) {
            continue;
        }
        $settings[$key] = trim(is_string($settings[$key] ?? null) ? $settings[$key] : '');
    }

    return ['settings' => $settings, 'used_fallback' => $usedFallback];
}

function homepageLocationReviewsTranslation(array $translation): ?array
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

function homepageLocationReviewsMapUrls(array $settings, string $languageCode): array
{
    $suffix = $languageCode === 'ar' ? 'ar' : 'en';
    $placeId = trim((string)($settings['google_place_id'] ?? ''));
    $locationName = trim((string)($settings['location_name_' . $suffix] ?? ''));
    $address = trim((string)($settings['address_' . $suffix] ?? ''));
    $query = $locationName !== '' && $address !== ''
        ? $locationName . ', ' . $address
        : ($locationName !== '' ? $locationName : $address);

    if ($placeId === '' && $query === '') {
        return ['embed_url' => null, 'directions_url' => null];
    }

    $configuration = googlePlacesConfiguration();
    $embedKey = trim((string)($configuration['GOOGLE_MAPS_EMBED_API_KEY'] ?? ''));
    if ($embedKey !== '' && googlePlacesValidPlaceId($placeId)) {
        $embedUrl = 'https://www.google.com/maps/embed/v1/place?key='
            . rawurlencode($embedKey)
            . '&q=place_id:' . rawurlencode($placeId)
            . '&language=' . rawurlencode($suffix);
    } else {
        $embedQuery = googlePlacesValidPlaceId($placeId)
            ? 'place_id:' . $placeId
            : $query;
        $embedUrl = 'https://www.google.com/maps?q=' . rawurlencode($embedQuery)
            . '&output=embed&hl=' . rawurlencode($suffix);
    }

    $directionsQuery = $query !== '' ? $query : $placeId;
    $directionsUrl = 'https://www.google.com/maps/dir/?api=1&destination='
        . rawurlencode($directionsQuery);
    if (googlePlacesValidPlaceId($placeId)) {
        $directionsUrl .= '&destination_place_id=' . rawurlencode($placeId);
    }

    return ['embed_url' => $embedUrl, 'directions_url' => $directionsUrl];
}

function homepageLocationReviewsLoad(PDO $pdo, string $languageCode): array
{
    $languageCode = $languageCode === 'ar' ? 'ar' : 'en';
    $fallbacks = homepageLocationReviewsFallbackContent();
    $result = [
        'found' => false,
        'visible' => false,
        'content_available' => false,
        'used_fallback' => false,
        'failure' => null,
        'content' => $fallbacks[$languageCode],
        'location' => [],
        'google' => [
            'configured' => false,
            'available' => false,
            'used_stale_cache' => false,
            'rating' => null,
            'user_rating_count' => null,
            'google_maps_uri' => null,
        ],
        'reviews' => [],
    ];

    try {
        $statement = $pdo->prepare(
            <<<'SQL'
            SELECT
                section.id,
                section.is_enabled,
                section.status,
                section.settings_json,
                page.status AS page_status
            FROM website_page_sections section
            INNER JOIN website_pages page ON page.id = section.page_id
            WHERE page.page_key = 'home'
              AND section.section_key = 'location_reviews'
              AND section.section_type = 'LOCATION_REVIEWS'
            LIMIT 1
            SQL
        );
        $statement->execute();
        $section = $statement->fetch();
    } catch (Throwable $exception) {
        error_log('Homepage Location Reviews section could not be loaded.');
        $result['failure'] = 'section_load_failed';
        return $result;
    }

    if (!is_array($section)) {
        $result['failure'] = 'missing_section';
        return $result;
    }

    $result['found'] = true;
    if (
        (string)$section['page_status'] !== 'PUBLISHED'
        || (int)$section['is_enabled'] !== 1
        || (string)$section['status'] !== 'PUBLISHED'
    ) {
        return $result;
    }

    $settingsResult = homepageLocationReviewsSettings($section['settings_json'] ?? null);
    $settings = $settingsResult['settings'];
    $result['used_fallback'] = (bool)$settingsResult['used_fallback'];

    try {
        $translationStatement = $pdo->prepare(
            <<<'SQL'
            SELECT language_code, kicker, heading, subheading
            FROM website_page_section_translations
            WHERE section_id = ?
              AND language_code IN (?, 'en')
            SQL
        );
        $translationStatement->execute([(int)$section['id'], $languageCode]);
        $translations = [];
        foreach ($translationStatement->fetchAll() as $translation) {
            $translations[(string)$translation['language_code']] = $translation;
        }

        $content = isset($translations[$languageCode])
            ? homepageLocationReviewsTranslation($translations[$languageCode])
            : null;
        if ($content === null && $languageCode === 'ar' && isset($translations['en'])) {
            $content = homepageLocationReviewsTranslation($translations['en']);
            $result['used_fallback'] = true;
        }
        if ($content !== null) {
            $result['content'] = $content;
        } else {
            $result['used_fallback'] = true;
        }
    } catch (Throwable $exception) {
        error_log('Homepage Location Reviews translation could not be loaded.');
        $result['used_fallback'] = true;
        $result['failure'] = 'translation_load_failed';
    }

    $suffix = $languageCode === 'ar' ? 'ar' : 'en';
    $mapUrls = homepageLocationReviewsMapUrls($settings, $languageCode);
    $placeId = trim((string)$settings['google_place_id']);
    $googleResult = googlePlacesDetails(
        $placeId,
        $languageCode,
        (int)$settings['cache_duration_minutes']
    );
    $googleData = is_array($googleResult['data'] ?? null) ? $googleResult['data'] : [];
    $reviews = is_array($googleData['reviews'] ?? null) ? $googleData['reviews'] : [];

    $result['visible'] = true;
    $result['content_available'] = true;
    $result['location'] = [
        'name' => trim((string)$settings['location_name_' . $suffix]),
        'address' => trim((string)$settings['address_' . $suffix]),
        'get_directions_label' => trim((string)$settings['get_directions_label_' . $suffix]),
        'read_reviews_label' => trim((string)$settings['read_reviews_label_' . $suffix]),
        'embed_url' => $mapUrls['embed_url'],
        'directions_url' => $mapUrls['directions_url'],
    ];
    $result['google'] = [
        'configured' => (bool)$googleResult['configured'],
        'available' => (bool)$googleResult['available'],
        'used_stale_cache' => (bool)$googleResult['used_stale_cache'],
        'rating' => $googleData['rating'] ?? null,
        'user_rating_count' => $googleData['user_rating_count'] ?? null,
        'google_maps_uri' => googlePlacesSafeGoogleUri($googleData['google_maps_uri'] ?? null),
    ];
    $result['reviews'] = array_slice($reviews, 0, (int)$settings['review_limit']);

    return $result;
}
