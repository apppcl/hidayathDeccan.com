<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header(
        "Content-Security-Policy: default-src 'none'; " .
        "base-uri 'none'; frame-ancestors 'none'"
    );
}

try {
    if (adminIsAuthenticated()) {
        if (
            !adminSessionIsExpired() &&
            adminValidateDatabaseSession($adminDatabase)
        ) {
            adminTouchSession();
            adminRedirect('/admin/dashboard/');
        }

        adminClearAuthentication($adminDatabase);
    }

    if (adminAttemptRememberedAuthentication($adminDatabase)) {
        adminRedirect('/admin/dashboard/');
    }
} catch (Throwable $exception) {
    error_log('Admin entry authentication failed: ' . $exception->getMessage());
}

adminRedirect('/admin/login.php');
