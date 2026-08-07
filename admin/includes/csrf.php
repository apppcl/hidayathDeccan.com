<?php

declare(strict_types=1);

const ADMIN_CSRF_SESSION_KEY = 'admin_csrf_token';

function adminCsrfToken(): string
{
    $token = $_SESSION[ADMIN_CSRF_SESSION_KEY] ?? null;

    if (!is_string($token) || strlen($token) < 64) {
        $token = bin2hex(random_bytes(32));
        $_SESSION[ADMIN_CSRF_SESSION_KEY] = $token;
    }

    return $token;
}

function adminCsrfField(): string
{
    return sprintf(
        '<input type="hidden" name="_csrf" value="%s">',
        adminEscape(adminCsrfToken())
    );
}

function adminCsrfIsValid(?string $submittedToken): bool
{
    $sessionToken = $_SESSION[ADMIN_CSRF_SESSION_KEY] ?? null;

    if (
        !is_string($sessionToken) ||
        !is_string($submittedToken) ||
        $sessionToken === '' ||
        $submittedToken === ''
    ) {
        return false;
    }

    return hash_equals($sessionToken, $submittedToken);
}

function adminRequireValidCsrf(): void
{
    $submittedToken = $_POST['_csrf'] ?? null;

    if (!adminCsrfIsValid(
        is_string($submittedToken) ? $submittedToken : null
    )) {
        http_response_code(419);

        echo 'The security token is invalid or expired.';
        exit;
    }
}

function adminRotateCsrfToken(): string
{
    unset($_SESSION[ADMIN_CSRF_SESSION_KEY]);

    return adminCsrfToken();
}