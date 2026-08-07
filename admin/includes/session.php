<?php

declare(strict_types=1);

const ADMIN_SESSION_COOKIE = 'hdc_admin_session';
const ADMIN_SESSION_IDLE_SECONDS = 1800;
const ADMIN_SESSION_ABSOLUTE_SECONDS = 28800;

function adminIsHttpsRequest(): bool
{
    if (
        isset($_SERVER['HTTPS']) &&
        strtolower((string)$_SERVER['HTTPS']) !== 'off'
    ) {
        return true;
    }

    return ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

function adminStartSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_name(ADMIN_SESSION_COOKIE);

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/admin',
        'domain' => '',
        'secure' => adminIsHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');

    if (adminIsHttpsRequest()) {
        ini_set('session.cookie_secure', '1');
    }

    session_start();

    if (!isset($_SESSION['admin_session_started_at'])) {
        $_SESSION['admin_session_started_at'] = time();
    }

    if (!isset($_SESSION['admin_last_activity_at'])) {
        $_SESSION['admin_last_activity_at'] = time();
    }
}

function adminSessionIsExpired(): bool
{
    $now = time();

    $startedAt = (int)($_SESSION['admin_session_started_at'] ?? 0);
    $lastActivityAt = (int)($_SESSION['admin_last_activity_at'] ?? 0);

    if ($startedAt <= 0 || $lastActivityAt <= 0) {
        return false;
    }

    if (($now - $lastActivityAt) > ADMIN_SESSION_IDLE_SECONDS) {
        return true;
    }

    return ($now - $startedAt) > ADMIN_SESSION_ABSOLUTE_SECONDS;
}

function adminTouchSession(): void
{
    $_SESSION['admin_last_activity_at'] = time();
}

function adminRegenerateSession(): void
{
    session_regenerate_id(true);

    $_SESSION['admin_session_started_at'] = time();
    $_SESSION['admin_last_activity_at'] = time();
}

function adminDestroyPhpSession(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $parameters = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 42000,
                'path' => $parameters['path'] ?: '/admin',
                'domain' => $parameters['domain'] ?? '',
                'secure' => (bool)($parameters['secure'] ?? false),
                'httponly' => (bool)($parameters['httponly'] ?? true),
                'samesite' => 'Lax',
            ]
        );
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}