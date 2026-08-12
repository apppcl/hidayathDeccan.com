<?php

declare(strict_types=1);

function googlePlacesConfiguration(): array
{
    static $configuration = null;

    if (is_array($configuration)) {
        return $configuration;
    }

    $loaded = require __DIR__ . '/../config/google.php';
    $configuration = is_array($loaded) ? $loaded : [];

    return $configuration;
}

function googlePlacesValidPlaceId(string $placeId): bool
{
    $length = strlen($placeId);

    return $length >= 5
        && $length <= 255
        && preg_match('/\A[A-Za-z0-9._:-]+\z/', $placeId) === 1;
}

function googlePlacesSafeGoogleUri(mixed $value): ?string
{
    $uri = trim(is_string($value) ? $value : '');
    if ($uri === '' || filter_var($uri, FILTER_VALIDATE_URL) === false) {
        return null;
    }

    $parts = parse_url($uri);
    $scheme = strtolower((string)($parts['scheme'] ?? ''));
    $host = strtolower((string)($parts['host'] ?? ''));
    if ($scheme !== 'https' || $host === '') {
        return null;
    }

    $allowed = $host === 'google.com'
        || str_ends_with($host, '.google.com')
        || $host === 'googleusercontent.com'
        || str_ends_with($host, '.googleusercontent.com')
        || $host === 'maps.app.goo.gl'
        || $host === 'goo.gl';

    return $allowed ? $uri : null;
}

function googlePlacesNormalizeResponse(array $payload): array
{
    $rating = filter_var($payload['rating'] ?? null, FILTER_VALIDATE_FLOAT);
    $rating = is_float($rating) && $rating >= 0 && $rating <= 5
        ? $rating
        : null;
    $count = filter_var(
        $payload['userRatingCount'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]
    );
    $reviews = [];

    foreach (is_array($payload['reviews'] ?? null) ? $payload['reviews'] : [] as $review) {
        if (!is_array($review)) {
            continue;
        }

        $author = is_array($review['authorAttribution'] ?? null)
            ? $review['authorAttribution']
            : [];
        $authorName = trim((string)($author['displayName'] ?? ''));
        $reviewRating = filter_var($review['rating'] ?? null, FILTER_VALIDATE_FLOAT);
        $textValue = is_array($review['text'] ?? null)
            ? trim((string)($review['text']['text'] ?? ''))
            : '';

        if ($authorName === '' && $textValue === '') {
            continue;
        }

        $reviews[] = [
            'author_name' => $authorName,
            'author_uri' => googlePlacesSafeGoogleUri($author['uri'] ?? null),
            'author_photo_uri' => googlePlacesSafeGoogleUri($author['photoUri'] ?? null),
            'rating' => is_float($reviewRating) && $reviewRating >= 0 && $reviewRating <= 5
                ? $reviewRating
                : null,
            'relative_publish_time' => trim((string)($review['relativePublishTimeDescription'] ?? '')),
            'text' => $textValue,
            'google_maps_uri' => googlePlacesSafeGoogleUri($review['googleMapsUri'] ?? null),
        ];
    }

    return [
        'rating' => $rating,
        'user_rating_count' => is_int($count) ? $count : null,
        'google_maps_uri' => googlePlacesSafeGoogleUri($payload['googleMapsUri'] ?? null),
        'reviews' => array_slice($reviews, 0, 5),
    ];
}

function googlePlacesNormalizeCachedData(array $data): array
{
    $rating = filter_var($data['rating'] ?? null, FILTER_VALIDATE_FLOAT);
    $count = filter_var(
        $data['user_rating_count'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]
    );
    $reviews = [];

    foreach (is_array($data['reviews'] ?? null) ? $data['reviews'] : [] as $review) {
        if (!is_array($review)) {
            continue;
        }
        $reviewRating = filter_var($review['rating'] ?? null, FILTER_VALIDATE_FLOAT);
        $reviews[] = [
            'author_name' => trim((string)($review['author_name'] ?? '')),
            'author_uri' => googlePlacesSafeGoogleUri($review['author_uri'] ?? null),
            'author_photo_uri' => googlePlacesSafeGoogleUri($review['author_photo_uri'] ?? null),
            'rating' => is_float($reviewRating) && $reviewRating >= 0 && $reviewRating <= 5
                ? $reviewRating
                : null,
            'relative_publish_time' => trim((string)($review['relative_publish_time'] ?? '')),
            'text' => trim((string)($review['text'] ?? '')),
            'google_maps_uri' => googlePlacesSafeGoogleUri($review['google_maps_uri'] ?? null),
        ];
    }

    return [
        'rating' => is_float($rating) && $rating >= 0 && $rating <= 5 ? $rating : null,
        'user_rating_count' => is_int($count) ? $count : null,
        'google_maps_uri' => googlePlacesSafeGoogleUri($data['google_maps_uri'] ?? null),
        'reviews' => array_slice($reviews, 0, 5),
    ];
}

function googlePlacesCachePath(string $placeId, string $languageCode): ?string
{
    $configuration = googlePlacesConfiguration();
    $directory = trim((string)($configuration['cache_directory'] ?? ''));
    if ($directory === '' || !str_starts_with(str_replace('\\', '/', $directory), '/home/deccanpl/private/hidayathdeccan/')) {
        return null;
    }

    $key = hash('sha256', $placeId . '|' . $languageCode);

    return rtrim($directory, '/\\') . DIRECTORY_SEPARATOR . $key . '.json';
}

