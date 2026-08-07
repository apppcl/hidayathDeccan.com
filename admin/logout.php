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
        "base-uri 'none'; form-action 'self'; frame-ancestors 'none'"
    );
}

if (!adminIsPostRequest()) {
    header('Allow: POST');
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

adminRequireAuthentication($adminDatabase);
adminRequireValidCsrf();
adminLogoutWithRememberCleanup($adminDatabase);
adminRedirect('/admin/login.php?reason=logged_out', 303);
