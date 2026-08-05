<?php
require_once __DIR__ . '/employee_cards_analytics_shared.php';

function hsd_employee_vcard_site_url() {
    return 'https://hsdeccanllc.com';
}

function hsd_employee_vcard_trim($value) {
    return trim((string)$value);
}

function hsd_employee_vcard_utf8($value) {
    $value = str_replace("\0", '', (string)$value);

    if (function_exists('mb_check_encoding') && !mb_check_encoding($value, 'UTF-8')) {
        return function_exists('iconv') ? (string)@iconv('UTF-8', 'UTF-8//IGNORE', $value) : '';
    }

    if (!preg_match('//u', $value)) {
        return function_exists('iconv') ? (string)@iconv('UTF-8', 'UTF-8//IGNORE', $value) : '';
    }

    return $value;
}

function hsd_employee_vcard_language($lang) {
    $lang = strtolower(hsd_employee_vcard_trim($lang));

    return in_array($lang, ['en', 'ar'], true) ? $lang : 'en';
}

function hsd_employee_vcard_positive_id($value) {
    $value = hsd_employee_vcard_trim($value);

    if ($value === '' || !ctype_digit($value)) {
        return 0;
    }

    $id = (int)$value;

    return $id > 0 ? $id : 0;
}

function hsd_employee_vcard_slug_is_valid($slug) {
    $slug = hsd_employee_vcard_trim($slug);

    return strlen($slug) >= 3
        && strlen($slug) <= 190
        && (bool)preg_match('/\A[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\z/', $slug);
}

function hsd_employee_vcard_is_eligible($employee) {
    $slug = hsd_employee_vcard_trim($employee['public_slug'] ?? '');

    return hsd_employee_vcard_positive_id($employee['id'] ?? 0) > 0
        && (int)($employee['is_public'] ?? 0) === 1
        && strtoupper(hsd_employee_vcard_trim($employee['status'] ?? '')) === 'ACTIVE'
        && hsd_employee_vcard_trim($employee['published_at'] ?? '') !== ''
        && hsd_employee_vcard_slug_is_valid($slug);
}

function hsd_employee_vcard_profile_url($employee, $siteUrl = '') {
    $slug = hsd_employee_vcard_trim($employee['public_slug'] ?? '');
    if (!hsd_employee_vcard_slug_is_valid($slug)) {
        return '';
    }

    $siteUrl = hsd_employee_vcard_trim($siteUrl) !== '' ? hsd_employee_vcard_trim($siteUrl) : hsd_employee_vcard_site_url();

    return rtrim($siteUrl, '/') . '/team/' . rawurlencode($slug) . '/';
}

function hsd_employee_vcard_profile_path($slug) {
    $slug = hsd_employee_vcard_trim($slug);

    if (!hsd_employee_vcard_slug_is_valid($slug)) {
        return '';
    }

    return '/team/' . rawurlencode($slug) . '/';
}

function hsd_employee_vcard_download_path($slug, $lang = 'en') {
    $path = hsd_employee_vcard_profile_path($slug);
    if ($path === '') {
        return '';
    }

    $url = rtrim($path, '/') . '/contact.vcf';

    return hsd_employee_vcard_language($lang) === 'ar' ? $url . '?lang=ar' : $url;
}

function hsd_employee_vcard_local_value($employee, $base, $lang) {
    $english = hsd_employee_vcard_trim($employee[$base . '_en'] ?? '');
    $arabic = hsd_employee_vcard_trim($employee[$base . '_ar'] ?? '');

    if (hsd_employee_vcard_language($lang) === 'ar' && $arabic !== '') {
        return $arabic;
    }

    return $english !== '' ? $english : $arabic;
}

function hsd_employee_vcard_display_name($employee, $lang) {
    $localized = hsd_employee_vcard_local_value($employee, 'display_name', $lang);
    if ($localized !== '') {
        return $localized;
    }

    $parts = array_filter([
        hsd_employee_vcard_trim($employee['first_name_en'] ?? ''),
        hsd_employee_vcard_trim($employee['middle_name_en'] ?? ''),
        hsd_employee_vcard_trim($employee['last_name_en'] ?? ''),
    ], function($value) {
        return $value !== '';
    });

    return !empty($parts) ? implode(' ', $parts) : 'HsDeccan LLC Team Member';
}