function googlePlacesReadCache(string $placeId, string $languageCode): ?array
{
    $path = googlePlacesCachePath($placeId, $languageCode);
    if ($path === null || !is_file($path) || !is_readable($path)) {
        return null;
    }

    $raw = file_get_contents($path);
    if (!is_string($raw) || $raw === '') {
        return null;
    }

    try {
        $cache = json_decode($raw, true, 16, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        return null;
    }

    if (
        !is_array($cache)
        || !is_int($cache['timestamp'] ?? null)
        || !is_array($cache['data'] ?? null)
    ) {
        return null;
    }

    return $cache;
}

function googlePlacesWriteCache(string $placeId, string $languageCode, array $data): bool
{
    $path = googlePlacesCachePath($placeId, $languageCode);
    if ($path === null) {
        return false;
    }

    $directory = dirname($path);
    if (!is_dir($directory) && !@mkdir($directory, 0750, true) && !is_dir($directory)) {
        return false;
    }

    if (!is_writable($directory)) {
        return false;
    }

    try {
        $encoded = json_encode(
            ['timestamp' => time(), 'data' => $data],
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );
    } catch (JsonException $exception) {
        return false;
    }

    $temporary = tempnam($directory, '.places-');
    if (!is_string($temporary)) {
        return false;
    }

    $written = file_put_contents($temporary, $encoded, LOCK_EX);
    if ($written === false || !@rename($temporary, $path)) {
        @unlink($temporary);
        return false;
    }

    @chmod($path, 0640);

    return true;
}

function googlePlacesFetch(string $placeId, string $languageCode, string $apiKey): ?array
{
    $url = 'https://places.googleapis.com/v1/places/' . rawurlencode($placeId)
        . '?languageCode=' . rawurlencode($languageCode === 'ar' ? 'ar' : 'en');
    $fieldMask = implode(',', [
        'id',
        'displayName',
        'formattedAddress',
        'rating',
        'userRatingCount',
        'reviews',
        'googleMapsUri',
    ]);
    $handle = curl_init($url);
    if ($handle === false) {
        return null;
    }

    curl_setopt_array($handle, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 7,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'X-Goog-Api-Key: ' . $apiKey,
            'X-Goog-FieldMask: ' . $fieldMask,
            'Accept-Language: ' . ($languageCode === 'ar' ? 'ar' : 'en'),
        ],
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
    ]);

    $response = curl_exec($handle);
    $status = (int)curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
    $errorNumber = curl_errno($handle);
    curl_close($handle);

    if ($errorNumber !== 0 || $status !== 200 || !is_string($response) || $response === '') {
        return null;
    }

    try {
        $payload = json_decode($response, true, 32, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        return null;
    }

    return is_array($payload) ? googlePlacesNormalizeResponse($payload) : null;
}

function googlePlacesDetails(
    string $placeId,
    string $languageCode,
    int $cacheDurationMinutes
): array {
    $languageCode = $languageCode === 'ar' ? 'ar' : 'en';
    $configuration = googlePlacesConfiguration();
    $apiKey = trim((string)($configuration['GOOGLE_PLACES_API_KEY'] ?? ''));
    $configured = googlePlacesValidPlaceId($placeId) && $apiKey !== '';
    $cache = googlePlacesValidPlaceId($placeId)
        ? googlePlacesReadCache($placeId, $languageCode)
        : null;
    $freshAfter = time() - ($cacheDurationMinutes * 60);

    if ($cache !== null && (int)$cache['timestamp'] >= $freshAfter) {
        return [
            'configured' => $configured,
            'available' => true,
            'used_stale_cache' => false,
            'cache_timestamp' => (int)$cache['timestamp'],
            'data' => googlePlacesNormalizeCachedData($cache['data']),
        ];
    }

    if ($configured) {
        $fresh = googlePlacesFetch($placeId, $languageCode, $apiKey);
        if ($fresh !== null) {
            googlePlacesWriteCache($placeId, $languageCode, $fresh);

            return [
                'configured' => true,
                'available' => true,
                'used_stale_cache' => false,
                'cache_timestamp' => time(),
                'data' => $fresh,
            ];
        }
    }

    if ($cache !== null) {
        return [
            'configured' => $configured,
            'available' => true,
            'used_stale_cache' => true,
            'cache_timestamp' => (int)$cache['timestamp'],
            'data' => googlePlacesNormalizeCachedData($cache['data']),
        ];
    }

    return [
        'configured' => $configured,
        'available' => false,
        'used_stale_cache' => false,
        'cache_timestamp' => null,
        'data' => null,
    ];
}

function googlePlacesCacheStatus(string $placeId): array
{
    $timestamps = [];
    foreach (['en', 'ar'] as $languageCode) {
        $cache = googlePlacesValidPlaceId($placeId)
            ? googlePlacesReadCache($placeId, $languageCode)
            : null;
        if ($cache !== null) {
            $timestamps[$languageCode] = (int)$cache['timestamp'];
        }
    }

    return $timestamps;
}
