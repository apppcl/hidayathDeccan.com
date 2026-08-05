<?php

function hsd_employee_cards_analytics_trim($value) {
    return trim((string)$value);
}

function hsd_employee_cards_analytics_positive_id($value) {
    $value = hsd_employee_cards_analytics_trim($value);

    if ($value === '' || !ctype_digit($value)) {
        return 0;
    }

    $id = (int)$value;

    return $id > 0 ? $id : 0;
}

function hsd_employee_cards_analytics_is_employee_trackable($employee) {
    return hsd_employee_cards_analytics_positive_id($employee['id'] ?? 0) > 0
        && (int)($employee['is_public'] ?? 0) === 1
        && strtoupper(hsd_employee_cards_analytics_trim($employee['status'] ?? '')) === 'ACTIVE'
        && hsd_employee_cards_analytics_trim($employee['published_at'] ?? '') !== '';
}

function hsd_employee_cards_analytics_limited_text($value, $limit = 500) {
    $value = str_replace(["\0", "\r", "\n"], '', (string)$value);
    $value = trim($value);

    if ($value === '') {
        return null;
    }

    $limit = max(1, (int)$limit);

    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $limit, 'UTF-8');
    }

    return substr($value, 0, $limit);
}

function hsd_employee_cards_analytics_header($key, $limit = 500) {
    return hsd_employee_cards_analytics_limited_text($_SERVER[$key] ?? '', $limit);
}

function hsd_employee_cards_analytics_client_ip() {
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'] as $key) {
        if (empty($_SERVER[$key])) {
            continue;
        }

        $ip = trim(explode(',', (string)$_SERVER[$key])[0]);
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
    }

    return '';
}

function hsd_employee_cards_analytics_ip_hash() {
    $ip = hsd_employee_cards_analytics_client_ip();

    return $ip === '' ? null : hash('sha256', $ip);
}

function hsd_employee_cards_analytics_session_hash() {
    return null;
}

function hsd_employee_cards_analytics_user_agent() {
    return hsd_employee_cards_analytics_header('HTTP_USER_AGENT', 500);
}

function hsd_employee_cards_analytics_referrer() {
    return hsd_employee_cards_analytics_header('HTTP_REFERER', 500);
}

function hsd_employee_cards_analytics_is_bot() {
    $ua = strtolower((string)hsd_employee_cards_analytics_user_agent());
    if ($ua === '' || $ua === '-') {
        return true;
    }

    $bots = [
        'ahrefsbot',
        'semrushbot',
        'mj12bot',
        'dotbot',
        'blexbot',
        'petalbot',
        'bytespider',
        'yandexbot',
        'baiduspider',
        'megaindex',
        'serpstatbot',
        'crawler',
        'spider',
        'scrapy',
        'python-requests',
        'curl',
        'wget',
        'go-http-client',
        'palo alto networks',
        'paloaltonetworks',
        'expanse',
        'censys',
        'shodan',
        'zoomeye',
        'securitytrails',
    ];

    foreach ($bots as $bot) {
        if (strpos($ua, $bot) !== false) {
            return true;
        }
    }

    return false;
}

function hsd_employee_cards_analytics_browser_name() {
    $ua = strtolower((string)hsd_employee_cards_analytics_user_agent());

    if (strpos($ua, 'edg') !== false) {
        return 'Edge';
    }

    if (strpos($ua, 'chrome') !== false) {
        return 'Chrome';
    }

    if (strpos($ua, 'firefox') !== false) {
        return 'Firefox';
    }

    if (strpos($ua, 'safari') !== false && strpos($ua, 'chrome') === false) {
        return 'Safari';
    }

    if (strpos($ua, 'opera') !== false || strpos($ua, 'opr/') !== false) {
        return 'Opera';
    }

    if (strpos($ua, 'msie') !== false || strpos($ua, 'trident') !== false) {
        return 'Internet Explorer';
    }

    return 'Unknown';
}

function hsd_employee_cards_analytics_device_type() {
    $ua = strtolower((string)hsd_employee_cards_analytics_user_agent());

    if (strpos($ua, 'tablet') !== false || strpos($ua, 'ipad') !== false) {
        return 'Tablet';
    }

    if (strpos($ua, 'mobile') !== false || strpos($ua, 'android') !== false || strpos($ua, 'iphone') !== false) {
        return 'Mobile';
    }

    return 'Desktop';
}

function hsd_employee_cards_analytics_operating_system() {
    $ua = strtolower((string)hsd_employee_cards_analytics_user_agent());

    if (strpos($ua, 'windows nt') !== false) {
        return 'Windows';
    }

    if (strpos($ua, 'android') !== false) {
        return 'Android';
    }

    if (strpos($ua, 'iphone') !== false || strpos($ua, 'ipad') !== false || strpos($ua, 'ios') !== false) {
        return 'iOS';
    }

    if (strpos($ua, 'mac os x') !== false || strpos($ua, 'macintosh') !== false) {
        return 'macOS';
    }

    if (strpos($ua, 'linux') !== false) {
        return 'Linux';
    }

    return 'Unknown';
}

function hsd_employee_cards_analytics_mark_once($event, $employeeId) {
    static $recorded = [];

    $employeeId = (int)$employeeId;
    if ($employeeId <= 0) {
        return false;
    }

    $key = implode('|', [
        (string)$event,
        (string)$employeeId,
        (string)($_SERVER['REQUEST_METHOD'] ?? 'GET'),
        (string)($_SERVER['REQUEST_URI'] ?? ''),
    ]);

    if (isset($recorded[$key])) {
        return false;
    }

    $recorded[$key] = true;

    return true;
}