function hsd_employee_vcard_english_name_components($employee) {
    $given = hsd_employee_vcard_trim($employee['first_name_en'] ?? '');
    $additional = hsd_employee_vcard_trim($employee['middle_name_en'] ?? '');
    $family = hsd_employee_vcard_trim($employee['last_name_en'] ?? '');

    if ($given === '' && $additional === '' && $family === '') {
        $displayName = hsd_employee_vcard_trim($employee['display_name_en'] ?? '');
        if ($displayName !== '') {
            $parts = preg_split('/\s+/', $displayName);
            $given = hsd_employee_vcard_trim($parts[0] ?? '');
            if (count($parts) > 1) {
                $family = hsd_employee_vcard_trim($parts[count($parts) - 1]);
                $middle = array_slice($parts, 1, -1);
                $additional = implode(' ', array_filter($middle, function($value) {
                    return hsd_employee_vcard_trim($value) !== '';
                }));
            }
        }
    }

    return [
        'family' => $family,
        'given' => $given,
        'additional' => $additional,
    ];
}

function hsd_employee_vcard_normalize_newlines($value) {
    $value = hsd_employee_vcard_utf8($value);
    $value = str_replace(["\r\n", "\r"], "\n", $value);

    return trim($value);
}

function hsd_employee_vcard_escape_text($value) {
    $value = hsd_employee_vcard_normalize_newlines($value);
    $value = str_replace('\\', '\\\\', $value);
    $value = str_replace(';', '\\;', $value);
    $value = str_replace(',', '\\,', $value);
    $value = str_replace("\n", '\\n', $value);

    return $value;
}

function hsd_employee_vcard_clean_unescaped_value($value) {
    $value = hsd_employee_vcard_utf8($value);
    $value = str_replace(["\r", "\n"], '', $value);

    return trim($value);
}

function hsd_employee_vcard_param_token($value) {
    $value = preg_replace('/[^A-Za-z0-9_-]+/', '', (string)$value);

    return $value === '' ? '' : $value;
}

function hsd_employee_vcard_format_params($params) {
    $formatted = '';

    foreach ((array)$params as $name => $value) {
        if (is_int($name)) {
            $token = hsd_employee_vcard_param_token($value);
            if ($token !== '') {
                $formatted .= ';' . $token;
            }
            continue;
        }

        $name = strtoupper(hsd_employee_vcard_param_token($name));
        if ($name === '') {
            continue;
        }

        $values = is_array($value) ? $value : [$value];
        $tokens = [];
        foreach ($values as $item) {
            $token = hsd_employee_vcard_param_token($item);
            if ($token !== '') {
                $tokens[] = $token;
            }
        }

        if (!empty($tokens)) {
            $formatted .= ';' . $name . '=' . implode(',', $tokens);
        }
    }

    return $formatted;
}

function hsd_employee_vcard_add_property(&$lines, $name, $params, $value, $escape = true, $structured = false) {
    $name = strtoupper((string)$name);
    if (!preg_match('/\A[A-Z0-9-]+(?:\.[A-Z0-9-]+)?\z/', $name)) {
        return;
    }

    $values = $structured ? (array)$value : [$value];
    $hasValue = false;
    $parts = [];

    foreach ($values as $item) {
        $item = $escape ? hsd_employee_vcard_escape_text($item) : hsd_employee_vcard_clean_unescaped_value($item);
        if ($item !== '') {
            $hasValue = true;
        }
        $parts[] = $item;
    }

    if (!$hasValue) {
        return;
    }

    $lines[] = $name . hsd_employee_vcard_format_params($params) . ':' . ($structured ? implode(';', $parts) : $parts[0]);
}

function hsd_employee_vcard_fold_line($line) {
    $line = hsd_employee_vcard_utf8($line);
    if (strlen($line) <= 75) {
        return [$line];
    }

    $chars = preg_split('//u', $line, -1, PREG_SPLIT_NO_EMPTY);
    if (!is_array($chars)) {
        $chars = str_split($line);
    }

    $chunks = [];
    $current = '';
    $limit = 75;

    foreach ($chars as $char) {
        $charLength = strlen($char);
        if ($current !== '' && strlen($current) + $charLength > $limit) {
            $chunks[] = $current;
            $current = '';
            $limit = 74;
        }

        $current .= $char;
    }

    if ($current !== '') {
        $chunks[] = $current;
    }

    foreach ($chunks as $index => $chunk) {
        if ($index > 0) {
            $chunks[$index] = ' ' . $chunk;
        }
    }

    return $chunks;
}

function hsd_employee_vcard_render_lines($lines) {
    $folded = [];

    foreach ($lines as $line) {
        foreach (hsd_employee_vcard_fold_line($line) as $foldedLine) {
            $folded[] = $foldedLine;
        }
    }

    return implode("\r\n", $folded) . "\r\n";
}

