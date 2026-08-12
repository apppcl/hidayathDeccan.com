<?php

declare(strict_types=1);

require_once __DIR__ . '/home.team.repository.php';
require_once __DIR__ . '/employees.service.php';

function adminHomeTeamTranslations(string $language): array
{
    $translations = [
        'en' => [
            'page_title' => 'Team Showcase',
            'page_description' => 'Manage the bilingual homepage Team heading and section visibility. Employee details remain in the employee manager.',
            'home_cms' => 'Home CMS',
            'back_home' => 'Back to Home CMS',
            'view_section' => 'View public section',
            'section_content' => 'Section content',
            'section_description' => 'Edit the English and Arabic Team introduction and public section configuration.',
            'english' => 'English',
            'arabic' => 'Arabic',
            'kicker' => 'Kicker',
            'heading' => 'Heading',
            'description' => 'Description',
            'enabled' => 'Enabled',
            'disabled' => 'Disabled',
            'status' => 'Status',
            'published' => 'Published',
            'draft' => 'Draft',
            'inactive' => 'Inactive',
            'display_limit' => 'Display limit',
            'display_limit_hint' => 'Use 0 for unlimited. Allowed range: 0–50.',
            'carousel_speed' => 'Carousel speed',
            'carousel_speed_hint' => 'Movement speed for the homepage Team marquee.',
            'carousel_speed_1' => '1 — Very Slow',
            'carousel_speed_2' => '2 — Slow',
            'carousel_speed_3' => '3 — Normal',
            'carousel_speed_4' => '4 — Fast',
            'carousel_speed_5' => '5 — Very Fast',
            'unlimited' => 'Unlimited',
            'save' => 'Save Team section',
            'updated' => 'Team section updated successfully.',
            'eligible_employees' => 'Eligible homepage employees',
            'missing_arabic_names' => 'Missing Arabic names',
            'missing_photos' => 'Missing photos',
            'configured_limit' => 'Configured display limit',
            'employee_preview' => 'Homepage employee preview',
            'employee_preview_description' => 'Read-only preview using the existing employee homepage visibility and ordering fields.',
            'manage_employees' => 'Manage employees',
            'edit_employee' => 'Edit employee',
            'open_profile' => 'Open public profile',
            'homepage_order' => 'Homepage order',
            'department' => 'Department',
            'designation' => 'Designation',
            'profile_available' => 'Profile available',
            'profile_unavailable' => 'Profile unavailable',
            'no_employees' => 'No eligible homepage employees were found.',
            'employee_preview_denied' => 'Employee preview requires employees.view permission.',
            'read_only' => 'You have view-only access.',
            'publish_read_only' => 'Enabled and publication status require website.publish permission.',
            'load_failed' => 'Team Showcase management is unavailable',
            'load_failed_description' => 'The Team section data could not be loaded.',
            'save_failed' => 'The changes could not be saved. Please try again.',
            'required' => 'This field is required.',
            'too_long' => 'This value is too long.',
            'invalid' => 'This value is invalid.',
            'publish_permission_required' => 'This change requires website.publish permission.',
            'not_available' => 'Not available',
        ],
        'ar' => [
            'page_title' => 'عرض الفريق',
            'page_description' => 'إدارة عنوان قسم الفريق ثنائي اللغة وحالة ظهوره. تبقى بيانات الموظفين ضمن مدير الموظفين.',
            'home_cms' => 'إدارة الصفحة الرئيسية',
            'back_home' => 'العودة إلى إدارة الرئيسية',
            'view_section' => 'عرض القسم العام',
            'section_content' => 'محتوى القسم',
            'section_description' => 'تعديل مقدمة قسم الفريق بالإنجليزية والعربية وإعدادات ظهوره العامة.',
            'english' => 'الإنجليزية',
            'arabic' => 'العربية',
            'kicker' => 'العنوان التمهيدي',
            'heading' => 'العنوان',
            'description' => 'الوصف',
            'enabled' => 'مفعّل',
            'disabled' => 'غير مفعّل',
            'status' => 'الحالة',
            'published' => 'منشور',
            'draft' => 'مسودة',
            'inactive' => 'غير نشط',
            'display_limit' => 'حد العرض',
            'display_limit_hint' => 'استخدم 0 لعرض الجميع. النطاق المسموح: 0–50.',
            'carousel_speed' => 'سرعة الحركة',
            'carousel_speed_hint' => 'سرعة حركة شريط موظفي الصفحة الرئيسية.',
            'carousel_speed_1' => '1 — بطيء جدًا',
            'carousel_speed_2' => '2 — بطيء',
            'carousel_speed_3' => '3 — طبيعي',
            'carousel_speed_4' => '4 — سريع',
            'carousel_speed_5' => '5 — سريع جدًا',
            'unlimited' => 'غير محدود',
            'save' => 'حفظ قسم الفريق',
            'updated' => 'تم تحديث قسم الفريق بنجاح.',
            'eligible_employees' => 'الموظفون المؤهلون للرئيسية',
            'missing_arabic_names' => 'أسماء عربية مفقودة',
            'missing_photos' => 'صور مفقودة',
            'configured_limit' => 'حد العرض المحدد',
            'employee_preview' => 'معاينة موظفي الرئيسية',
            'employee_preview_description' => 'معاينة للقراءة فقط تستخدم إعدادات ظهور الموظفين وترتيبهم الحالية.',
            'manage_employees' => 'إدارة الموظفين',
            'edit_employee' => 'تعديل الموظف',
            'open_profile' => 'فتح الملف العام',
            'homepage_order' => 'ترتيب الرئيسية',
            'department' => 'القسم',
            'designation' => 'المسمى الوظيفي',
            'profile_available' => 'الملف متاح',
            'profile_unavailable' => 'الملف غير متاح',
            'no_employees' => 'لا يوجد موظفون مؤهلون للظهور في الرئيسية.',
            'employee_preview_denied' => 'تتطلب معاينة الموظفين صلاحية employees.view.',
            'read_only' => 'لديك صلاحية العرض فقط.',
            'publish_read_only' => 'يتطلب التفعيل وحالة النشر صلاحية website.publish.',
            'load_failed' => 'إدارة عرض الفريق غير متاحة',
            'load_failed_description' => 'تعذر تحميل بيانات قسم الفريق.',
            'save_failed' => 'تعذر حفظ التغييرات. يرجى المحاولة مرة أخرى.',
            'required' => 'هذا الحقل مطلوب.',
            'too_long' => 'هذه القيمة طويلة جدًا.',
            'invalid' => 'هذه القيمة غير صالحة.',
            'publish_permission_required' => 'يتطلب هذا التغيير صلاحية website.publish.',
            'not_available' => 'غير متاح',
        ],
    ];

    return $translations[$language] ?? $translations['en'];
}

