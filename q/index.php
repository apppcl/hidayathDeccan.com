<?php

require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/employee_cards_analytics_shared.php';
require_once __DIR__ . '/../includes/employee_cards_qr_shared.php';

header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, max-age=0');
header('Referrer-Policy: no-referrer');

function hsd_q_send_not_found() {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    header('X-Robots-Tag: noindex, nofollow');
    echo 'Not found';
    exit;
}

function hsd_q_raw_token_from_request() {
    $path = trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');

    if (!preg_match('/\Aq\/([a-f0-9]{64})\z/D', $path, $matches)) {
        return '';
    }

    return $matches[1];
}

function hsd_q_find_active_employee(PDO $pdo, $tokenDigest) {
    $statement = $pdo->prepare("
        SELECT
            qr.id AS qr_code_id,
            employee.id AS id,
            employee.public_slug,
            employee.is_public,
            employee.status,
            employee.published_at
        FROM website_employee_qr_codes qr
        INNER JOIN website_employees employee
            ON employee.id = qr.employee_id
        WHERE qr.qr_token = ?
          AND qr.status = 'ACTIVE'
          AND employee.is_public = 1
          AND employee.status = 'ACTIVE'
          AND employee.published_at IS NOT NULL
        LIMIT 1
    ");
    $statement->execute([(string)$tokenDigest]);
    $record = $statement->fetch(PDO::FETCH_ASSOC);

    return is_array($record) ? $record : null;
}

$method = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if (!in_array($method, ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Method not allowed';
    exit;
}

$rawToken = hsd_q_raw_token_from_request();
if ($rawToken === '') {
    hsd_q_send_not_found();
}

try {
    $pdo = websiteDatabase();
    $qrRecord = hsd_q_find_active_employee(
        $pdo,
        hash('sha256', $rawToken)
    );
} catch (Throwable $exception) {
    error_log('Employee QR redirect lookup failed: ' . $exception->getMessage());
    hsd_q_send_not_found();
}

if (!is_array($qrRecord) || !hsd_employee_qr_is_eligible($qrRecord)) {
    hsd_q_send_not_found();
}

$redirectPath = hsd_employee_qr_profile_path($qrRecord['public_slug'] ?? '');
if ($redirectPath === '') {
    hsd_q_send_not_found();
}

if ($method === 'GET') {
    $languageCode = hsd_employee_cards_analytics_language_code(
        $_GET['lang'] ?? null
    );

    try {
        hsd_employee_cards_analytics_record_qr_scan(
            $pdo,
            $qrRecord,
            $languageCode
        );
    } catch (Throwable $exception) {
        error_log('Employee QR scan analytics failed: ' . $exception->getMessage());
    }
}

header('Location: ' . $redirectPath, true, 302);
exit;
