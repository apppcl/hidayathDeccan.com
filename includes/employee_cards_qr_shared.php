<?php

function hsd_employee_qr_site_url() {
    return 'https://hsdeccanllc.com';
}

function hsd_employee_qr_trim($value) {
    return trim((string)$value);
}

function hsd_employee_qr_positive_id($value) {
    $value = hsd_employee_qr_trim($value);

    if ($value === '' || !ctype_digit($value)) {
        return 0;
    }

    $id = (int)$value;

    return $id > 0 ? $id : 0;
}

function hsd_employee_qr_slug_is_valid($slug) {
    $slug = hsd_employee_qr_trim($slug);

    return strlen($slug) >= 3
        && strlen($slug) <= 190
        && (bool)preg_match('/\A[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\z/', $slug);
}

function hsd_employee_qr_canonical_url($slug) {
    $slug = hsd_employee_qr_trim($slug);

    if (!hsd_employee_qr_slug_is_valid($slug)) {
        return '';
    }

    return hsd_employee_qr_site_url() . '/team/' . rawurlencode($slug) . '/';
}

function hsd_employee_qr_profile_path($slug) {
    $slug = hsd_employee_qr_trim($slug);

    if (!hsd_employee_qr_slug_is_valid($slug)) {
        return '';
    }

    return '/team/' . rawurlencode($slug) . '/';
}

function hsd_employee_qr_preview_path($slug, $lang = 'en') {
    $path = hsd_employee_qr_profile_path($slug);
    if ($path === '') {
        return '';
    }

    $url = rtrim($path, '/') . '/qr/';
    $lang = strtolower(hsd_employee_qr_trim($lang));

    return $lang === 'ar' ? $url . '?lang=ar' : $url;
}

function hsd_employee_qr_is_eligible($employee) {
    $slug = hsd_employee_qr_trim($employee['public_slug'] ?? '');

    return hsd_employee_qr_positive_id($employee['id'] ?? 0) > 0
        && (int)($employee['is_public'] ?? 0) === 1
        && strtoupper(hsd_employee_qr_trim($employee['status'] ?? '')) === 'ACTIVE'
        && hsd_employee_qr_trim($employee['published_at'] ?? '') !== ''
        && hsd_employee_qr_slug_is_valid($slug);
}

function hsd_employee_qr_public_state_hash($employee) {
    $state = [
        'is_public' => (int)($employee['is_public'] ?? 0) === 1 ? 1 : 0,
        'status' => strtoupper(hsd_employee_qr_trim($employee['status'] ?? '')),
        'published_at' => hsd_employee_qr_trim($employee['published_at'] ?? ''),
    ];

    return hash('sha256', json_encode($state, JSON_UNESCAPED_SLASHES));
}

function hsd_employee_qr_storage_root() {
    return dirname(__DIR__) . DIRECTORY_SEPARATOR
        . 'uploads' . DIRECTORY_SEPARATOR
        . 'employee-cards' . DIRECTORY_SEPARATOR
        . 'qr';
}

function hsd_employee_qr_protection_contents() {
    return "Options -Indexes\n\n"
        . "<IfModule mod_php.c>\n"
        . "  php_flag engine off\n"
        . "</IfModule>\n\n"
        . "<IfModule mod_mime.c>\n"
        . "  RemoveHandler .php .phtml .php3 .php4 .php5 .php7 .php8 .phar .cgi .pl .py .jsp .asp .aspx .sh .shtml\n"
        . "  RemoveType .php .phtml .php3 .php4 .php5 .php7 .php8 .phar .cgi .pl .py .jsp .asp .aspx .sh .shtml\n"
        . "</IfModule>\n\n"
        . "<FilesMatch \".*\">\n"
        . "  Require all denied\n"
        . "</FilesMatch>\n";
}

function hsd_employee_qr_ensure_root_protection($root) {
    $path = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . '.htaccess';
    $contents = hsd_employee_qr_protection_contents();

    if (is_file($path) && file_get_contents($path) === $contents) {
        return;
    }

    if (@file_put_contents($path, $contents, LOCK_EX) === false) {
        throw new RuntimeException('Unable to protect QR storage.');
    }

    @chmod($path, 0644);
}

