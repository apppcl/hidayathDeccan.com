<?php

declare(strict_types=1);

function adminSendShellSecurityHeaders(): void
{
    if (headers_sent()) {
        return;
    }

    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header(
        "Content-Security-Policy: default-src 'self'; " .
        "base-uri 'none'; connect-src 'self'; font-src 'self'; " .
        "form-action 'self'; frame-ancestors 'none'; " .
        "img-src 'self' data:; object-src 'none'; " .
        "script-src 'self'; style-src 'self'"
    );
}

function adminResolveShellLanguage(mixed $requested, mixed $preferred): string
{
    if (is_string($requested) && in_array($requested, ['en', 'ar'], true)) {
        return $requested;
    }

    return is_string($preferred) && $preferred === 'ar' ? 'ar' : 'en';
}

function adminShellSafePath(mixed $path): string
{
    $safePath = adminSafeInternalPath(
        is_string($path) ? $path : null,
        '/admin/dashboard/'
    );
    $pathOnly = parse_url($safePath, PHP_URL_PATH);

    if (
        !is_string($pathOnly) ||
        !str_starts_with($pathOnly, '/admin/') ||
        str_contains($safePath, '\\')
    ) {
        return '/admin/dashboard/';
    }

    return $safePath;
}

function adminShellLanguageUrl(string $language, mixed $currentPath = null): string
{
    $safePath = adminShellSafePath(
        $currentPath ?? adminCurrentPath()
    );
    $pathOnly = parse_url($safePath, PHP_URL_PATH);

    return (is_string($pathOnly) ? $pathOnly : '/admin/dashboard/') .
        '?' . http_build_query(
            ['lang' => $language === 'ar' ? 'ar' : 'en'],
            '',
            '&',
            PHP_QUERY_RFC3986
        );
}
