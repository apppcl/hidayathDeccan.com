<?php
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/employee_cards_analytics_shared.php';
require_once __DIR__ . '/../includes/employee_cards_qr_shared.php';
require_once __DIR__ . '/../includes/employee_cards_vcard_shared.php';

$siteUrl = 'https://hidayathdeccan.com';

function hsd_team_e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function hsd_team_render_header($pageTitle, $pageDescription, $currentPage, $languageCode, $options = []) {
    $canonicalUrl = (string)($options['canonical_url'] ?? '');
    $robots = (string)($options['robots'] ?? 'index, follow');
    $ogType = (string)($options['og_type'] ?? 'profile');
    $ogImage = (string)($options['og_image'] ?? '');
    $twitterCard = (string)($options['twitter_card'] ?? 'summary_large_image');
    $bodyClass = (string)($options['body_class'] ?? 'employee-profile-page');
    $alternates = is_array($options['alternates'] ?? null) ? $options['alternates'] : [];
    $jsonLd = is_array($options['json_ld'] ?? null) ? $options['json_ld'] : [];

    ob_start();
    require __DIR__ . '/../includes/header.php';
    $headerMarkup = (string)ob_get_clean();

    $replaceHeadTag = function($pattern, $replacement) use (&$headerMarkup) {
        $updatedMarkup = preg_replace($pattern, $replacement, $headerMarkup, 1);
        if (is_string($updatedMarkup)) {
            $headerMarkup = $updatedMarkup;
        }
    };

    $replaceHeadTag(
        '/<meta\s+name="robots"\s+content="[^"]*"\s*>/s',
        '<meta name="robots" content="' . hsd_team_e($robots) . '">'
    );
    $replaceHeadTag(
        '/<link\s+rel="canonical"\s+href="[^"]*"\s*>/s',
        '<link rel="canonical" href="' . hsd_team_e($canonicalUrl) . '">'
    );
    $replaceHeadTag(
        '/<meta\s+property="og:type"\s+content="[^"]*"\s*>/s',
        '<meta property="og:type" content="' . hsd_team_e($ogType) . '">'
    );
    $replaceHeadTag(
        '/<meta\s+property="og:url"\s+content="[^"]*"\s*>/s',
        '<meta property="og:url" content="' . hsd_team_e($canonicalUrl) . '">'
    );

    $headExtras = [
        '<link rel="stylesheet" href="/assets/css/employee-profile.css?v=20260805_001">',
    ];

    foreach ($alternates as $hreflang => $url) {
        $headExtras[] = '<link rel="alternate" hreflang="' . hsd_team_e($hreflang) . '" href="' . hsd_team_e($url) . '">';
    }

    if ($ogImage !== '') {
        $headExtras[] = '<meta property="og:image" content="' . hsd_team_e($ogImage) . '">';
        $headExtras[] = '<meta name="twitter:image" content="' . hsd_team_e($ogImage) . '">';
    }

    $headExtras[] = '<meta name="twitter:card" content="' . hsd_team_e($twitterCard) . '">';
    $headExtras[] = '<meta name="twitter:title" content="' . hsd_team_e($fullTitle) . '">';
    $headExtras[] = '<meta name="twitter:description" content="' . hsd_team_e($pageDescription) . '">';

    if (!empty($jsonLd)) {
        $headExtras[] = '<script type="application/ld+json">'
            . json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)
            . '</script>';
    }

    $headerMarkup = str_replace('</head>', implode("\n", $headExtras) . "\n</head>", $headerMarkup);
    $headerMarkup = preg_replace(
        '/<body>/',
        '<body class="' . hsd_team_e($bodyClass) . '">',
        $headerMarkup,
        1
    ) ?: $headerMarkup;

    echo $headerMarkup;
}

function hsd_team_trim($value) {
    return trim((string)$value);
}

function hsd_team_slug_from_request() {
    $path = trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $slug = '';

    if (preg_match('/\Ateam\/([a-z0-9](?:[a-z0-9-]*[a-z0-9])?)\/contact\.vcf\z/', $path, $matches)) {
        $slug = $matches[1];
    } elseif (preg_match('/\Ateam\/([a-z0-9](?:[a-z0-9-]*[a-z0-9])?)\/qr\.(?:png|svg)\z/', $path, $matches)) {
        $slug = $matches[1];
    } elseif (preg_match('/\Ateam\/([a-z0-9](?:[a-z0-9-]*[a-z0-9])?)\/qr\/?\z/', $path, $matches)) {
        $slug = $matches[1];
    } elseif (preg_match('/\Ateam\/([a-z0-9](?:[a-z0-9-]*[a-z0-9])?)\/photo\.webp\z/', $path, $matches)) {
        $slug = $matches[1];
    } elseif (preg_match('/\Ateam\/([a-z0-9](?:[a-z0-9-]*[a-z0-9])?)\/?\z/', $path, $matches)) {
        $slug = $matches[1];
    } elseif (isset($_GET['slug'])) {
        $slug = trim((string)$_GET['slug']);
    }

    if (strlen($slug) < 3 || strlen($slug) > 190 || !preg_match('/\A[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\z/', $slug)) {
        return '';
    }

    return $slug;
}