function hsd_employee_qr_ensure_directory($employeeId) {
    $employeeId = (int)$employeeId;
    if ($employeeId <= 0) {
        throw new RuntimeException('Invalid employee QR directory id.');
    }

    $root = hsd_employee_qr_storage_root();
    if (!is_dir($root) && !@mkdir($root, 0755, true)) {
        throw new RuntimeException('Employee QR storage root is not writable.');
    }

    $rootReal = realpath($root);
    if ($rootReal === false || !is_dir($rootReal)) {
        throw new RuntimeException('Employee QR storage root cannot be resolved.');
    }

    hsd_employee_qr_ensure_root_protection($rootReal);

    $directory = $rootReal . DIRECTORY_SEPARATOR . $employeeId;
    if (!is_dir($directory) && !@mkdir($directory, 0755, true)) {
        throw new RuntimeException('Employee QR directory is not writable.');
    }

    $directoryReal = realpath($directory);
    $prefix = rtrim($rootReal, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    if ($directoryReal === false || strpos($directoryReal, $prefix) !== 0) {
        throw new RuntimeException('Employee QR directory resolved outside storage root.');
    }

    @chmod($directoryReal, 0755);

    return $directoryReal;
}

function hsd_employee_qr_directory_if_safe($employeeId) {
    $employeeId = (int)$employeeId;
    if ($employeeId <= 0) {
        return '';
    }

    $root = hsd_employee_qr_storage_root();
    $rootReal = realpath($root);
    if ($rootReal === false || !is_dir($rootReal)) {
        return '';
    }

    $directory = $rootReal . DIRECTORY_SEPARATOR . $employeeId;
    $directoryReal = realpath($directory);
    $prefix = rtrim($rootReal, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

    if ($directoryReal === false || strpos($directoryReal, $prefix) !== 0 || !is_dir($directoryReal)) {
        return '';
    }

    return $directoryReal;
}

function hsd_employee_qr_relative_path($employeeId, $filename) {
    $allowed = [
        'qr.png' => true,
        'qr.svg' => true,
        'metadata.json' => true,
    ];

    if (!isset($allowed[$filename])) {
        return '';
    }

    return '/uploads/employee-cards/qr/' . (int)$employeeId . '/' . $filename;
}

function hsd_employee_qr_existing_file($employeeId, $filename) {
    $allowed = [
        'qr.png' => true,
        'qr.svg' => true,
        'metadata.json' => true,
    ];

    if (!isset($allowed[$filename])) {
        return '';
    }

    $directory = hsd_employee_qr_directory_if_safe((int)$employeeId);
    if ($directory === '') {
        return '';
    }

    $path = realpath($directory . DIRECTORY_SEPARATOR . $filename);
    $prefix = rtrim($directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    if ($path === false || strpos($path, $prefix) !== 0 || !is_file($path)) {
        return '';
    }

    return $path;
}

function hsd_employee_qr_temp_path($directory, $prefix, $extension = '.tmp') {
    return rtrim($directory, DIRECTORY_SEPARATOR)
        . DIRECTORY_SEPARATOR
        . '.'
        . preg_replace('/[^A-Za-z0-9_-]/', '', $prefix)
        . '-'
        . bin2hex(random_bytes(16))
        . $extension;
}

function hsd_employee_qr_register_autoloader() {
    static $registered = false;

    if ($registered) {
        return;
    }

    $base = dirname(__DIR__) . DIRECTORY_SEPARATOR
        . 'vendor' . DIRECTORY_SEPARATOR
        . 'globus-studio' . DIRECTORY_SEPARATOR
        . 'phpqrcode' . DIRECTORY_SEPARATOR
        . 'src' . DIRECTORY_SEPARATOR;

    spl_autoload_register(function($class) use ($base) {
        $prefix = 'GlobusStudio\\QRCode\\';
        if (strpos($class, $prefix) !== 0) {
            return;
        }

        $relative = substr($class, strlen($prefix));
        $file = $base . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';

        if (is_file($file)) {
            require_once $file;
        }
    });

    $registered = true;
}

function hsd_employee_qr_generate_temp_outputs($canonicalUrl, $directory) {
    hsd_employee_qr_register_autoloader();

    if (!class_exists('GlobusStudio\\QRCode\\QRCode')) {
        throw new RuntimeException('QR library is unavailable.');
    }

    $qr = new GlobusStudio\QRCode\QRCode(
        $canonicalUrl,
        GlobusStudio\QRCode\ErrorCorrection\ErrorCorrectionLevel::H
    );
    $matrix = $qr->getMatrix();
    $moduleCount = count($matrix);
    if ($moduleCount <= 0) {
        throw new RuntimeException('QR matrix generation failed.');
    }

    $quietZoneModules = 4;
    $modulePixels = max(8, (int)ceil(1000 / ($moduleCount + ($quietZoneModules * 2))));
    $quietZonePixels = $modulePixels * $quietZoneModules;

    $pngRenderer = new GlobusStudio\QRCode\Renderer\PngRenderer([
        'size' => $modulePixels,
        'margin' => $quietZonePixels,
        'foreground' => 0x000000,
        'background' => 0xFFFFFF,
    ]);
    $pngData = $pngRenderer->render($matrix);

    if (strlen($pngData) < 8 || substr($pngData, 0, 8) !== "\x89PNG\r\n\x1A\n") {
        throw new RuntimeException('QR PNG output was invalid.');
    }

    $svgRenderer = new GlobusStudio\QRCode\Renderer\SvgRenderer([
        'size' => 1,
        'margin' => $quietZoneModules,
        'foreground' => '#000000',
        'background' => '#ffffff',
    ]);
    $svgData = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n" . $svgRenderer->render($matrix) . "\n";

    if (!hsd_employee_qr_svg_string_is_safe($svgData)) {
        throw new RuntimeException('QR SVG output was invalid.');
    }

    $pngTemp = hsd_employee_qr_temp_path($directory, 'qr-png', '.tmp');
    $svgTemp = hsd_employee_qr_temp_path($directory, 'qr-svg', '.tmp');

    if (@file_put_contents($pngTemp, $pngData, LOCK_EX) === false) {
        throw new RuntimeException('Unable to write temporary QR PNG.');
    }

    if (@file_put_contents($svgTemp, $svgData, LOCK_EX) === false) {
        @unlink($pngTemp);
        throw new RuntimeException('Unable to write temporary QR SVG.');
    }

    @chmod($pngTemp, 0644);
    @chmod($svgTemp, 0644);

    if (!is_file($pngTemp) || filesize($pngTemp) <= 0 || !is_file($svgTemp) || filesize($svgTemp) <= 0) {
        @unlink($pngTemp);
        @unlink($svgTemp);
        throw new RuntimeException('Temporary QR files were empty.');
    }

    return [
        'png_tmp' => $pngTemp,
        'svg_tmp' => $svgTemp,
        'module_count' => $moduleCount,
        'png_size' => ($moduleCount * $modulePixels) + ($quietZonePixels * 2),
    ];
}

function hsd_employee_qr_metadata($employee, $canonicalUrl, $generation) {
    return [
        'version' => 1,
        'format' => 'hsd_employee_profile_qr',
        'canonical_url' => $canonicalUrl,
        'employee_id' => (int)$employee['id'],
        'public_slug' => hsd_employee_qr_trim($employee['public_slug'] ?? ''),
        'public_state_hash' => hsd_employee_qr_public_state_hash($employee),
        'error_correction' => 'H',
        'module_count' => (int)($generation['module_count'] ?? 0),
        'png_size' => (int)($generation['png_size'] ?? 0),
        'generated_at' => gmdate('c'),
        'files' => [
            'png' => 'qr.png',
            'svg' => 'qr.svg',
        ],
    ];
}

function hsd_employee_qr_write_metadata_temp($directory, $metadata) {
    $json = json_encode($metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if (!is_string($json) || $json === '') {
        throw new RuntimeException('Unable to encode QR metadata.');
    }

    $path = hsd_employee_qr_temp_path($directory, 'qr-metadata', '.tmp');
    if (@file_put_contents($path, $json . "\n", LOCK_EX) === false) {
        throw new RuntimeException('Unable to write QR metadata.');
    }

    @chmod($path, 0644);

    return $path;
}

function hsd_employee_qr_stage_existing_files($directory) {
    $backups = [];
    $token = bin2hex(random_bytes(12));

    foreach (['qr.png', 'qr.svg', 'metadata.json'] as $filename) {
        $path = $directory . DIRECTORY_SEPARATOR . $filename;
        if (!is_file($path)) {
            continue;
        }

        $backup = $directory . DIRECTORY_SEPARATOR . '.' . $filename . '-' . $token . '.bak';
        if (!@rename($path, $backup)) {
            hsd_employee_qr_restore_backups($backups);
            throw new RuntimeException('Unable to stage existing QR files.');
        }

        $backups[$path] = $backup;
    }

    return $backups;
}

function hsd_employee_qr_restore_backups($backups) {
    foreach ((array)$backups as $original => $backup) {
        if (is_file($original)) {
            @unlink($original);
        }

        if (is_file($backup)) {
            @rename($backup, $original);
        }
    }
}

function hsd_employee_qr_discard_backups($backups) {
    foreach ((array)$backups as $backup) {
        if (is_file($backup)) {
            @unlink($backup);
        }
    }
}

function hsd_employee_qr_cleanup_temps($paths) {
    foreach ((array)$paths as $path) {
        if (is_string($path) && $path !== '' && is_file($path)) {
            @unlink($path);
        }
    }
}

function hsd_employee_qr_install_outputs($directory, $generation, $metadataTemp) {
    $finals = [
        'png' => $directory . DIRECTORY_SEPARATOR . 'qr.png',
        'svg' => $directory . DIRECTORY_SEPARATOR . 'qr.svg',
        'metadata' => $directory . DIRECTORY_SEPARATOR . 'metadata.json',
    ];
    $backups = [];

    try {
        $backups = hsd_employee_qr_stage_existing_files($directory);

        if (!@rename($generation['png_tmp'], $finals['png'])) {
            throw new RuntimeException('Unable to install QR PNG.');
        }

        if (!@rename($generation['svg_tmp'], $finals['svg'])) {
            throw new RuntimeException('Unable to install QR SVG.');
        }

        if (!@rename($metadataTemp, $finals['metadata'])) {
            throw new RuntimeException('Unable to install QR metadata.');
        }

        @chmod($finals['png'], 0644);
        @chmod($finals['svg'], 0644);
        @chmod($finals['metadata'], 0644);

        if (!hsd_employee_qr_png_file_is_valid($finals['png']) || !hsd_employee_qr_svg_file_is_safe($finals['svg'])) {
            throw new RuntimeException('Installed QR files failed validation.');
        }

        hsd_employee_qr_discard_backups($backups);

        return $finals;
    } catch (Throwable $e) {
        foreach ($finals as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }

        hsd_employee_qr_restore_backups($backups);
        hsd_employee_qr_cleanup_temps([
            $generation['png_tmp'] ?? '',
            $generation['svg_tmp'] ?? '',
            $metadataTemp,
        ]);

        throw $e;
    }
}

function hsd_employee_qr_record_generation($pdo, $employee, $canonicalUrl, $files, $adminId) {
    if (!($pdo instanceof PDO)) {
        return;
    }

    $employeeId = (int)$employee['id'];
    $pngPath = (string)($files['png'] ?? '');
    $svgPath = (string)($files['svg'] ?? '');
    $checksum = '';

    if ($pngPath !== '' && $svgPath !== '' && is_file($pngPath) && is_file($svgPath)) {
        $checksum = hash('sha256', hash_file('sha256', $pngPath) . ':' . hash_file('sha256', $svgPath));
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            UPDATE website_employee_qr_codes
            SET status = 'INACTIVE', updated_at = CURRENT_TIMESTAMP
            WHERE employee_id = ? AND status = 'ACTIVE'
        ");
        $stmt->execute([$employeeId]);

        $stmt = $pdo->prepare("
            INSERT INTO website_employee_qr_codes
                (employee_id, qr_token, profile_url, short_url, file_path, checksum, status, generated_by, generated_at)
            VALUES
                (?, ?, ?, NULL, ?, ?, 'ACTIVE', ?, CURRENT_TIMESTAMP)
        ");
        $stmt->execute([
            $employeeId,
            bin2hex(random_bytes(32)),
            $canonicalUrl,
            hsd_employee_qr_relative_path($employeeId, 'qr.png'),
            $checksum === '' ? null : $checksum,
            (int)$adminId > 0 ? (int)$adminId : null,
        ]);

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log('Employee QR database record failed: ' . $e->getMessage());
    }
}

function hsd_employee_qr_generate_assets($employee, $adminId = 0, $pdo = null) {
    if (!hsd_employee_qr_is_eligible($employee)) {
        return [
            'ok' => false,
            'message' => 'This employee is not eligible for QR generation.',
        ];
    }

    $employeeId = (int)$employee['id'];
    $canonicalUrl = hsd_employee_qr_canonical_url($employee['public_slug'] ?? '');
    if ($canonicalUrl === '') {
        return [
            'ok' => false,
            'message' => 'This employee profile URL is unavailable.',
        ];
    }

    $generation = null;
    $metadataTemp = '';

    try {
        $directory = hsd_employee_qr_ensure_directory($employeeId);
        $generation = hsd_employee_qr_generate_temp_outputs($canonicalUrl, $directory);
        $metadataTemp = hsd_employee_qr_write_metadata_temp(
            $directory,
            hsd_employee_qr_metadata($employee, $canonicalUrl, $generation)
        );
        $files = hsd_employee_qr_install_outputs($directory, $generation, $metadataTemp);

        hsd_employee_qr_record_generation($pdo, $employee, $canonicalUrl, $files, $adminId);

        return [
            'ok' => true,
            'message' => 'QR code generated successfully.',
            'canonical_url' => $canonicalUrl,
            'files' => $files,
        ];
    } catch (Throwable $e) {
        error_log('Employee QR generation failed for employee ' . $employeeId . ': ' . $e->getMessage());

        hsd_employee_qr_cleanup_temps([
            is_array($generation) ? ($generation['png_tmp'] ?? '') : '',
            is_array($generation) ? ($generation['svg_tmp'] ?? '') : '',
            $metadataTemp,
        ]);

        return [
            'ok' => false,
            'message' => 'Unable to generate the QR code right now. Please try again.',
        ];
    }
}

function hsd_employee_qr_png_file_is_valid($path) {
    if (!is_file($path) || filesize($path) <= 0) {
        return false;
    }

    $handle = @fopen($path, 'rb');
    if (!$handle) {
        return false;
    }

    $signature = fread($handle, 8);
    fclose($handle);

    return $signature === "\x89PNG\r\n\x1A\n";
}

function hsd_employee_qr_svg_string_is_safe($svg) {
    if (!is_string($svg) || $svg === '' || strlen($svg) > 1024 * 1024) {
        return false;
    }

    if (stripos($svg, '<script') !== false || stripos($svg, 'onload=') !== false || stripos($svg, 'javascript:') !== false) {
        return false;
    }

    return (bool)preg_match('/<svg\b[^>]*xmlns="http:\/\/www\.w3\.org\/2000\/svg"/i', $svg);
}

function hsd_employee_qr_svg_file_is_safe($path) {
    if (!is_file($path) || filesize($path) <= 0 || filesize($path) > 1024 * 1024) {
        return false;
    }

    $svg = @file_get_contents($path);

    return hsd_employee_qr_svg_string_is_safe($svg);
}

function hsd_employee_qr_load_metadata($employeeId) {
    $path = hsd_employee_qr_existing_file((int)$employeeId, 'metadata.json');
    if ($path === '' || filesize($path) <= 0 || filesize($path) > 32768) {
        return null;
    }

    $raw = @file_get_contents($path);
    if (!is_string($raw) || $raw === '') {
        return null;
    }

    $metadata = json_decode($raw, true);

    return is_array($metadata) ? $metadata : null;
}

function hsd_employee_qr_metadata_matches($employee, $metadata) {
    if (!is_array($metadata)) {
        return false;
    }

    $employeeId = (int)($employee['id'] ?? 0);
    $slug = hsd_employee_qr_trim($employee['public_slug'] ?? '');
    $canonicalUrl = hsd_employee_qr_canonical_url($slug);

    return (int)($metadata['version'] ?? 0) === 1
        && hsd_employee_qr_trim($metadata['format'] ?? '') === 'hsd_employee_profile_qr'
        && (int)($metadata['employee_id'] ?? 0) === $employeeId
        && hsd_employee_qr_trim($metadata['public_slug'] ?? '') === $slug
        && hsd_employee_qr_trim($metadata['canonical_url'] ?? '') === $canonicalUrl
        && hsd_employee_qr_trim($metadata['public_state_hash'] ?? '') === hsd_employee_qr_public_state_hash($employee)
        && hsd_employee_qr_trim($metadata['error_correction'] ?? '') === 'H';
}

function hsd_employee_qr_status($employee) {
    if (!hsd_employee_qr_is_eligible($employee)) {
        return [
            'code' => 'INELIGIBLE',
            'label' => 'Ineligible',
            'class' => 'ineligible',
        ];
    }

    $employeeId = (int)$employee['id'];
    $png = hsd_employee_qr_existing_file($employeeId, 'qr.png');
    $svg = hsd_employee_qr_existing_file($employeeId, 'qr.svg');
    $metadataPath = hsd_employee_qr_existing_file($employeeId, 'metadata.json');

    if ($png === '' && $svg === '' && $metadataPath === '') {
        return [
            'code' => 'NOT_GENERATED',
            'label' => 'Not Generated',
            'class' => 'not-generated',
        ];
    }

    if ($png === '' || $svg === '' || $metadataPath === '') {
        return [
            'code' => 'OUTDATED',
            'label' => 'Outdated',
            'class' => 'outdated',
        ];
    }

    if (!hsd_employee_qr_png_file_is_valid($png) || !hsd_employee_qr_svg_file_is_safe($svg)) {
        return [
            'code' => 'OUTDATED',
            'label' => 'Outdated',
            'class' => 'outdated',
        ];
    }

    if (!hsd_employee_qr_metadata_matches($employee, hsd_employee_qr_load_metadata($employeeId))) {
        return [
            'code' => 'OUTDATED',
            'label' => 'Outdated',
            'class' => 'outdated',
        ];
    }

    return [
        'code' => 'READY',
        'label' => 'Ready',
        'class' => 'ready',
    ];
}

function hsd_employee_qr_is_ready($employee) {
    $status = hsd_employee_qr_status($employee);

    return ($status['code'] ?? '') === 'READY';
}

function hsd_employee_qr_public_file($employee, $format) {
    $format = strtolower(hsd_employee_qr_trim($format));
    if (!in_array($format, ['png', 'svg'], true) || !hsd_employee_qr_is_ready($employee)) {
        return '';
    }

    return hsd_employee_qr_existing_file((int)$employee['id'], 'qr.' . $format);
}

function hsd_employee_qr_download_filename($slug, $format) {
    $slug = strtolower(hsd_employee_qr_trim($slug));
    $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
    $slug = trim((string)$slug, '-');

    if ($slug === '') {
        $slug = 'employee';
    }

    $format = strtolower($format) === 'svg' ? 'svg' : 'png';

    return $slug . '-qr.' . $format;
}

function hsd_employee_qr_content_disposition($filename, $download = false) {
    $filename = str_replace(['\\', '/', '"', "\r", "\n"], '', (string)$filename);
    if ($filename === '') {
        $filename = 'employee-qr.png';
    }

    return ($download ? 'attachment' : 'inline') . '; filename="' . $filename . '"';
}
