<?php

declare(strict_types=1);

function websiteHomeCtaDecodeJson(mixed $value): array
{
    if (!is_string($value) || trim($value) === '') {
        return [];
    }

    try {
        $decoded = json_decode(
            $value,
            true,
            16,
            JSON_THROW_ON_ERROR
        );
    } catch (JsonException $exception) {
        return [];
    }

    return is_array($decoded) ? $decoded : [];
}

function websiteHomeCtaSafeActionUrl(string $url): string
{
    $url = trim($url);

    if ($url === '') {
        return '';
    }

    if (
        str_starts_with($url, '/')
        && !str_starts_with($url, '//')
        && !str_contains($url, "\0")
    ) {
        return $url;
    }

    $parts = parse_url($url);

    if (
        !is_array($parts)
        || strtolower((string)($parts['scheme'] ?? '')) !== 'https'
        || trim((string)($parts['host'] ?? '')) === ''
    ) {
        return '';
    }

    return $url;
}

function websiteHomeCtaSafeExternalUrl(string $url): string
{
    $url = trim($url);

    if ($url === '') {
        return '';
    }

    $parts = parse_url($url);

    if (
        !is_array($parts)
        || strtolower((string)($parts['scheme'] ?? '')) !== 'https'
        || trim((string)($parts['host'] ?? '')) === ''
    ) {
        return '';
    }

    return $url;
}

function websiteHomeCtaTelephoneHref(string $telephone): string
{
    $telephone = trim($telephone);

    if ($telephone === '') {
        return '';
    }

    $normalized = preg_replace(
        '/[^0-9+]/',
        '',
        $telephone
    );

    if (
        !is_string($normalized)
        || $normalized === ''
    ) {
        return '';
    }

    return 'tel:' . $normalized;
}

function websiteHomeCtaWhatsappHref(string $whatsapp): string
{
    $whatsapp = trim($whatsapp);

    if ($whatsapp === '') {
        return '';
    }

    $number = preg_replace(
        '/\D+/',
        '',
        $whatsapp
    );

    if (
        !is_string($number)
        || $number === ''
    ) {
        return '';
    }

    return 'https://wa.me/' . $number;
}

function websiteLoadHomeCta(
    PDO $pdo,
    string $languageCode
): ?array {
    $languageCode = strtolower(trim($languageCode));

    if (!in_array($languageCode, ['en', 'ar'], true)) {
        $languageCode = 'en';
    }

    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            section.id,
            section.settings_json,
            translation.kicker,
            translation.heading,
            translation.body,
            translation.button_label,
            translation.button_url,
            translation.extra_json
        FROM website_page_sections section
        INNER JOIN website_pages page
            ON page.id = section.page_id
        INNER JOIN website_page_section_translations translation
            ON translation.section_id = section.id
           AND translation.language_code = ?
        WHERE page.page_key = 'home'
          AND page.status = 'PUBLISHED'
          AND section.section_key = 'cta'
          AND section.section_type = 'CTA'
          AND section.status = 'PUBLISHED'
          AND section.is_enabled = 1
        LIMIT 1
        SQL
    );

    $statement->execute([$languageCode]);

    $row = $statement->fetch();

    if (!is_array($row)) {
        return null;
    }

    $settings = websiteHomeCtaDecodeJson(
        $row['settings_json'] ?? null
    );

    $extra = websiteHomeCtaDecodeJson(
        $row['extra_json'] ?? null
    );

    $phone = trim((string)($settings['phone'] ?? ''));
    $whatsapp = trim((string)($settings['whatsapp'] ?? ''));

    $socials = [];

    $socialMap = [
        'linkedin' => 'linkedin_url',
        'x' => 'x_url',
        'instagram' => 'instagram_url',
        'facebook' => 'facebook_url',
        'youtube' => 'youtube_url',
    ];

    foreach ($socialMap as $network => $settingKey) {
        $url = websiteHomeCtaSafeExternalUrl(
            (string)($settings[$settingKey] ?? '')
        );

        if ($url !== '') {
            $socials[$network] = $url;
        }
    }

    return [
        'kicker' => trim((string)($row['kicker'] ?? '')),
        'heading' => trim((string)($row['heading'] ?? '')),
        'body' => trim((string)($row['body'] ?? '')),

        'primary' => [
            'label' => trim(
                (string)($row['button_label'] ?? '')
            ),
            'url' => websiteHomeCtaSafeActionUrl(
                (string)($row['button_url'] ?? '')
            ),
        ],

        'secondary' => [
            'label' => trim(
                (string)(
                    $extra['secondary_cta_label']
                    ?? ''
                )
            ),
            'url' => websiteHomeCtaSafeActionUrl(
                (string)(
                    $extra['secondary_cta_url']
                    ?? ''
                )
            ),
        ],

        'phone' => [
            'display' => $phone,
            'href' => websiteHomeCtaTelephoneHref($phone),
        ],

        'whatsapp' => [
            'display' => $whatsapp,
            'href' => websiteHomeCtaWhatsappHref($whatsapp),
        ],

        'socials' => $socials,
    ];
}
