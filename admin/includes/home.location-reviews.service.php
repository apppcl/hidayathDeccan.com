<?php

declare(strict_types=1);

require_once __DIR__ . '/home.location-reviews.repository.php';
require_once __DIR__ . '/../../includes/home.location-reviews.public.php';

function adminHomeLocationReviewsTranslations(string $language): array
{
    $translations = [
        'en' => [
            'page_title' => 'Location & Google Reviews',
            'page_description' => 'Manage the bilingual location, map, and Google Reviews configuration shown on the homepage.',
            'home_cms' => 'Home CMS',
            'back_home' => 'Back to Home CMS',
            'view_section' => 'View public section',
            'configured' => 'Google Place ID configured',
            'review_limit' => 'Review limit',
            'cache_duration' => 'Cache duration',
            'cache_status' => 'Last Google cache status',
            'yes' => 'Yes',
            'no' => 'No',
            'not_available' => 'Not available',
            'minutes' => 'minutes',
            'section_content' => 'Section content',
            'english' => 'English',
            'arabic' => 'Arabic',
            'kicker' => 'Kicker',
            'heading' => 'Heading',
            'description' => 'Description',
            'location_configuration' => 'Location configuration',
            'google_place_id' => 'Google Place ID',
            'location_name_en' => 'Location name EN',
            'location_name_ar' => 'Location name AR',
            'address_en' => 'Address EN',
            'address_ar' => 'Address AR',
            'get_directions_label_en' => 'Get Directions label EN',
            'get_directions_label_ar' => 'Get Directions label AR',
            'read_reviews_label_en' => 'Read All Reviews label EN',
            'read_reviews_label_ar' => 'Read All Reviews label AR',
            'display' => 'Display settings',
            'enabled' => 'Enabled',
            'disabled' => 'Disabled',
            'status' => 'Status',
            'published' => 'Published',
            'draft' => 'Draft',
            'inactive' => 'Inactive',
            'review_limit_hint' => 'Allowed range: 1–5.',
            'cache_hint' => 'Allowed range: 15–1440 minutes.',
            'provider_note' => 'Rating and Google review content are retrieved from Google and are not manually editable.',
            'save' => 'Save Location & Reviews',
            'updated' => 'Location & Reviews updated successfully.',
            'read_only' => 'You have view-only access.',
            'publish_read_only' => 'Enabled and publication status require website.publish permission.',
            'load_failed' => 'Location & Google Reviews management is unavailable',
            'load_failed_description' => 'The Location Reviews CMS section could not be loaded.',
            'save_failed' => 'The changes could not be saved. Please try again.',
            'required' => 'This field is required.',
            'too_long' => 'This value is too long.',
            'invalid' => 'This value is invalid.',
            'publish_permission_required' => 'This change requires website.publish permission.',
        ],
        'ar' => [
            'page_title' => 'الموقع وتقييمات Google',
            'page_description' => 'إدارة بيانات الموقع والخريطة وتقييمات Google المعروضة في الصفحة الرئيسية باللغتين.',
            'home_cms' => 'إدارة الصفحة الرئيسية',
            'back_home' => 'العودة إلى إدارة الرئيسية',
            'view_section' => 'عرض القسم العام',
            'configured' => 'تم إعداد معرّف المكان في Google',
            'review_limit' => 'حد التقييمات',
            'cache_duration' => 'مدة التخزين المؤقت',
            'cache_status' => 'آخر حالة لتخزين Google المؤقت',
            'yes' => 'نعم',
            'no' => 'لا',
            'not_available' => 'غير متاح',
            'minutes' => 'دقيقة',
            'section_content' => 'محتوى القسم',
            'english' => 'الإنجليزية',
            'arabic' => 'العربية',
            'kicker' => 'العنوان التمهيدي',
            'heading' => 'العنوان',
            'description' => 'الوصف',
            'location_configuration' => 'إعدادات الموقع',
            'google_place_id' => 'معرّف المكان في Google',
            'location_name_en' => 'اسم الموقع بالإنجليزية',
            'location_name_ar' => 'اسم الموقع بالعربية',
            'address_en' => 'العنوان بالإنجليزية',
            'address_ar' => 'العنوان بالعربية',
            'get_directions_label_en' => 'زر الاتجاهات بالإنجليزية',
            'get_directions_label_ar' => 'زر الاتجاهات بالعربية',
            'read_reviews_label_en' => 'زر جميع التقييمات بالإنجليزية',
            'read_reviews_label_ar' => 'زر جميع التقييمات بالعربية',
            'display' => 'إعدادات العرض',
            'enabled' => 'مفعّل',
            'disabled' => 'غير مفعّل',
            'status' => 'الحالة',
            'published' => 'منشور',
            'draft' => 'مسودة',
            'inactive' => 'غير نشط',
            'review_limit_hint' => 'النطاق المسموح: 1–5.',
            'cache_hint' => 'النطاق المسموح: 15–1440 دقيقة.',
            'provider_note' => 'يتم جلب التقييم ومحتوى تقييمات Google من Google ولا يمكن تعديلها يدويًا.',
            'save' => 'حفظ الموقع والتقييمات',
            'updated' => 'تم تحديث الموقع والتقييمات بنجاح.',
            'read_only' => 'لديك صلاحية العرض فقط.',
            'publish_read_only' => 'يتطلب التفعيل وحالة النشر صلاحية website.publish.',
            'load_failed' => 'إدارة الموقع وتقييمات Google غير متاحة',
            'load_failed_description' => 'تعذر تحميل قسم الموقع والتقييمات.',
            'save_failed' => 'تعذر حفظ التغييرات. يرجى المحاولة مرة أخرى.',
            'required' => 'هذا الحقل مطلوب.',
            'too_long' => 'هذه القيمة طويلة جدًا.',
            'invalid' => 'هذه القيمة غير صالحة.',
            'publish_permission_required' => 'يتطلب هذا التغيير صلاحية website.publish.',
        ],
    ];

    return $translations[$language] ?? $translations['en'];
}