function hsd_employee_cards_analytics_active_qr_code_id($pdo, $employeeId) {
    static $cache = [];

    if (!($pdo instanceof PDO)) {
        return null;
    }

    $employeeId = (int)$employeeId;
    if ($employeeId <= 0) {
        return null;
    }

    if (array_key_exists($employeeId, $cache)) {
        return $cache[$employeeId];
    }

    try {
        $stmt = $pdo->prepare("
            SELECT id
            FROM website_employee_qr_codes
            WHERE employee_id = ? AND status = 'ACTIVE'
            ORDER BY generated_at DESC, id DESC
            LIMIT 1
        ");
        $stmt->execute([$employeeId]);
        $id = (int)($stmt->fetchColumn() ?: 0);
        $cache[$employeeId] = $id > 0 ? $id : null;
    } catch (Throwable $e) {
        $cache[$employeeId] = null;
    }

    return $cache[$employeeId];
}

function hsd_employee_cards_analytics_insert_profile_view($pdo, $employee, $event, $qrCodeId = null) {
    if (!($pdo instanceof PDO) || !hsd_employee_cards_analytics_is_employee_trackable($employee)) {
        return false;
    }

    $employeeId = (int)$employee['id'];
    if (!hsd_employee_cards_analytics_mark_once($event, $employeeId) || hsd_employee_cards_analytics_is_bot()) {
        return false;
    }

    try {
        $stmt = $pdo->prepare('
            INSERT INTO website_employee_profile_views
                (employee_id, qr_code_id, ip_hash, session_hash, user_agent, referrer, country_code, city, device_type, browser_name, operating_system, viewed_at)
            VALUES
                (?, ?, ?, ?, ?, ?, NULL, NULL, ?, ?, ?, CURRENT_TIMESTAMP)
        ');
        $stmt->execute([
            $employeeId,
            $qrCodeId !== null && (int)$qrCodeId > 0 ? (int)$qrCodeId : null,
            hsd_employee_cards_analytics_ip_hash(),
            hsd_employee_cards_analytics_session_hash(),
            hsd_employee_cards_analytics_user_agent(),
            hsd_employee_cards_analytics_referrer(),
            hsd_employee_cards_analytics_device_type(),
            hsd_employee_cards_analytics_browser_name(),
            hsd_employee_cards_analytics_operating_system(),
        ]);
    } catch (Throwable $e) {
        error_log('Employee Cards profile analytics tracking failed: ' . $e->getMessage());
    }

    return true;
}

function hsd_employee_cards_analytics_touch_qr_code($pdo, $qrCodeId) {
    if (!($pdo instanceof PDO) || (int)$qrCodeId <= 0) {
        return;
    }

    try {
        $stmt = $pdo->prepare("
            UPDATE website_employee_qr_codes
            SET scan_count = scan_count + 1,
                last_scanned_at = CURRENT_TIMESTAMP,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
            LIMIT 1
        ");
        $stmt->execute([(int)$qrCodeId]);
    } catch (Throwable $e) {
        error_log('Employee Cards QR analytics tracking failed: ' . $e->getMessage());
    }
}

function hsd_employee_cards_analytics_record_profile_view($pdo, $employee) {
    hsd_employee_cards_analytics_insert_profile_view($pdo, $employee, 'profile_view');
}

function hsd_employee_cards_analytics_record_qr_preview_view($pdo, $employee) {
    if (!($pdo instanceof PDO) || !hsd_employee_cards_analytics_is_employee_trackable($employee)) {
        return;
    }

    $employeeId = (int)$employee['id'];
    $qrCodeId = hsd_employee_cards_analytics_active_qr_code_id($pdo, $employeeId);

    $tracked = hsd_employee_cards_analytics_insert_profile_view($pdo, $employee, 'qr_preview_view', $qrCodeId);
    if ($tracked && $qrCodeId !== null) {
        hsd_employee_cards_analytics_touch_qr_code($pdo, $qrCodeId);
    }
}

function hsd_employee_cards_analytics_record_qr_asset_access($pdo, $employee, $format) {
    $format = strtolower(hsd_employee_cards_analytics_trim($format));
    if (!in_array($format, ['png', 'svg'], true) || !($pdo instanceof PDO) || !hsd_employee_cards_analytics_is_employee_trackable($employee)) {
        return;
    }

    $employeeId = (int)$employee['id'];
    if (!hsd_employee_cards_analytics_mark_once('qr_' . $format . '_access', $employeeId) || hsd_employee_cards_analytics_is_bot()) {
        return;
    }

    $qrCodeId = hsd_employee_cards_analytics_active_qr_code_id($pdo, $employeeId);
    if ($qrCodeId !== null) {
        hsd_employee_cards_analytics_touch_qr_code($pdo, $qrCodeId);
    }
}

function hsd_employee_cards_analytics_record_vcard_download($pdo, $employee) {
    if (!($pdo instanceof PDO) || !hsd_employee_cards_analytics_is_employee_trackable($employee)) {
        return;
    }

    $employeeId = (int)$employee['id'];
    if (!hsd_employee_cards_analytics_mark_once('vcard_download', $employeeId) || hsd_employee_cards_analytics_is_bot()) {
        return;
    }

    try {
        $stmt = $pdo->prepare('
            INSERT INTO website_employee_vcard_downloads
                (employee_id, ip_hash, user_agent, referrer, downloaded_at)
            VALUES
                (?, ?, ?, ?, CURRENT_TIMESTAMP)
        ');
        $stmt->execute([
            $employeeId,
            hsd_employee_cards_analytics_ip_hash(),
            hsd_employee_cards_analytics_user_agent(),
            hsd_employee_cards_analytics_referrer(),
        ]);
    } catch (Throwable $e) {
        error_log('Employee Cards vCard analytics tracking failed: ' . $e->getMessage());
    }
}
