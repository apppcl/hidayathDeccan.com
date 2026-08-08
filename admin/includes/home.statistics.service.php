<?php

declare(strict_types=1);

require_once __DIR__ . '/home.statistics.repository.php';

const ADMIN_HOME_STATISTICS_VALUE_MAX_LENGTH = 30;
const ADMIN_HOME_STATISTICS_SUFFIX_MAX_LENGTH = 10;
const ADMIN_HOME_STATISTICS_LABEL_MAX_LENGTH = 255;

function adminHomeStatisticsTranslations(
    string $language
): array {
    if ($language === 'ar') {
        return [
            'statistics_manager' => 'إدارة الإحصائيات',
            'statistics' => 'الإحصائيات',
            'intro' => 'إدارة مؤشرات الشركة المعروضة في الصفحة الرئيسية.',
            'back_home' => 'العودة إلى الصفحة الرئيسية',
            'public_homepage' => 'عرض الموقع',
            'item_key' => 'المفتاح',
            'value' => 'القيمة',
            'suffix' => 'اللاحقة',
            'icon' => 'الأيقونة',
            'display_order' => 'ترتيب العرض',
            'status' => 'الحالة',
            'enabled' => 'مفعّل',
            'label_en' => 'التسمية الإنجليزية',
            'label_ar' => 'التسمية العربية',
            'save' => 'حفظ الإحصائية',
            'preview' => 'معاينة',
            'status_draft' => 'مسودة',
            'status_published' => 'منشور',
            'status_inactive' => 'غير نشط',
            'yes' => 'نعم',
            'no' => 'لا',
            'load_failed' => 'تعذر تحميل الإحصائيات',
            'load_failed_description' => 'تعذر تحميل بيانات الإحصائيات حالياً.',
            'updated' => 'تم تحديث الإحصائية بنجاح.',
            'validation_error' => 'يرجى مراجعة الحقول المحددة.',
            'required' => 'هذا الحقل مطلوب.',
            'invalid_value' => 'قيمة الإحصائية غير صالحة.',
            'invalid_suffix' => 'لاحقة الإحصائية غير صالحة.',
            'invalid_icon' => 'الأيقونة المحددة غير صالحة.',
            'invalid_order' => 'ترتيب العرض غير صالح.',
            'invalid_status' => 'حالة النشر غير صالحة.',
            'invalid_item' => 'لم يتم العثور على الإحصائية المحددة.',
            'publish_permission_required' => 'تتطلب هذه العملية صلاحية النشر.',
            'label_too_long' => 'التسمية طويلة جداً.',
            'save_failed' => 'تعذر حفظ الإحصائية. يرجى المحاولة مرة أخرى.',
        ];
    }

    return [
        'statistics_manager' => 'Statistics Manager',
        'statistics' => 'Statistics',
        'intro' => 'Manage the company metrics displayed on the Home page.',
        'back_home' => 'Back to Home CMS',
        'public_homepage' => 'View website',
        'item_key' => 'Item key',
        'value' => 'Value',
        'suffix' => 'Suffix',
        'icon' => 'Icon',
        'display_order' => 'Display order',
        'status' => 'Status',
        'enabled' => 'Enabled',
        'label_en' => 'English label',
        'label_ar' => 'Arabic label',
        'save' => 'Save statistic',
        'preview' => 'Preview',
        'status_draft' => 'Draft',
        'status_published' => 'Published',
        'status_inactive' => 'Inactive',
        'yes' => 'Yes',
        'no' => 'No',
        'load_failed' => 'Statistics could not be loaded',
        'load_failed_description' => 'The Statistics CMS data could not be loaded right now.',
        'updated' => 'Statistic updated successfully.',
        'validation_error' => 'Please review the highlighted fields.',
        'required' => 'This field is required.',
        'invalid_value' => 'The statistic value is invalid.',
        'invalid_suffix' => 'The statistic suffix is invalid.',
        'invalid_icon' => 'The selected icon is invalid.',
        'invalid_order' => 'The display order is invalid.',
        'invalid_status' => 'The publication status is invalid.',
        'invalid_item' => 'The selected statistic was not found.',
        'publish_permission_required' => 'This change requires publishing permission.',
        'label_too_long' => 'The label is too long.',
        'save_failed' => 'The statistic could not be saved. Please try again.',
    ];
}

function adminHomeStatisticsAllowedIcons(): array
{
    return [
        'experience',
        'projects',
        'clients',
        'employees',
        'divisions',
        'support',
    ];
}

function adminHomeStatisticsDecodeSettings(
    mixed $raw
): array {
    if (!is_string($raw) || trim($raw) === '') {
        throw new RuntimeException(
            'Statistics settings are missing.'
        );
    }

    $settings = json_decode(
        $raw,
        true
    );

    if (
        !is_array($settings)
        || !array_key_exists('value', $settings)
        || !array_key_exists('suffix', $settings)
        || !array_key_exists('icon_key', $settings)
    ) {
        throw new RuntimeException(
            'Statistics settings JSON is invalid.'
        );
    }

    $allowedKeys = [
        'value',
        'suffix',
        'icon_key',
    ];

    if (
        array_diff(
            array_keys($settings),
            $allowedKeys
        ) !== []
    ) {
        throw new RuntimeException(
            'Statistics settings JSON contains unsupported fields.'
        );
    }

    return [
        'value' => (string)$settings['value'],
        'suffix' => (string)$settings['suffix'],
        'icon_key' => (string)$settings['icon_key'],
    ];
}