function adminHomeTeamDecodeDisplayLimit(mixed $settingsJson): int
{
    $raw = trim(is_string($settingsJson) ? $settingsJson : '');
    if ($raw === '') {
        return 0;
    }

    try {
        $settings = json_decode($raw, true, 8, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        return 0;
    }

    $displayLimit = is_array($settings)
        ? filter_var(
            $settings['display_limit'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0, 'max_range' => 50]]
        )
        : false;

    return is_int($displayLimit) ? $displayLimit : 0;
}

function adminHomeTeamDecodeCarouselSpeed(mixed $settingsJson): int
{
    $raw = trim(is_string($settingsJson) ? $settingsJson : '');
    if ($raw === '') {
        return 3;
    }

    try {
        $settings = json_decode($raw, true, 8, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        return 3;
    }

    $carouselSpeed = is_array($settings)
        ? filter_var(
            $settings['carousel_speed'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 5]]
        )
        : false;

    return is_int($carouselSpeed) ? $carouselSpeed : 3;
}

function adminHomeTeamSettingsArray(mixed $settingsJson): array
{
    $raw = trim(is_string($settingsJson) ? $settingsJson : '');
    if ($raw === '') {
        return [];
    }

    try {
        $settings = json_decode($raw, true, 8, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        return [];
    }

    return is_array($settings) ? $settings : [];
}

function adminHomeTeamMergeSettings(array $existingSettings, int $displayLimit, int $carouselSpeed): string
{
    $settings = $existingSettings;
    $settings['display_limit'] = $displayLimit;
    $settings['carousel_speed'] = $carouselSpeed;

    return json_encode(
        $settings,
        JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES
    );
}

function adminHomeTeamFormValues(array $section, array $translations): array
{
    $values = [
        'is_enabled' => (int)($section['is_enabled'] ?? 0),
        'status' => (string)($section['status'] ?? 'DRAFT'),
        'display_limit' => adminHomeTeamDecodeDisplayLimit(
            $section['settings_json'] ?? null
        ),
        'carousel_speed' => adminHomeTeamDecodeCarouselSpeed(
            $section['settings_json'] ?? null
        ),
        'translations' => [],
    ];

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

function adminHomeTeamValidate(
    array $post,
    array $currentSection,
    bool $canPublish
): array {
    $errors = [];
    $values = [
        'is_enabled' => (int)($currentSection['is_enabled'] ?? 0),
        'status' => (string)($currentSection['status'] ?? 'DRAFT'),
        'display_limit' => 0,
        'carousel_speed' => 3,
        'translations' => [],
    ];

    $displayLimit = filter_var(
        $post['display_limit'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0, 'max_range' => 50]]
    );
    if (!is_int($displayLimit)) {
        $errors['display_limit'] = 'invalid';
    } else {
        $values['display_limit'] = $displayLimit;
    }

    $carouselSpeed = filter_var(
        $post['carousel_speed'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 5]]
    );
    if (!is_int($carouselSpeed)) {
        $errors['carousel_speed'] = 'invalid';
    } else {
        $values['carousel_speed'] = $carouselSpeed;
    }

    $requestedStatus = strtoupper(trim((string)($post['status'] ?? '')));
    $requestedEnabled = isset($post['is_enabled']) ? 1 : 0;
    if ($canPublish) {
        $values['status'] = $requestedStatus;
        $values['is_enabled'] = $requestedEnabled;

        if (!in_array($requestedStatus, ['DRAFT', 'PUBLISHED', 'INACTIVE'], true)) {
            $errors['status'] = 'invalid';
        }
    } else {
        if (
            array_key_exists('status', $post)
            && $requestedStatus !== $values['status']
        ) {
            $errors['status'] = 'publish_permission_required';
        }
        if (
            array_key_exists('is_enabled', $post)
            && $requestedEnabled !== $values['is_enabled']
        ) {
            $errors['is_enabled'] = 'publish_permission_required';
        }
    }

    $limits = [
        'kicker' => 255,
        'heading' => 500,
        'description' => 500,
    ];
    foreach (['en', 'ar'] as $languageCode) {
        $input = is_array($post['translations'][$languageCode] ?? null)
            ? $post['translations'][$languageCode]
            : [];

        foreach ($limits as $field => $maximum) {
            $value = trim((string)($input[$field] ?? ''));
            $values['translations'][$languageCode][$field] = $value;

            if ($value === '') {
                $errors['translations'][$languageCode][$field] = 'required';
            } elseif (mb_strlen($value, 'UTF-8') > $maximum) {
                $errors['translations'][$languageCode][$field] = 'too_long';
            }
        }
    }

    $settingsJson = adminHomeTeamMergeSettings(
        adminHomeTeamSettingsArray($currentSection['settings_json'] ?? null),
        $values['display_limit'],
        $values['carousel_speed']
    );

    return [
        'values' => $values,
        'errors' => $errors,
        'section' => [
            'is_enabled' => $values['is_enabled'],
            'status' => $values['status'],
            'settings_json' => $settingsJson,
        ],
        'translations' => $values['translations'],
    ];
}