function hsd_employee_vcard_phone($value, $minDigits = 7) {
    $value = hsd_employee_vcard_trim(str_replace(["\r", "\n"], '', (string)$value));
    if ($value === '') {
        return '';
    }

    $hasPlus = substr($value, 0, 1) === '+';
    $digits = preg_replace('/\D+/', '', $value);
    if ($digits === '' || strlen($digits) < $minDigits) {
        return '';
    }

    return ($hasPlus ? '+' : '') . $digits;
}

function hsd_employee_vcard_extension($value) {
    $value = preg_replace('/[^0-9#*]+/', '', (string)$value);

    return $value === '' ? '' : $value;
}

function hsd_employee_vcard_valid_url($value) {
    $value = hsd_employee_vcard_clean_unescaped_value($value);
    if ($value === '' || !filter_var($value, FILTER_VALIDATE_URL)) {
        return '';
    }

    $scheme = strtolower((string)parse_url($value, PHP_URL_SCHEME));

    return in_array($scheme, ['http', 'https'], true) ? $value : '';
}

function hsd_employee_vcard_email($value) {
    $value = hsd_employee_vcard_clean_unescaped_value($value);

    return filter_var($value, FILTER_VALIDATE_EMAIL) ? $value : '';
}

function hsd_employee_vcard_photo_path_matches($employee) {
    $employeeId = hsd_employee_vcard_positive_id($employee['id'] ?? 0);
    if ($employeeId <= 0) {
        return false;
    }

    $path = str_replace('\\', '/', hsd_employee_vcard_trim($employee['photo_path'] ?? ''));
    if ($path === '') {
        return false;
    }

    $path = $path[0] === '/' ? $path : '/' . $path;

    return $path === '/uploads/employee-cards/employees/' . $employeeId . '/profile.webp';
}

function hsd_employee_vcard_photo_storage_root() {
    return dirname(__DIR__) . DIRECTORY_SEPARATOR
        . 'uploads' . DIRECTORY_SEPARATOR
        . 'employee-cards' . DIRECTORY_SEPARATOR
        . 'employees';
}

function hsd_employee_vcard_photo_log($employee, $message) {
    $employeeId = hsd_employee_vcard_positive_id($employee['id'] ?? 0);
    $prefix = $employeeId > 0
        ? 'Employee vCard embedded photo failed for employee ' . $employeeId . ': '
        : 'Employee vCard embedded photo failed: ';

    error_log($prefix . $message);
}