function adminHomeLocationReviewsSettingsArray(mixed $settingsJson): array
{
    $raw = trim(is_string($settingsJson) ? $settingsJson : '');
    if ($raw === '') {
        return [];
    }

    try {
        $settings = json_decode($raw, true, 16, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        return [];
    }

    return is_array($settings) ? $settings : [];
}

function adminHomeLocationReviewsFormValues(array $section, array $translations): array
{
    $settings = array_merge(
        homepageLocationReviewsDefaultSettings(),
        adminHomeLocationReviewsSettingsArray($section['settings_json'] ?? null)
    );
    $values = [
        'is_enabled' => (int)($section['is_enabled'] ?? 0),
        'status' => (string)($section['status'] ?? 'DRAFT'),
        'translations' => [],
    ];
    foreach (array_keys(homepageLocationReviewsDefaultSettings()) as $key) {
        $values[$key] = $settings[$key] ?? '';
    }
    foreach (['en', 'ar'] as $languageCode) {
        $translation = is_array($translations[$languageCode] ?? null)
            ? $translations[$languageCode]
            : [];
        $values['translations'][$languageCode] = [
            'kicker' => (string)($translation['kicker'] ?? ''),
            'heading' => (string)($translation['heading'] ?? ''),
            'description' => (string)($translation['subheading'] ?? ''),
        ];
    }

    return $values;
}

function adminHomeLocationReviewsValidate(array $post, array $currentSection, bool $canPublish): array
{
    $values = adminHomeLocationReviewsFormValues($currentSection, []);
    $errors = [];
    $values['translations'] = [];
    $currentSettings = adminHomeLocationReviewsSettingsArray($currentSection['settings_json'] ?? null);

    $reviewLimit = filter_var($post['review_limit'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
    $cacheDuration = filter_var($post['cache_duration_minutes'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 15, 'max_range' => 1440]]);
    if (!is_int($reviewLimit)) {
        $errors['review_limit'] = 'invalid';
    } else {
        $values['review_limit'] = $reviewLimit;
    }
    if (!is_int($cacheDuration)) {
        $errors['cache_duration_minutes'] = 'invalid';
    } else {
        $values['cache_duration_minutes'] = $cacheDuration;
    }

    $stringLimits = [
        'google_place_id' => 255,
        'location_name_en' => 255,
        'location_name_ar' => 255,
        'address_en' => 500,
        'address_ar' => 500,
        'get_directions_label_en' => 120,
        'get_directions_label_ar' => 120,
        'read_reviews_label_en' => 120,
        'read_reviews_label_ar' => 120,
    ];
    $required = [
        'get_directions_label_en',
        'get_directions_label_ar',
        'read_reviews_label_en',
        'read_reviews_label_ar',
    ];
    foreach ($stringLimits as $field => $maximum) {
        $value = trim((string)($post[$field] ?? ''));
        $values[$field] = $value;
        if (in_array($field, $required, true) && $value === '') {
            $errors[$field] = 'required';
        } elseif (mb_strlen($value, 'UTF-8') > $maximum) {
            $errors[$field] = 'too_long';
        }
    }
    if ($values['google_place_id'] !== '' && !googlePlacesValidPlaceId($values['google_place_id'])) {
        $errors['google_place_id'] = 'invalid';
    }

    foreach (['en', 'ar'] as $languageCode) {
        $input = is_array($post['translations'][$languageCode] ?? null)
            ? $post['translations'][$languageCode]
            : [];
        foreach (['kicker' => 255, 'heading' => 500, 'description' => 500] as $field => $maximum) {
            $value = trim((string)($input[$field] ?? ''));
            $values['translations'][$languageCode][$field] = $value;
            if ($value === '') {
                $errors['translations'][$languageCode][$field] = 'required';
            } elseif (mb_strlen($value, 'UTF-8') > $maximum) {
                $errors['translations'][$languageCode][$field] = 'too_long';
            }
        }
    }

    $values['status'] = (string)($currentSection['status'] ?? 'DRAFT');
    $values['is_enabled'] = (int)($currentSection['is_enabled'] ?? 0);
    $requestedStatus = $canPublish
        ? strtoupper(trim((string)($post['status'] ?? '')))
        : $values['status'];
    $requestedEnabled = $canPublish
        ? (isset($post['is_enabled']) ? 1 : 0)
        : $values['is_enabled'];
    if ($canPublish) {
        if (!in_array($requestedStatus, ['DRAFT', 'PUBLISHED', 'INACTIVE'], true)) {
            $errors['status'] = 'invalid';
        } else {
            $values['status'] = $requestedStatus;
        }
        $values['is_enabled'] = $requestedEnabled;
    }

    $settings = $currentSettings;
    foreach (array_keys(homepageLocationReviewsDefaultSettings()) as $key) {
        $settings[$key] = $values[$key];
    }
    $settingsJson = json_encode($settings, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    return [
        'values' => $values,
        'errors' => $errors,
        'translations' => $values['translations'],
        'section' => [
            'is_enabled' => $values['is_enabled'],
            'status' => $values['status'],
            'settings_json' => $settingsJson,
        ],
    ];
}

function adminHomeLocationReviewsBuildView(PDO $pdo): array
{
    $section = adminHomeLocationReviewsRepositorySection($pdo);
    if ($section === null) {
        return ['found' => false, 'section' => null, 'translations' => [], 'summary' => []];
    }

    $translations = adminHomeLocationReviewsRepositoryTranslations($pdo, (int)$section['id']);
    $settings = array_merge(
        homepageLocationReviewsDefaultSettings(),
        adminHomeLocationReviewsSettingsArray($section['settings_json'] ?? null)
    );
    $placeId = trim((string)($settings['google_place_id'] ?? ''));
    $cacheStatus = googlePlacesCacheStatus($placeId);

    return [
        'found' => true,
        'section' => $section,
        'translations' => $translations,
        'summary' => [
            'configured' => googlePlacesValidPlaceId($placeId),
            'review_limit' => (int)($settings['review_limit'] ?? 3),
            'cache_duration_minutes' => (int)($settings['cache_duration_minutes'] ?? 360),
            'cache_status' => $cacheStatus === [] ? null : max($cacheStatus),
        ],
    ];
}