function adminHomeTeamBuildView(
    PDO $pdo,
    bool $canViewEmployees,
    string $language
): array
{
    $section = adminHomeTeamRepositorySection($pdo);
    if ($section === null) {
        return [
            'found' => false,
            'section' => null,
            'translations' => [],
            'employees' => [],
            'summary' => [],
        ];
    }

    $translations = adminHomeTeamRepositoryTranslations(
        $pdo,
        (int)$section['id']
    );
    $employees = [];
    $summary = [
        'eligible_employees' => null,
        'missing_arabic_names' => null,
        'missing_photos' => null,
        'configured_limit' => adminHomeTeamDecodeDisplayLimit(
            $section['settings_json'] ?? null
        ),
    ];

    if ($canViewEmployees) {
        foreach (adminHomeTeamRepositoryEligibleEmployees($pdo) as $employee) {
            $slug = trim((string)($employee['public_slug'] ?? ''));
            if (preg_match('/\A[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\z/', $slug) !== 1) {
                continue;
            }

            $employee['photo_url'] = adminEmployeeSafePhotoUrl($employee);
            $employee['profile_url'] = adminEmployeePublicProfileUrl(
                $slug,
                $language === 'ar' ? 'ar' : 'en'
            );
            $employees[] = $employee;
        }

        $summary['eligible_employees'] = count($employees);
        $summary['missing_arabic_names'] = count(array_filter(
            $employees,
            static fn (array $employee): bool =>
                trim((string)($employee['display_name_ar'] ?? '')) === ''
        ));
        $summary['missing_photos'] = count(array_filter(
            $employees,
            static fn (array $employee): bool =>
                !is_string($employee['photo_url'] ?? null)
                || $employee['photo_url'] === ''
        ));
    }

    return [
        'found' => true,
        'section' => $section,
        'translations' => $translations,
        'employees' => $employees,
        'summary' => $summary,
    ];
}
