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
    $ip = trim((string)($_SERVER['REMOTE_ADDR'] ?? ''));

    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '';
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

function hsd_employee_cards_analytics_language_code($value) {
    if (!is_string($value)) {
        return null;
    }

    $language = strtolower(hsd_employee_cards_analytics_trim($value));

    return in_array($language, ['en', 'ar'], true) ? $language : null;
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

function hsd_employee_cards_analytics_insert_profile_view($pdo, $employee, $event, $languageCode = null) {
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
                (employee_id, qr_code_id, event_type, language_code, ip_hash, session_hash, user_agent, referrer, country_code, city, device_type, browser_name, operating_system, viewed_at)
            VALUES
                (?, NULL, \'PROFILE_VIEW\', ?, ?, ?, ?, ?, NULL, NULL, ?, ?, ?, CURRENT_TIMESTAMP)
        ');
        $stmt->execute([
            $employeeId,
            hsd_employee_cards_analytics_language_code($languageCode),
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

function hsd_employee_cards_analytics_record_profile_view($pdo, $employee, $languageCode = null) {
    hsd_employee_cards_analytics_insert_profile_view(
        $pdo,
        $employee,
        'profile_view',
        $languageCode
    );
}

function hsd_employee_cards_analytics_record_qr_scan($pdo, $qrRecord, $languageCode = null) {
    if (!($pdo instanceof PDO) || !is_array($qrRecord) || !hsd_employee_cards_analytics_is_employee_trackable($qrRecord)) {
        return false;
    }

    $employeeId = hsd_employee_cards_analytics_positive_id($qrRecord['id'] ?? 0);
    $qrCodeId = hsd_employee_cards_analytics_positive_id($qrRecord['qr_code_id'] ?? 0);
    if ($employeeId <= 0 || $qrCodeId <= 0 || !hsd_employee_cards_analytics_mark_once('qr_scan', $employeeId)) {
        return false;
    }

    try {
        $pdo->beginTransaction();

        $lock = $pdo->prepare("
            SELECT id
            FROM website_employee_qr_codes
            WHERE id = ?
              AND employee_id = ?
              AND status = 'ACTIVE'
            LIMIT 1
            FOR UPDATE
        ");
        $lock->execute([$qrCodeId, $employeeId]);

        if ((int)($lock->fetchColumn() ?: 0) !== $qrCodeId) {
            $pdo->rollBack();
            return false;
        }

        $event = $pdo->prepare("
            INSERT INTO website_employee_profile_views
                (employee_id, qr_code_id, event_type, language_code, ip_hash, session_hash, user_agent, referrer, country_code, city, device_type, browser_name, operating_system, viewed_at)
            VALUES
                (?, ?, 'QR_SCAN', ?, ?, ?, ?, ?, NULL, NULL, ?, ?, ?, CURRENT_TIMESTAMP)
        ");
        $event->execute([
            $employeeId,
            $qrCodeId,
            hsd_employee_cards_analytics_language_code($languageCode),
            hsd_employee_cards_analytics_ip_hash(),
            hsd_employee_cards_analytics_session_hash(),
            hsd_employee_cards_analytics_user_agent(),
            hsd_employee_cards_analytics_referrer(),
            hsd_employee_cards_analytics_device_type(),
            hsd_employee_cards_analytics_browser_name(),
            hsd_employee_cards_analytics_operating_system(),
        ]);

        $aggregate = $pdo->prepare("
            UPDATE website_employee_qr_codes
            SET scan_count = scan_count + 1,
                last_scanned_at = CURRENT_TIMESTAMP,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
              AND employee_id = ?
              AND status = 'ACTIVE'
        ");
        $aggregate->execute([$qrCodeId, $employeeId]);

        if ($aggregate->rowCount() !== 1) {
            throw new RuntimeException('The active QR record changed during scan tracking.');
        }

        $pdo->commit();
        return true;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log('Employee Cards QR scan tracking failed: ' . $exception->getMessage());
        return false;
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
