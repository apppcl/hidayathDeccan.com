<?php

declare(strict_types=1);

function adminEscape(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function adminRequestMethod(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function adminIsPostRequest(): bool
{
    return adminRequestMethod() === 'POST';
}

function adminNormalizeEmail(string $email): string
{
    return strtolower(trim($email));
}

function adminRedirect(string $location, int $statusCode = 302): never
{
    if (!headers_sent()) {
        header('Location: ' . $location, true, $statusCode);
    }

    exit;
}

function adminCurrentPath(): string
{
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/admin/';
    $path = parse_url($requestUri, PHP_URL_PATH);

    return is_string($path) && $path !== ''
        ? $path
        : '/admin/';
}

function adminSafeInternalPath(
    ?string $path,
    string $fallback = '/admin/'
): string {
    if (!is_string($path)) {
        return $fallback;
    }

    $path = trim($path);

    if (
        $path === '' ||
        !str_starts_with($path, '/') ||
        str_starts_with($path, '//') ||
        preg_match('/[\r\n]/', $path) === 1
    ) {
        return $fallback;
    }

    $parts = parse_url($path);

    if (
        $parts === false ||
        isset($parts['scheme']) ||
        isset($parts['host'])
    ) {
        return $fallback;
    }

    return $path;
}

function adminClientIp(): string
{
    return trim((string)($_SERVER['REMOTE_ADDR'] ?? ''));
}

function adminUserAgent(): string
{
    return mb_substr(
        trim((string)($_SERVER['HTTP_USER_AGENT'] ?? '')),
        0,
        500
    );
}

function adminSecurityHash(string $value): ?string
{
    $value = trim($value);

    if ($value === '') {
        return null;
    }

    return hash('sha256', $value);
}

function adminClientIpHash(): ?string
{
    return adminSecurityHash(adminClientIp());
}

function adminFlashSet(string $type, string $message): void
{
    $_SESSION['admin_flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function adminFlashPull(): ?array
{
    $flash = $_SESSION['admin_flash'] ?? null;
    unset($_SESSION['admin_flash']);

    return is_array($flash) ? $flash : null;
}