function hsd_employee_vcard_photo_file($employee) {
    $employeeId = hsd_employee_vcard_positive_id($employee['id'] ?? 0);
    if ($employeeId <= 0 || !hsd_employee_vcard_photo_path_matches($employee)) {
        return '';
    }

    $rootReal = realpath(hsd_employee_vcard_photo_storage_root());
    if ($rootReal === false || !is_dir($rootReal)) {
        hsd_employee_vcard_photo_log($employee, 'Employee photo storage root is unavailable.');
        return '';
    }

    $directoryReal = realpath($rootReal . DIRECTORY_SEPARATOR . $employeeId);
    $rootPrefix = rtrim($rootReal, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    if ($directoryReal === false || strpos($directoryReal, $rootPrefix) !== 0 || !is_dir($directoryReal)) {
        hsd_employee_vcard_photo_log($employee, 'Employee photo directory is unavailable or outside storage root.');
        return '';
    }

    $fileReal = realpath($directoryReal . DIRECTORY_SEPARATOR . 'profile.webp');
    $directoryPrefix = rtrim($directoryReal, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    if (
        $fileReal === false
        || strpos($fileReal, $directoryPrefix) !== 0
        || !is_file($fileReal)
        || basename($fileReal) !== 'profile.webp'
        || strtolower((string)pathinfo($fileReal, PATHINFO_EXTENSION)) !== 'webp'
    ) {
        hsd_employee_vcard_photo_log($employee, 'Stored profile photo is missing or invalid.');
        return '';
    }

    return $fileReal;
}

function hsd_employee_vcard_photo_url($employee, $siteUrl = '') {
    if (!hsd_employee_vcard_photo_path_matches($employee)) {
        return '';
    }

    $profileUrl = hsd_employee_vcard_profile_url($employee, $siteUrl);
    if ($profileUrl === '') {
        return '';
    }

    return rtrim($profileUrl, '/') . '/photo.webp';
}

function hsd_employee_vcard_is_gd_image($image) {
    return is_resource($image)
        || (class_exists('GdImage', false) && $image instanceof GdImage);
}

function hsd_employee_vcard_load_photo_image($employee, $file) {
    if (!function_exists('imagecreatefromwebp') && !function_exists('imagecreatefromstring')) {
        hsd_employee_vcard_photo_log($employee, 'GD WebP decoding is unavailable.');
        return null;
    }

    $size = @filesize($file);
    if ($size === false || $size <= 0) {
        hsd_employee_vcard_photo_log($employee, 'Stored profile photo could not be read.');
        return null;
    }

    $image = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file) : false;
    if (!hsd_employee_vcard_is_gd_image($image) && function_exists('imagecreatefromstring')) {
        $contents = @file_get_contents($file);
        if (!is_string($contents) || $contents === '') {
            hsd_employee_vcard_photo_log($employee, 'Stored profile photo could not be loaded from disk.');
            return null;
        }

        $image = @imagecreatefromstring($contents);
    }

    if (!hsd_employee_vcard_is_gd_image($image)) {
        hsd_employee_vcard_photo_log($employee, 'Stored WebP profile photo could not be decoded.');
        return null;
    }

    return $image;
}

function hsd_employee_vcard_image_bytes_are_valid($bytes, $type) {
    if (!is_string($bytes) || $bytes === '') {
        return false;
    }

    $type = strtoupper((string)$type);
    if ($type === 'JPEG' && substr($bytes, 0, 2) !== "\xFF\xD8") {
        return false;
    }

    if ($type === 'PNG' && substr($bytes, 0, 8) !== "\x89PNG\r\n\x1A\n") {
        return false;
    }

    if (function_exists('getimagesizefromstring')) {
        $info = @getimagesizefromstring($bytes);
        if (!is_array($info)) {
            return false;
        }

        $mime = strtolower((string)($info['mime'] ?? ''));
        if ($type === 'JPEG' && $mime !== 'image/jpeg') {
            return false;
        }

        if ($type === 'PNG' && $mime !== 'image/png') {
            return false;
        }
    }

    return true;
}

function hsd_employee_vcard_image_to_jpeg_bytes($image) {
    if (!function_exists('imagejpeg') || !hsd_employee_vcard_is_gd_image($image)) {
        return '';
    }

    $width = @imagesx($image);
    $height = @imagesy($image);
    if ($width <= 0 || $height <= 0 || !function_exists('imagecreatetruecolor')) {
        return '';
    }

    $canvas = @imagecreatetruecolor($width, $height);
    if (!hsd_employee_vcard_is_gd_image($canvas)) {
        return '';
    }

    $white = @imagecolorallocate($canvas, 255, 255, 255);
    if ($white !== false) {
        @imagefilledrectangle($canvas, 0, 0, $width, $height, $white);
    }
    @imagecopy($canvas, $image, 0, 0, 0, 0, $width, $height);

    ob_start();
    $ok = @imagejpeg($canvas, null, 88);
    $bytes = ob_get_clean();
    imagedestroy($canvas);

    return $ok && hsd_employee_vcard_image_bytes_are_valid($bytes, 'JPEG') ? $bytes : '';
}

function hsd_employee_vcard_image_to_png_bytes($image) {
    if (!function_exists('imagepng') || !hsd_employee_vcard_is_gd_image($image)) {
        return '';
    }

    ob_start();
    $ok = @imagepng($image, null, 6);
    $bytes = ob_get_clean();

    return $ok && hsd_employee_vcard_image_bytes_are_valid($bytes, 'PNG') ? $bytes : '';
}

function hsd_employee_vcard_embedded_photo($employee) {
    $file = hsd_employee_vcard_photo_file($employee);
    if ($file === '') {
        return null;
    }

    $image = hsd_employee_vcard_load_photo_image($employee, $file);
    if (!hsd_employee_vcard_is_gd_image($image)) {
        return null;
    }

    $type = 'JPEG';
    $bytes = hsd_employee_vcard_image_to_jpeg_bytes($image);
    if ($bytes === '') {
        $type = 'PNG';
        $bytes = hsd_employee_vcard_image_to_png_bytes($image);
    }

    imagedestroy($image);

    if ($bytes === '') {
        hsd_employee_vcard_photo_log($employee, 'Stored profile photo could not be converted to JPEG or PNG.');
        return null;
    }

    return [
        'type' => $type,
        'base64' => base64_encode($bytes),
    ];
}

function hsd_employee_vcard_filename($employee, $lang = 'en') {
    $slug = strtolower(hsd_employee_vcard_trim($employee['public_slug'] ?? ''));
    $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
    $slug = trim((string)$slug, '-');

    if ($slug === '') {
        $slug = 'employee';
    }

    if (hsd_employee_vcard_language($lang) === 'ar') {
        $slug .= '-ar';
    }

    return $slug . '.vcf';
}

function hsd_employee_vcard_content_disposition($filename) {
    $filename = str_replace(['\\', '/', '"', "\r", "\n"], '', (string)$filename);
    if ($filename === '') {
        $filename = 'employee.vcf';
    }

    return 'attachment; filename="' . $filename . '"';
}

function hsd_employee_vcard_rev($value) {
    $value = hsd_employee_vcard_trim($value);
    if ($value === '') {
        return '';
    }

    $timestamp = strtotime($value);
    if ($timestamp === false || $timestamp <= 0) {
        return '';
    }

    return gmdate('Ymd\THis\Z', $timestamp);
}

function hsd_employee_vcard_same_phone($left, $right) {
    $left = preg_replace('/\D+/', '', (string)$left);
    $right = preg_replace('/\D+/', '', (string)$right);

    return $left !== '' && $left === $right;
}

function hsd_employee_vcard_add_url_once(&$lines, &$seenUrls, $type, $url) {
    $url = hsd_employee_vcard_valid_url($url);
    if ($url === '') {
        return;
    }

    $key = strtolower($url);
    if (isset($seenUrls[$key])) {
        return;
    }

    $seenUrls[$key] = true;
    hsd_employee_vcard_add_property($lines, 'URL', ['TYPE' => $type], $url, false);
}

function hsd_employee_vcard_build($employee, $lang = 'en', $siteUrl = '') {
    if (!hsd_employee_vcard_is_eligible($employee)) {
        return '';
    }

    $lang = hsd_employee_vcard_language($lang);
    $siteUrl = hsd_employee_vcard_trim($siteUrl) !== '' ? hsd_employee_vcard_trim($siteUrl) : hsd_employee_vcard_site_url();
    $displayName = hsd_employee_vcard_display_name($employee, $lang);
    $englishName = hsd_employee_vcard_display_name($employee, 'en');
    $arabicName = hsd_employee_vcard_trim($employee['display_name_ar'] ?? '');
    $nameParts = hsd_employee_vcard_english_name_components($employee);
    $department = hsd_employee_vcard_local_value($employee, 'department_name', $lang);
    $designation = hsd_employee_vcard_local_value($employee, 'designation_name', $lang);
    $branch = hsd_employee_vcard_local_value($employee, 'branch_name', $lang);
    $address = hsd_employee_vcard_local_value($employee, 'office_address', $lang);
    $profileUrl = hsd_employee_vcard_profile_url($employee, $siteUrl);
    $photoUrl = hsd_employee_vcard_photo_url($employee, $siteUrl);
    $embeddedPhoto = hsd_employee_vcard_embedded_photo($employee);
    $seenUrls = [];
    $lines = [
        'BEGIN:VCARD',
        'VERSION:3.0',
        'PRODID:-//HsDeccan LLC//Employee Cards//EN',
    ];

    hsd_employee_vcard_add_property($lines, 'FN', [], $displayName);
    hsd_employee_vcard_add_property($lines, 'N', [], [
        $nameParts['family'],
        $nameParts['given'] !== '' ? $nameParts['given'] : $englishName,
        $nameParts['additional'],
        '',
        '',
    ], true, true);

    if ($arabicName !== '' && $arabicName !== $displayName) {
        hsd_employee_vcard_add_property($lines, 'X-ALT-DISPLAY-NAME', ['LANGUAGE' => 'ar'], $arabicName);
    } elseif ($lang === 'ar' && $englishName !== '' && $englishName !== $displayName) {
        hsd_employee_vcard_add_property($lines, 'X-ALT-DISPLAY-NAME', ['LANGUAGE' => 'en'], $englishName);
    }

    if ($branch !== '') {
        hsd_employee_vcard_add_property($lines, 'ORG', [], ['HsDeccan LLC', $branch], true, true);
    } else {
        hsd_employee_vcard_add_property($lines, 'ORG', [], 'HsDeccan LLC');
    }

    hsd_employee_vcard_add_property($lines, 'TITLE', [], $designation);
    hsd_employee_vcard_add_property($lines, 'ROLE', [], $department);

    $email = hsd_employee_vcard_email($employee['work_email'] ?? '');
    if ($email !== '') {
        hsd_employee_vcard_add_property($lines, 'EMAIL', ['TYPE' => ['INTERNET', 'WORK']], $email, false);
    }

    $mobile = hsd_employee_vcard_phone($employee['mobile'] ?? '');
    if ($mobile !== '') {
        hsd_employee_vcard_add_property($lines, 'TEL', ['TYPE' => ['CELL', 'VOICE']], $mobile, false);
    }

    $officePhone = hsd_employee_vcard_phone($employee['office_phone'] ?? '');
    if ($officePhone !== '') {
        hsd_employee_vcard_add_property($lines, 'TEL', ['TYPE' => ['WORK', 'VOICE']], $officePhone, false);
    }

    $extension = hsd_employee_vcard_extension($employee['extension_number'] ?? '');
    if ($extension !== '') {
        hsd_employee_vcard_add_property($lines, 'X-HSDECCAN-EXTENSION', [], $extension, false);
    }

    $whatsapp = hsd_employee_vcard_phone($employee['whatsapp_number'] ?? '');
    if ($whatsapp !== '' && !hsd_employee_vcard_same_phone($whatsapp, $mobile)) {
        hsd_employee_vcard_add_property($lines, 'TEL', ['TYPE' => ['CELL', 'VOICE', 'WHATSAPP']], $whatsapp, false);
    }

    if ($address !== '') {
        hsd_employee_vcard_add_property($lines, 'ADR', ['TYPE' => 'WORK'], ['', '', $address, '', '', '', ''], true, true);
    }

    hsd_employee_vcard_add_url_once($lines, $seenUrls, 'WORK', $employee['website_url'] ?? '');
    hsd_employee_vcard_add_url_once($lines, $seenUrls, 'PROFILE', $profileUrl);
    hsd_employee_vcard_add_url_once($lines, $seenUrls, 'LinkedIn', $employee['linkedin_url'] ?? '');
    hsd_employee_vcard_add_url_once($lines, $seenUrls, 'Facebook', $employee['facebook_url'] ?? '');
    hsd_employee_vcard_add_url_once($lines, $seenUrls, 'Instagram', $employee['instagram_url'] ?? '');
    hsd_employee_vcard_add_url_once($lines, $seenUrls, 'X', $employee['x_url'] ?? '');

    if (is_array($embeddedPhoto) && ($embeddedPhoto['base64'] ?? '') !== '') {
        hsd_employee_vcard_add_property($lines, 'PHOTO', [
            'ENCODING' => 'b',
            'TYPE' => $embeddedPhoto['type'] ?? 'JPEG',
        ], $embeddedPhoto['base64'], false);
    } elseif ($photoUrl !== '') {
        hsd_employee_vcard_add_property($lines, 'PHOTO', ['VALUE' => 'URI'], $photoUrl, false);
    }

    $rev = hsd_employee_vcard_rev($employee['updated_at'] ?? '');
    if ($rev !== '') {
        hsd_employee_vcard_add_property($lines, 'REV', [], $rev, false);
    }

    $lines[] = 'END:VCARD';

    return hsd_employee_vcard_render_lines($lines);
}

function hsd_employee_vcard_download_response($employee, $lang = 'en', $siteUrl = '') {
    $lang = hsd_employee_vcard_language($lang);
    $content = hsd_employee_vcard_build($employee, $lang, $siteUrl);
    if ($content === '') {
        return null;
    }

    return [
        'content' => $content,
        'filename' => hsd_employee_vcard_filename($employee, $lang),
        'content_type' => 'text/vcard; charset=UTF-8',
    ];
}

function hsd_employee_vcard_send_download($response, $cacheControl = 'private, no-store, max-age=0') {
    $content = (string)($response['content'] ?? '');
    $filename = (string)($response['filename'] ?? 'employee.vcf');
    if ($content === '') {
        return false;
    }

    header('Content-Type: ' . (($response['content_type'] ?? '') !== '' ? $response['content_type'] : 'text/vcard; charset=UTF-8'));
    header('Content-Disposition: ' . hsd_employee_vcard_content_disposition($filename));
    header('Cache-Control: ' . $cacheControl);
    header('X-Content-Type-Options: nosniff');
    header('Content-Length: ' . strlen($content));
    echo $content;

    return true;
}

function hsd_employee_vcard_record_download($pdo, $employee) {
    hsd_employee_cards_analytics_record_vcard_download($pdo, $employee);
}