function hsd_team_is_photo_request() {
    $path = trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');

    return (bool)preg_match('/\Ateam\/[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\/photo\.webp\z/', $path);
}

function hsd_team_is_vcard_request() {
    $path = trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');

    return (bool)preg_match('/\Ateam\/[^\/]+\/contact\.vcf\z/', $path);
}

function hsd_team_is_qr_preview_request() {
    $path = trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');

    return (bool)preg_match('/\Ateam\/[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\/qr\/?\z/', $path);
}

function hsd_team_qr_image_format() {
    $path = trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');

    if (preg_match('/\Ateam\/[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\/qr\.(png|svg)\z/', $path, $matches)) {
        return strtolower($matches[1]);
    }

    return '';
}

function hsd_team_language() {
    $lang = strtolower(hsd_team_trim($_GET['lang'] ?? 'en'));

    return in_array($lang, ['en', 'ar'], true) ? $lang : 'en';
}

function hsd_team_fetch_employee($pdo, $slug) {
    $stmt = $pdo->prepare('
        SELECT e.id, e.employee_code, e.public_slug, e.first_name_en, e.middle_name_en,
               e.last_name_en, e.display_name_en, e.display_name_ar,
               e.branch_name_en, e.branch_name_ar, e.work_email, e.mobile,
               e.office_phone, e.extension_number, e.whatsapp_number,
               e.office_address_en, e.office_address_ar, e.map_url,
               e.linkedin_url, e.facebook_url, e.instagram_url, e.x_url,
               e.website_url, e.bio_en, e.bio_ar, e.photo_path, e.updated_at,
               e.is_public, e.status, e.published_at,
               d.name_en AS department_name_en, d.name_ar AS department_name_ar,
               g.name_en AS designation_name_en, g.name_ar AS designation_name_ar
        FROM website_employees e
        LEFT JOIN website_employee_departments d ON d.id = e.department_id
        LEFT JOIN website_employee_designations g ON g.id = e.designation_id
        WHERE e.public_slug = ?
          AND e.public_slug <> \'\'
          AND e.is_public = 1
          AND e.status = \'ACTIVE\'
          AND e.published_at IS NOT NULL
        LIMIT 1
    ');
    $stmt->execute([$slug]);
    $row = $stmt->fetch();

    return $row ?: null;
}

function hsd_team_local_value($row, $base, $lang) {
    $english = hsd_team_trim($row[$base . '_en'] ?? '');
    $arabic = hsd_team_trim($row[$base . '_ar'] ?? '');

    if ($lang === 'ar' && $arabic !== '') {
        return $arabic;
    }

    return $english !== '' ? $english : $arabic;
}

function hsd_team_initials($name) {
    $name = hsd_team_trim($name);
    if ($name === '') {
        return 'HD';
    }

    $parts = preg_split('/\s+/', $name);
    $initials = '';

    foreach ($parts as $part) {
        if ($part === '') {
            continue;
        }

        $initials .= function_exists('mb_substr') ? mb_substr($part, 0, 1, 'UTF-8') : substr($part, 0, 1);
        if (function_exists('mb_strlen') ? mb_strlen($initials, 'UTF-8') >= 2 : strlen($initials) >= 2) {
            break;
        }
    }

    return strtoupper($initials !== '' ? $initials : 'HD');
}

function hsd_team_normalize_photo_path($path) {
    $path = str_replace('\\', '/', hsd_team_trim($path));

    if ($path === '') {
        return '';
    }

    return $path[0] === '/' ? $path : '/' . $path;
}

function hsd_team_photo_path_matches($row) {
    $employeeId = (int)($row['id'] ?? 0);
    if ($employeeId <= 0) {
        return false;
    }

    $expected = '/uploads/employee-cards/employees/' . $employeeId . '/profile.webp';

    return hsd_team_normalize_photo_path($row['photo_path'] ?? '') === $expected;
}

function hsd_team_photo_file_path($row) {
    if (!hsd_team_photo_path_matches($row)) {
        return '';
    }

    $employeeId = (int)($row['id'] ?? 0);
    $root = realpath(__DIR__ . '/../uploads/employee-cards/employees');
    if ($root === false) {
        return '';
    }

    $directory = realpath($root . DIRECTORY_SEPARATOR . $employeeId);
    $prefix = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    if ($directory === false || strpos($directory, $prefix) !== 0 || !is_dir($directory)) {
        return '';
    }

    $file = realpath($directory . DIRECTORY_SEPARATOR . 'profile.webp');
    if ($file === false || strpos($file, rtrim($directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR) !== 0 || !is_file($file)) {
        return '';
    }

    return $file;
}

function hsd_team_photo_url($row, $baseProfileUrl) {
    if (hsd_team_photo_file_path($row) === '') {
        return '';
    }

    $url = rtrim(parse_url($baseProfileUrl, PHP_URL_PATH), '/') . '/photo.webp';
    $updatedAt = hsd_team_trim($row['updated_at'] ?? '');
    if ($updatedAt !== '') {
        return $url . '?v=' . substr(hash('sha256', $updatedAt), 0, 12);
    }

    return $url;
}

function hsd_team_qr_metadata_matches($employee, $metadata, $siteUrl) {
    if (!is_array($metadata)) {
        return false;
    }

    $employeeId = (int)($employee['id'] ?? 0);
    $slug = hsd_team_trim($employee['public_slug'] ?? '');
    $canonicalUrl = rtrim($siteUrl, '/') . '/team/' . rawurlencode($slug) . '/';

    return (int)($metadata['version'] ?? 0) === 1
        && hsd_team_trim($metadata['format'] ?? '') === 'hsd_employee_profile_qr'
        && (int)($metadata['employee_id'] ?? 0) === $employeeId
        && hsd_team_trim($metadata['public_slug'] ?? '') === $slug
        && hsd_team_trim($metadata['canonical_url'] ?? '') === $canonicalUrl
        && hsd_team_trim($metadata['public_state_hash'] ?? '') === hsd_employee_qr_public_state_hash($employee)
        && hsd_team_trim($metadata['error_correction'] ?? '') === 'H';
}

function hsd_team_qr_is_ready($employee, $siteUrl) {
    if (!hsd_employee_qr_is_eligible($employee)) {
        return false;
    }

    $employeeId = (int)($employee['id'] ?? 0);
    $pngFile = hsd_employee_qr_existing_file($employeeId, 'qr.png');
    $svgFile = hsd_employee_qr_existing_file($employeeId, 'qr.svg');
    $metadata = hsd_employee_qr_load_metadata($employeeId);

    return $pngFile !== ''
        && $svgFile !== ''
        && hsd_employee_qr_png_file_is_valid($pngFile)
        && hsd_employee_qr_svg_file_is_safe($svgFile)
        && hsd_team_qr_metadata_matches($employee, $metadata, $siteUrl);
}

function hsd_team_qr_public_file($employee, $format, $siteUrl) {
    $format = strtolower(hsd_team_trim($format));
    if (!in_array($format, ['png', 'svg'], true) || !hsd_team_qr_is_ready($employee, $siteUrl)) {
        return '';
    }

    return hsd_employee_qr_existing_file((int)($employee['id'] ?? 0), 'qr.' . $format);
}

function hsd_team_abs_url($siteUrl, $url) {
    $url = hsd_team_trim($url);
    if ($url === '') {
        return '';
    }

    return preg_match('/\Ahttps?:\/\//i', $url) ? $url : rtrim($siteUrl, '/') . '/' . ltrim($url, '/');
}

function hsd_team_valid_url($value) {
    $value = hsd_team_trim($value);
    if ($value === '' || !filter_var($value, FILTER_VALIDATE_URL)) {
        return '';
    }

    $scheme = strtolower((string)parse_url($value, PHP_URL_SCHEME));

    return in_array($scheme, ['http', 'https'], true) ? $value : '';
}

function hsd_team_email($value) {
    $value = hsd_team_trim($value);

    return filter_var($value, FILTER_VALIDATE_EMAIL) ? $value : '';
}

function hsd_team_tel_href($value) {
    $value = hsd_team_trim($value);
    if ($value === '') {
        return '';
    }

    $hasPlus = substr($value, 0, 1) === '+';
    $digits = preg_replace('/\D+/', '', $value);
    if ($digits === '' || strlen($digits) < 7) {
        return '';
    }

    return 'tel:' . ($hasPlus ? '+' : '') . $digits;
}

function hsd_team_whatsapp_url($value) {
    $digits = preg_replace('/\D+/', '', hsd_team_trim($value));
    if ($digits === '' || strlen($digits) < 7) {
        return '';
    }

    return 'https://wa.me/' . $digits;
}

function hsd_team_meta_description($name, $designation, $department, $lang) {
    $parts = [];
    if ($designation !== '') {
        $parts[] = $designation;
    }
    if ($department !== '') {
        $parts[] = $department;
    }

    if ($lang === 'ar') {
        $role = empty($parts) ? 'عضو فريق' : implode('، ', $parts);

        return 'تواصل مع ' . $name . '، ' . $role . ' في شركة هداية الدكن.';
    }

    $role = empty($parts) ? 'team member' : implode(', ', $parts);

    return 'Connect with ' . $name . ', ' . $role . ' at Hidayath Deccan Company.';
}

function hsd_team_send_plain_404() {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    header('X-Robots-Tag: noindex, nofollow');
    header('X-Content-Type-Options: nosniff');
    echo 'Not found';
    exit;
}

$slug = hsd_team_slug_from_request();
$lang = hsd_team_language();
$isArabic = $lang === 'ar';
$isVcardRequest = hsd_team_is_vcard_request();
$isPhotoRequest = hsd_team_is_photo_request();
$isQrPreviewRequest = hsd_team_is_qr_preview_request();
$qrImageFormat = hsd_team_qr_image_format();
$employee = null;
$found = false;
$pdo = null;

if ($slug !== '') {
    try {
        $pdo = websiteDatabase();
        $employee = hsd_team_fetch_employee($pdo, $slug);
        $found = is_array($employee);
    } catch (Throwable $e) {
        error_log('Employee public profile load failed: ' . $e->getMessage());
    }
}

if (!$found) {
    http_response_code(404);
}

$baseProfileUrl = $slug !== '' ? $siteUrl . '/team/' . rawurlencode($slug) . '/' : $siteUrl . '/team/';
$qrReady = $found && hsd_team_qr_is_ready($employee, $siteUrl);
$vcardPath = $found ? hsd_employee_vcard_download_path($slug, $lang) : '';
$profileQrImageUrl = $qrReady ? rtrim(parse_url($baseProfileUrl, PHP_URL_PATH), '/') . '/qr.png' : '';
$profileQrPreviewUrl = $qrReady ? hsd_employee_qr_preview_path($slug, $lang) : '';

if ($isVcardRequest) {
    if ($found) {
        $response = hsd_employee_vcard_download_response($employee, $lang, $siteUrl);
        if (is_array($response)) {
            hsd_employee_vcard_record_download($pdo, $employee);
            hsd_employee_vcard_send_download($response, 'private, no-store, max-age=0');
            exit;
        }
    }

    hsd_team_send_plain_404();
}

if ($isPhotoRequest) {
    if ($found) {
        $photoFile = hsd_team_photo_file_path($employee);
        if ($photoFile !== '') {
            header('Content-Type: image/webp');
            header('Cache-Control: public, max-age=86400');
            header('X-Content-Type-Options: nosniff');
            readfile($photoFile);
            exit;
        }
    }

    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    header('X-Robots-Tag: noindex, nofollow');
    echo 'Not found';
    exit;
}

if ($qrImageFormat !== '') {
    if ($qrReady) {
        $qrFile = hsd_team_qr_public_file($employee, $qrImageFormat, $siteUrl);
        if ($qrFile !== '') {
            $download = (string)($_GET['download'] ?? '') === '1';
            $filename = hsd_employee_qr_download_filename($employee['public_slug'] ?? '', $qrImageFormat);
            $etag = '"' . hash_file('sha256', $qrFile) . '"';

            hsd_employee_cards_analytics_record_qr_asset_access($pdo, $employee, $qrImageFormat);

            if (trim((string)($_SERVER['HTTP_IF_NONE_MATCH'] ?? '')) === $etag) {
                header('Cache-Control: public, max-age=3600, must-revalidate');
                header('ETag: ' . $etag);
                header('X-Content-Type-Options: nosniff');
                http_response_code(304);
                exit;
            }

            header('Content-Type: ' . ($qrImageFormat === 'svg' ? 'image/svg+xml; charset=UTF-8' : 'image/png'));
            header('Content-Length: ' . filesize($qrFile));
            header('Content-Disposition: ' . hsd_employee_qr_content_disposition($filename, $download));
            header('Cache-Control: public, max-age=3600, must-revalidate');
            header('ETag: ' . $etag);
            header('X-Content-Type-Options: nosniff');
            readfile($qrFile);
            exit;
        }
    }

    hsd_team_send_plain_404();
}

if ($isQrPreviewRequest && !$qrReady) {
    hsd_team_send_plain_404();
}

$pageUrl = $isArabic && $slug !== '' ? $baseProfileUrl . '?lang=ar' : $baseProfileUrl;
$englishUrl = $slug !== '' ? $baseProfileUrl . '?lang=en' : $siteUrl . '/team/';
$arabicUrl = $slug !== '' ? $baseProfileUrl . '?lang=ar' : $siteUrl . '/team/';
$logoUrl = $siteUrl . '/assets/images/branding/hdc-logo.png';

$primaryName = $isArabic ? 'الملف التعريفي للموظف' : 'Employee Profile';
$secondaryName = '';
$nameEn = '';
$nameAr = '';
$department = '';
$designation = '';
$branch = '';
$bio = '';
$officeAddress = '';
$photoUrl = '';
$photoAbsUrl = '';
$metaDescription = $isArabic
    ? 'تعذر العثور على الملف التعريفي المطلوب لموظف شركة هداية الدكن.'
    : 'The requested Hidayath Deccan Company employee profile could not be found.';
$title = $isArabic ? 'الملف التعريفي للموظف غير موجود' : 'Employee Profile Not Found';
$contactActions = [];
$socialLinks = [];
$jsonLd = [];

if ($found) {
    $nameEn = hsd_team_trim($employee['display_name_en'] ?? '');
    $nameAr = hsd_team_trim($employee['display_name_ar'] ?? '');
    $primaryName = $isArabic && $nameAr !== '' ? $nameAr : $nameEn;
    if ($primaryName === '') {
        $primaryName = 'Hidayath Deccan Company Team Member';
    }
    $secondaryName = $isArabic ? $nameEn : $nameAr;
    if ($secondaryName === $primaryName) {
        $secondaryName = '';
    }

    $department = hsd_team_local_value($employee, 'department_name', $lang);
    $designation = hsd_team_local_value($employee, 'designation_name', $lang);
    $branch = hsd_team_local_value($employee, 'branch_name', $lang);
    $bio = hsd_team_local_value($employee, 'bio', $lang);
    $officeAddress = hsd_team_local_value($employee, 'office_address', $lang);
    $photoUrl = hsd_team_photo_url($employee, $baseProfileUrl);
    $photoAbsUrl = hsd_team_abs_url($siteUrl, $photoUrl);

    $title = $primaryName;
    $metaDescription = hsd_team_meta_description($primaryName, $designation, $department, $lang);

    $callValue = hsd_team_trim($employee['mobile'] ?? '') !== '' ? $employee['mobile'] : ($employee['office_phone'] ?? '');
    $callHref = hsd_team_tel_href($callValue);
    if ($callHref !== '') {
        $contactActions[] = ['label' => $isArabic ? 'اتصال' : 'Call', 'href' => $callHref, 'icon' => 'fa-solid fa-phone', 'external' => false];
    }

    $whatsappUrl = hsd_team_whatsapp_url($employee['whatsapp_number'] ?? '');
    if ($whatsappUrl !== '') {
        $contactActions[] = ['label' => 'WhatsApp', 'href' => $whatsappUrl, 'icon' => 'fa-brands fa-whatsapp', 'external' => true];
    }

    $email = hsd_team_email($employee['work_email'] ?? '');
    if ($email !== '') {
        $contactActions[] = ['label' => $isArabic ? 'البريد الإلكتروني' : 'Email', 'href' => 'mailto:' . $email, 'icon' => 'fa-solid fa-envelope', 'external' => false];
    }

    $website = hsd_team_valid_url($employee['website_url'] ?? '');
    if ($website !== '') {
        $contactActions[] = ['label' => $isArabic ? 'الموقع' : 'Website', 'href' => $website, 'icon' => 'fa-solid fa-globe', 'external' => true];
    }

    $mapUrl = hsd_team_valid_url($employee['map_url'] ?? '');
    if ($mapUrl !== '') {
        $contactActions[] = ['label' => $isArabic ? 'الموقع الجغرافي' : 'Location', 'href' => $mapUrl, 'icon' => 'fa-solid fa-location-dot', 'external' => true];
    }

    $socialCandidates = [
        ['label' => 'LinkedIn', 'url' => $employee['linkedin_url'] ?? '', 'icon' => 'fa-brands fa-linkedin-in'],
        ['label' => 'Facebook', 'url' => $employee['facebook_url'] ?? '', 'icon' => 'fa-brands fa-facebook-f'],
        ['label' => 'Instagram', 'url' => $employee['instagram_url'] ?? '', 'icon' => 'fa-brands fa-instagram'],
        ['label' => 'X', 'url' => $employee['x_url'] ?? '', 'icon' => 'fa-brands fa-x-twitter'],
    ];

    foreach ($socialCandidates as $social) {
        $url = hsd_team_valid_url($social['url']);
        if ($url !== '') {
            $socialLinks[] = ['label' => $social['label'], 'url' => $url, 'icon' => $social['icon']];
        }
    }

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $nameEn !== '' ? $nameEn : $primaryName,
        'worksFor' => [
            '@type' => 'Organization',
            'name' => 'Hidayath Deccan Company',
            'url' => $siteUrl . '/',
        ],
        'url' => $baseProfileUrl,
    ];

    if ($nameAr !== '') {
        $jsonLd['alternateName'] = $nameAr;
    }
    if ($designation !== '') {
        $jsonLd['jobTitle'] = $designation;
    }
    if ($email !== '') {
        $jsonLd['email'] = $email;
    }
    if ($callHref !== '') {
        $jsonLd['telephone'] = preg_replace('/\Atel:/', '', $callHref);
    }
    if ($photoAbsUrl !== '') {
        $jsonLd['image'] = $photoAbsUrl;
    }
    if (!empty($socialLinks)) {
        $jsonLd['sameAs'] = array_map(function($social) {
            return $social['url'];
        }, $socialLinks);
    }
}

if ($isQrPreviewRequest) {
    hsd_employee_cards_analytics_record_qr_preview_view($pdo, $employee);

    $qrPageUrl = $isArabic ? $baseProfileUrl . 'qr/?lang=ar' : $baseProfileUrl . 'qr/';
    $qrEnglishUrl = $baseProfileUrl . 'qr/?lang=en';
    $qrArabicUrl = $baseProfileUrl . 'qr/?lang=ar';
    $profileBackUrl = $isArabic ? $baseProfileUrl . '?lang=ar' : $baseProfileUrl;
    $qrPngFile = hsd_team_qr_public_file($employee, 'png', $siteUrl);
    $qrVersion = $qrPngFile !== '' && is_file($qrPngFile) ? substr(hash('sha256', (string)filemtime($qrPngFile)), 0, 12) : '';
    $qrImageUrl = rtrim(parse_url($baseProfileUrl, PHP_URL_PATH), '/') . '/qr.png' . ($qrVersion !== '' ? '?v=' . rawurlencode($qrVersion) : '');
    $qrPngDownloadUrl = rtrim(parse_url($baseProfileUrl, PHP_URL_PATH), '/') . '/qr.png?download=1';
    $qrSvgDownloadUrl = rtrim(parse_url($baseProfileUrl, PHP_URL_PATH), '/') . '/qr.svg?download=1';
    $qrTitle = ($isArabic ? 'رمز QR' : 'QR Code') . ' | ' . $primaryName;
    $qrDescription = $isArabic
        ? 'رمز QR للملف التعريفي العام في Hidayath Deccan Company.'
        : 'QR code for the public Hidayath Deccan Company employee profile.';
    $pageTitle = $qrTitle;
    $pageDescription = $qrDescription;
    $currentPage = 'team';
    $languageCode = $lang;
    hsd_team_render_header($pageTitle, $pageDescription, $currentPage, $languageCode, [
        'canonical_url' => $qrPageUrl,
        'robots' => 'noindex, follow',
        'og_type' => 'profile',
        'og_image' => $siteUrl . $qrImageUrl,
        'twitter_card' => 'summary',
        'body_class' => 'employee-profile-page employee-qr-page',
        'alternates' => [
            'en' => $qrEnglishUrl,
            'ar' => $qrArabicUrl,
            'x-default' => $baseProfileUrl . 'qr/',
        ],
    ]);
    ?>
<main id="main-content">
  <section class="profile-qr-preview" aria-labelledby="qr-profile-name">
    <div class="profile-qr-inner">
      <a class="profile-company profile-qr-company" href="/">
        <img src="/assets/images/branding/hdc-logo.png" alt="Hidayath Deccan Company">
        <span>Hidayath Deccan Company</span>
      </a>

      <div class="profile-qr-layout">
        <div class="profile-qr-copy">
          <span class="profile-qr-eyebrow"><?= hsd_team_e($isArabic ? 'رمز الملف التعريفي' : 'Profile QR Code') ?></span>
          <h1 id="qr-profile-name"><?= hsd_team_e($primaryName) ?></h1>
          <?php if ($secondaryName !== ''): ?>
            <p class="profile-secondary" dir="auto"><?= hsd_team_e($secondaryName) ?></p>
          <?php endif; ?>
          <div class="profile-meta">
            <?php if ($designation !== ''): ?><span><?= hsd_team_e($designation) ?></span><?php endif; ?>
            <?php if ($department !== ''): ?><span><?= hsd_team_e($department) ?></span><?php endif; ?>
          </div>
          <nav class="profile-language" aria-label="QR page language">
            <a class="<?= $lang === 'en' ? 'active' : '' ?>" href="<?= hsd_team_e($qrEnglishUrl) ?>" hreflang="en">EN</a>
            <a class="<?= $lang === 'ar' ? 'active' : '' ?>" href="<?= hsd_team_e($qrArabicUrl) ?>" hreflang="ar">AR</a>
          </nav>
          <div class="profile-qr-actions">
            <a class="profile-action" href="<?= hsd_team_e($profileBackUrl) ?>">
              <i class="fa-solid fa-user" aria-hidden="true"></i>
              <span><?= hsd_team_e($isArabic ? 'الملف التعريفي' : 'Profile') ?></span>
            </a>
            <?php if ($vcardPath !== ''): ?>
              <a class="profile-action" href="<?= hsd_team_e($vcardPath) ?>" download aria-label="<?= hsd_team_e($isArabic ? 'إضافة جهة اتصال' : 'Add Contact') ?>">
                <i class="fa-solid fa-address-card" aria-hidden="true"></i>
                <span><?= hsd_team_e($isArabic ? 'إضافة جهة اتصال' : 'Add Contact') ?></span>
              </a>
            <?php endif; ?>
            <a class="profile-action" href="<?= hsd_team_e($qrPngDownloadUrl) ?>">
              <i class="fa-solid fa-download" aria-hidden="true"></i>
              <span>PNG</span>
            </a>
            <a class="profile-action" href="<?= hsd_team_e($qrSvgDownloadUrl) ?>">
              <i class="fa-solid fa-vector-square" aria-hidden="true"></i>
              <span>SVG</span>
            </a>
            <button class="profile-action" type="button" onclick="window.print()">
              <i class="fa-solid fa-print" aria-hidden="true"></i>
              <span><?= hsd_team_e($isArabic ? 'طباعة' : 'Print') ?></span>
            </button>
          </div>
        </div>

        <div class="profile-qr-code-panel">
          <img src="<?= hsd_team_e($qrImageUrl) ?>" alt="<?= hsd_team_e('QR code for ' . $primaryName) ?>">
          <p><?= hsd_team_e($baseProfileUrl) ?></p>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
    <?php
    exit;
}

if ($found) {
    hsd_employee_cards_analytics_record_profile_view($pdo, $employee);
}
$pageTitle = $title;
$pageDescription = $metaDescription;
$currentPage = 'team';
$languageCode = $lang;
$profileAlternates = $found ? [
    'en' => $englishUrl,
    'ar' => $arabicUrl,
    'x-default' => $baseProfileUrl,
] : [];
hsd_team_render_header($pageTitle, $pageDescription, $currentPage, $languageCode, [
    'canonical_url' => $pageUrl,
    'robots' => $found ? 'index, follow' : 'noindex, follow',
    'og_type' => 'profile',
    'og_image' => $photoAbsUrl !== '' ? $photoAbsUrl : $logoUrl,
    'twitter_card' => 'summary_large_image',
    'body_class' => 'employee-profile-page',
    'alternates' => $profileAlternates,
    'json_ld' => $found ? $jsonLd : [],
]);
?>
<main id="main-content">
  <?php if ($found): ?>
    <section class="profile-hero" aria-labelledby="profile-name">
      <div class="profile-hero-inner<?= $qrReady ? ' has-qr' : '' ?>">
        <div class="profile-photo-wrap">
          <?php if ($photoUrl !== ''): ?>
            <img class="profile-photo" src="<?= hsd_team_e($photoUrl) ?>" alt="<?= hsd_team_e($primaryName) ?>" loading="eager" decoding="async">
          <?php else: ?>
            <span class="profile-initials" aria-hidden="true"><?= hsd_team_e(hsd_team_initials($primaryName)) ?></span>
          <?php endif; ?>
        </div>

        <div class="profile-identity">
          <a class="profile-company" href="/">
            <img src="/assets/images/branding/hdc-logo.png" alt="Hidayath Deccan Company">
            <span>Hidayath Deccan Company</span>
          </a>
          <h1 id="profile-name"><?= hsd_team_e($primaryName) ?></h1>
          <?php if ($secondaryName !== ''): ?>
            <p class="profile-secondary" dir="auto"><?= hsd_team_e($secondaryName) ?></p>
          <?php endif; ?>
          <div class="profile-meta">
            <?php if ($designation !== ''): ?><span><?= hsd_team_e($designation) ?></span><?php endif; ?>
            <?php if ($department !== ''): ?><span><?= hsd_team_e($department) ?></span><?php endif; ?>
            <?php if ($branch !== ''): ?><span><?= hsd_team_e($branch) ?></span><?php endif; ?>
          </div>
          <nav class="profile-language" aria-label="Profile language">
            <a class="<?= $lang === 'en' ? 'active' : '' ?>" href="<?= hsd_team_e($englishUrl) ?>" hreflang="en">EN</a>
            <a class="<?= $lang === 'ar' ? 'active' : '' ?>" href="<?= hsd_team_e($arabicUrl) ?>" hreflang="ar">AR</a>
          </nav>
        </div>

        <?php if ($profileQrImageUrl !== '' && $profileQrPreviewUrl !== ''): ?>
          <aside class="profile-hero-qr" aria-label="<?= hsd_team_e($isArabic ? 'رمز QR للملف الشخصي' : 'Profile QR code') ?>">
            <a class="profile-hero-qr-link" href="<?= hsd_team_e($profileQrPreviewUrl) ?>" aria-label="<?= hsd_team_e(($isArabic ? 'فتح رمز QR لـ ' : 'Open QR code for ') . $primaryName) ?>">
              <img src="<?= hsd_team_e($profileQrImageUrl) ?>" alt="<?= hsd_team_e('QR code for ' . $primaryName) ?>" loading="lazy" decoding="async">
              <span dir="auto"><?= hsd_team_e($isArabic ? 'امسح الرمز لعرض الملف الشخصي' : 'Scan to view profile') ?></span>
            </a>
          </aside>
        <?php endif; ?>
      </div>
    </section>

    <section class="profile-actions-band" aria-label="<?= hsd_team_e($isArabic ? 'إجراءات التواصل' : 'Contact actions') ?>">
      <div class="profile-actions">
        <?php foreach ($contactActions as $action): ?>
          <a class="profile-action" href="<?= hsd_team_e($action['href']) ?>"<?= $action['external'] ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
            <i class="<?= hsd_team_e($action['icon']) ?>" aria-hidden="true"></i>
            <span><?= hsd_team_e($action['label']) ?></span>
          </a>
        <?php endforeach; ?>
        <?php if ($vcardPath !== ''): ?>
          <a class="profile-action" href="<?= hsd_team_e($vcardPath) ?>" download aria-label="<?= hsd_team_e($isArabic ? 'إضافة جهة اتصال' : 'Add Contact') ?>">
            <i class="fa-solid fa-address-card" aria-hidden="true"></i>
            <span><?= hsd_team_e($isArabic ? 'إضافة جهة اتصال' : 'Add Contact') ?></span>
          </a>
        <?php endif; ?>
        <?php if ($qrReady): ?>
          <a class="profile-action" href="<?= hsd_team_e(hsd_employee_qr_preview_path($slug, $lang)) ?>">
            <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
            <span><?= hsd_team_e($isArabic ? 'رمز QR' : 'View QR Code') ?></span>
          </a>
        <?php else: ?>
          <button class="profile-action disabled" type="button" disabled>
            <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
            <span><?= hsd_team_e($isArabic ? 'رمز QR قريباً' : 'View QR Code') ?></span>
          </button>
        <?php endif; ?>
      </div>
    </section>

    <section class="profile-content">
      <?php if ($bio !== ''): ?>
        <article class="profile-section">
          <span><?= hsd_team_e($isArabic ? 'نبذة' : 'Biography') ?></span>
          <div><?= nl2br(hsd_team_e($bio)) ?></div>
        </article>
      <?php endif; ?>

      <?php if ($officeAddress !== ''): ?>
        <article class="profile-section">
          <span><?= hsd_team_e($isArabic ? 'عنوان المكتب' : 'Office Address') ?></span>
          <div><?= nl2br(hsd_team_e($officeAddress)) ?></div>
        </article>
      <?php endif; ?>

      <?php if (!empty($socialLinks)): ?>
        <article class="profile-section">
          <span><?= hsd_team_e($isArabic ? 'روابط التواصل' : 'Social Links') ?></span>
          <div class="profile-socials">
            <?php foreach ($socialLinks as $social): ?>
              <a href="<?= hsd_team_e($social['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= hsd_team_e($social['label']) ?>">
                <i class="<?= hsd_team_e($social['icon']) ?>" aria-hidden="true"></i>
                <span><?= hsd_team_e($social['label']) ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </article>
      <?php endif; ?>
    </section>
  <?php else: ?>
    <section class="profile-not-found">
      <img src="/assets/images/branding/hdc-logo.png" alt="Hidayath Deccan Company">
      <h1>Profile not found</h1>
      <p>The requested employee profile is unavailable.</p>
      <a href="/">Return to Hidayath Deccan Company</a>
    </section>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