function adminHomeStatisticsValidateText(
    mixed $value,
    int $maximumLength,
    bool $required
): array {
    $value = is_string($value)
        ? trim($value)
        : '';

    if ($required && $value === '') {
        return [
            'value' => $value,
            'error' => 'required',
        ];
    }

    $length = function_exists('mb_strlen')
        ? mb_strlen($value, 'UTF-8')
        : strlen($value);

    if ($length > $maximumLength) {
        return [
            'value' => $value,
            'error' => 'too_long',
        ];
    }

    if (
        $value !== strip_tags($value)
        || str_contains($value, '<')
        || str_contains($value, '>')
    ) {
        return [
            'value' => $value,
            'error' => 'invalid',
        ];
    }

    return [
        'value' => $value,
        'error' => null,
    ];
}

function adminHomeStatisticsValidateForm(
    array $post,
    string $existingStatus,
    bool $canPublish
): array {
    $errors = [];

    $value = adminHomeStatisticsValidateText(
        $post['value'] ?? '',
        ADMIN_HOME_STATISTICS_VALUE_MAX_LENGTH,
        true
    );

    if ($value['error'] !== null) {
        $errors['value'] =
            $value['error'] === 'required'
                ? 'required'
                : 'invalid_value';
    }

    $suffix = adminHomeStatisticsValidateText(
        $post['suffix'] ?? '',
        ADMIN_HOME_STATISTICS_SUFFIX_MAX_LENGTH,
        false
    );

    if ($suffix['error'] !== null) {
        $errors['suffix'] =
            'invalid_suffix';
    }

    $labelEn = adminHomeStatisticsValidateText(
        $post['label_en'] ?? '',
        ADMIN_HOME_STATISTICS_LABEL_MAX_LENGTH,
        true
    );

    if ($labelEn['error'] !== null) {
        $errors['label_en'] =
            $labelEn['error'] === 'required'
                ? 'required'
                : 'label_too_long';
    }

    $labelAr = adminHomeStatisticsValidateText(
        $post['label_ar'] ?? '',
        ADMIN_HOME_STATISTICS_LABEL_MAX_LENGTH,
        true
    );

    if ($labelAr['error'] !== null) {
        $errors['label_ar'] =
            $labelAr['error'] === 'required'
                ? 'required'
                : 'label_too_long';
    }

    $iconKey = is_string($post['icon_key'] ?? null)
        ? trim($post['icon_key'])
        : '';

    if (
        !in_array(
            $iconKey,
            adminHomeStatisticsAllowedIcons(),
            true
        )
    ) {
        $errors['icon_key'] =
            'invalid_icon';
    }

    $displayOrder = filter_var(
        $post['display_order'] ?? null,
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 1,
                'max_range' => 9999,
            ],
        ]
    );

    if (!is_int($displayOrder)) {
        $errors['display_order'] =
            'invalid_order';
    }

    $status = is_string($post['status'] ?? null)
        ? strtoupper(trim($post['status']))
        : '';

    if (
        !in_array(
            $status,
            [
                'DRAFT',
                'PUBLISHED',
                'INACTIVE',
            ],
            true
        )
    ) {
        $errors['status'] =
            'invalid_status';
    }

    if (
        $status !== ''
        && $status !== $existingStatus
        && (
            $status === 'PUBLISHED'
            || $existingStatus === 'PUBLISHED'
        )
        && !$canPublish
    ) {
        $errors['status'] =
            'publish_permission_required';
    }

    $isEnabled =
        isset($post['is_enabled'])
        && (string)$post['is_enabled'] === '1'
            ? 1
            : 0;

    $settingsJson = null;

    if ($errors === []) {
        $settingsJson = json_encode(
            [
                'value' => $value['value'],
                'suffix' => $suffix['value'],
                'icon_key' => $iconKey,
            ],
            JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
            | JSON_THROW_ON_ERROR
        );
    }

    return [
        'errors' => $errors,
        'record' => [
            'display_order' =>
                is_int($displayOrder)
                    ? $displayOrder
                    : 0,
            'is_enabled' => $isEnabled,
            'status' => $status,
            'settings_json' => $settingsJson,
        ],
        'translations' => [
            'en' => [
                'label' => $labelEn['value'],
            ],
            'ar' => [
                'label' => $labelAr['value'],
            ],
        ],
        'values' => [
            'value' => $value['value'],
            'suffix' => $suffix['value'],
            'icon_key' => $iconKey,
            'display_order' =>
                is_int($displayOrder)
                    ? (string)$displayOrder
                    : (string)(
                        $post['display_order']
                        ?? ''
                    ),
            'is_enabled' =>
                (string)$isEnabled,
            'status' => $status,
            'label_en' =>
                $labelEn['value'],
            'label_ar' =>
                $labelAr['value'],
        ],
    ];
}

function adminHomeStatisticsBuildView(
    PDO $pdo
): array {
    $section =
        adminHomeStatisticsRepositorySection(
            $pdo
        );

    if ($section === null) {
        return [
            'found' => false,
            'section' => null,
            'items' => [],
        ];
    }

    $sectionId =
        (int)$section['id'];

    $items = [];

    foreach (
        adminHomeStatisticsRepositoryItems(
            $pdo,
            $sectionId
        )
        as $item
    ) {
        $itemId =
            (int)$item['id'];

        $translations =
            adminHomeStatisticsRepositoryTranslations(
                $pdo,
                $itemId
            );

        if (
            !isset(
                $translations['en'],
                $translations['ar']
            )
        ) {
            throw new RuntimeException(
                'Statistics translation set is incomplete.'
            );
        }

        $settings =
            adminHomeStatisticsDecodeSettings(
                $item['settings_json'] ?? null
            );

        $items[] = array_merge(
            $item,
            [
                'settings' => $settings,
                'translations' =>
                    $translations,
            ]
        );
    }

    return [
        'found' => true,
        'section' => $section,
        'items' => $items,
    ];
}
