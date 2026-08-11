<?php

declare(strict_types=1);

require_once __DIR__ . '/home.business-divisions.repository.php';

function adminHomeBusinessDivisionsTranslations(
    string $language
): array {
    $translations = [
        'en' => [
            'page_title' => 'Business Divisions',
            'page_description' =>
                'Manage the ten business divisions displayed on the Home page.',
            'items' => 'Business Divisions',
            'division' => 'Division',
            'english' => 'English',
            'arabic' => 'Arabic',
            'title' => 'Title',
            'description' => 'Description',
            'button_label' => 'Button label',
            'button_url' => 'Button URL',
            'alt_text' => 'Image alt text',
            'display_order' => 'Display order',
            'enabled' => 'Enabled',
            'status' => 'Status',
            'image' => 'Image',
            'replace_image' => 'Replace image',
            'upload_image' => 'Upload image',
            'save_division' => 'Save division',
            'published' => 'Published',
            'draft' => 'Draft',
            'inactive' => 'Inactive',
            'media_missing' => 'Image not uploaded',
            'division_updated' =>
                'Business Division updated successfully.',
            'save_failed' =>
                'Unable to save the Business Division.',
            'invalid_division' =>
                'The selected Business Division is invalid.',
            'publish_permission_required' =>
                'Publishing requires website.publish permission.',
            'media_manage_required' =>
                'Image upload or replacement requires media.manage permission.',
            'load_failed' =>
                'Unable to load Business Divisions.',
            'load_failed_description' =>
                'The Business Divisions CMS data could not be loaded.',
        ],
        'ar' => [
            'page_title' => 'قطاعات الأعمال',
            'page_description' =>
                'إدارة قطاعات الأعمال العشرة المعروضة في الصفحة الرئيسية.',
            'items' => 'قطاعات الأعمال',
            'division' => 'القطاع',
            'english' => 'الإنجليزية',
            'arabic' => 'العربية',
            'title' => 'العنوان',
            'description' => 'الوصف',
            'button_label' => 'نص الزر',
            'button_url' => 'رابط الزر',
            'alt_text' => 'النص البديل للصورة',
            'display_order' => 'ترتيب العرض',
            'enabled' => 'مفعّل',
            'status' => 'الحالة',
            'image' => 'الصورة',
            'replace_image' => 'استبدال الصورة',
            'upload_image' => 'رفع صورة',
            'save_division' => 'حفظ القطاع',
            'published' => 'منشور',
            'draft' => 'مسودة',
            'inactive' => 'غير نشط',
            'media_missing' => 'لم يتم رفع الصورة',
            'division_updated' =>
                'تم تحديث قطاع الأعمال بنجاح.',
            'save_failed' =>
                'تعذر حفظ قطاع الأعمال.',
            'invalid_division' =>
                'قطاع الأعمال المحدد غير صالح.',
            'publish_permission_required' =>
                'يتطلب النشر صلاحية website.publish.',
            'media_manage_required' =>
                'يتطلب رفع الصورة أو استبدالها صلاحية media.manage.',
            'load_failed' =>
                'تعذر تحميل قطاعات الأعمال.',
            'load_failed_description' =>
                'تعذر تحميل بيانات إدارة قطاعات الأعمال.',
        ],
    ];

    return $translations[$language] ??
        $translations['en'];
}

function adminHomeBusinessDivisionsAllowedStatuses(): array
{
    return [
        'DRAFT',
        'PUBLISHED',
        'INACTIVE',
    ];
}

function adminHomeBusinessDivisionsTrim(
    mixed $value
): string {
    return trim(
        is_scalar($value)
            ? (string)$value
            : ''
    );
}

function adminHomeBusinessDivisionsDecodeSettings(
    mixed $json
): array {
    if (!is_string($json) || trim($json) === '') {
        return [];
    }

    try {
        $decoded = json_decode(
            $json,
            true,
            16,
            JSON_THROW_ON_ERROR
        );
    } catch (JsonException) {
        return [];
    }

    return is_array($decoded)
        ? $decoded
        : [];
}

function adminHomeBusinessDivisionsSlug(
    array $item
): string {
    $settings =
        adminHomeBusinessDivisionsDecodeSettings(
            $item['settings_json'] ?? null
        );

    $slug = adminHomeBusinessDivisionsTrim(
        $settings['slug'] ??
        $item['item_key'] ??
        ''
    );

    if (
        $slug === '' ||
        preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug) !== 1
    ) {
        return '';
    }

    return $slug;
}

function adminHomeBusinessDivisionsValidateText(
    mixed $value,
    int $maximumLength,
    bool $required = true
): ?string {
    $text =
        adminHomeBusinessDivisionsTrim(
            $value
        );

    if ($required && $text === '') {
        return 'required';
    }

    if (
        $text !== '' &&
        mb_strlen($text, 'UTF-8') > $maximumLength
    ) {
        return 'too_long';
    }

    return null;
}

function adminHomeBusinessDivisionsValidateUrl(
    mixed $value
): ?string {
    $url =
        adminHomeBusinessDivisionsTrim(
            $value
        );

    if ($url === '') {
        return 'required';
    }

    if (mb_strlen($url, 'UTF-8') > 500) {
        return 'too_long';
    }

    if (
        !str_starts_with($url, '/') ||
        str_starts_with($url, '//')
    ) {
        return 'invalid_url';
    }

    return null;
}

function adminHomeBusinessDivisionsValidateForm(
    array $post,
    array $existingItem,
    bool $canPublish
): array {
    $existingStatus =
        (string)($existingItem['status'] ?? 'DRAFT');

    $values = [
        'item_id' =>
            (int)($post['item_id'] ?? 0),

        'display_order' =>
            (int)($post['display_order'] ?? 0),

        'is_enabled' =>
            isset($post['is_enabled'])
                ? 1
                : 0,

        'status' =>
            strtoupper(
                adminHomeBusinessDivisionsTrim(
                    $post['status'] ??
                    $existingStatus
                )
            ),

        'en' => [
            'title' =>
                adminHomeBusinessDivisionsTrim(
                    $post['title_en'] ?? ''
                ),
            'description' =>
                adminHomeBusinessDivisionsTrim(
                    $post['description_en'] ?? ''
                ),
            'button_label' =>
                adminHomeBusinessDivisionsTrim(
                    $post['button_label_en'] ?? ''
                ),
            'button_url' =>
                adminHomeBusinessDivisionsTrim(
                    $post['button_url_en'] ?? ''
                ),
            'alt_text' =>
                adminHomeBusinessDivisionsTrim(
                    $post['alt_text_en'] ?? ''
                ),
        ],

        'ar' => [
            'title' =>
                adminHomeBusinessDivisionsTrim(
                    $post['title_ar'] ?? ''
                ),
            'description' =>
                adminHomeBusinessDivisionsTrim(
                    $post['description_ar'] ?? ''
                ),
            'button_label' =>
                adminHomeBusinessDivisionsTrim(
                    $post['button_label_ar'] ?? ''
                ),
            'button_url' =>
                adminHomeBusinessDivisionsTrim(
                    $post['button_url_ar'] ?? ''
                ),
            'alt_text' =>
                adminHomeBusinessDivisionsTrim(
                    $post['alt_text_ar'] ?? ''
                ),
        ],
    ];

    $errors = [];

    if ($values['item_id'] < 1) {
        $errors['item_id'] = 'invalid';
    }

    if (
        $values['display_order'] < 0 ||
        $values['display_order'] > 100000
    ) {
        $errors['display_order'] = 'invalid';
    }

    if (
        !in_array(
            $values['status'],
            adminHomeBusinessDivisionsAllowedStatuses(),
            true
        )
    ) {
        $errors['status'] = 'invalid';
    }

    if (
        $values['status'] === 'PUBLISHED' &&
        $existingStatus !== 'PUBLISHED' &&
        !$canPublish
    ) {
        $errors['status'] =
            'publish_permission_required';
    }

    foreach (['en', 'ar'] as $languageCode) {
        $titleError =
            adminHomeBusinessDivisionsValidateText(
                $values[$languageCode]['title'],
                500
            );

        if ($titleError !== null) {
            $errors[
                "title_{$languageCode}"
            ] = $titleError;
        }

        $descriptionError =
            adminHomeBusinessDivisionsValidateText(
                $values[$languageCode]['description'],
                5000
            );

        if ($descriptionError !== null) {
            $errors[
                "description_{$languageCode}"
            ] = $descriptionError;
        }

        $buttonLabelError =
            adminHomeBusinessDivisionsValidateText(
                $values[$languageCode]['button_label'],
                255
            );

        if ($buttonLabelError !== null) {
            $errors[
                "button_label_{$languageCode}"
            ] = $buttonLabelError;
        }

        $buttonUrlError =
            adminHomeBusinessDivisionsValidateUrl(
                $values[$languageCode]['button_url']
            );

        if ($buttonUrlError !== null) {
            $errors[
                "button_url_{$languageCode}"
            ] = $buttonUrlError;
        }

        $altTextError =
            adminHomeBusinessDivisionsValidateText(
                $values[$languageCode]['alt_text'],
                500
            );

        if ($altTextError !== null) {
            $errors[
                "alt_text_{$languageCode}"
            ] = $altTextError;
        }
    }

    $slug =
        adminHomeBusinessDivisionsSlug(
            $existingItem
        );

    if ($slug === '') {
        $errors['_form'] =
            'invalid_division';
    }

    $record = [
        'display_order' =>
            $values['display_order'],

        'is_enabled' =>
            $values['is_enabled'],

        'status' =>
            $values['status'],

        'settings_json' =>
            json_encode(
                [
                    'slug' => $slug,
                ],
                JSON_UNESCAPED_SLASHES |
                JSON_UNESCAPED_UNICODE |
                JSON_THROW_ON_ERROR
            ),
    ];

    return [
        'values' => $values,
        'errors' => $errors,
        'record' => $record,
        'translations' => [
            'en' => $values['en'],
            'ar' => $values['ar'],
        ],
    ];
}

function adminHomeBusinessDivisionsItemFormValues(
    array $item
): array {
    $translations =
        is_array($item['translations'] ?? null)
            ? $item['translations']
            : [];

    return [
        'item_id' =>
            (int)($item['id'] ?? 0),

        'display_order' =>
            (int)($item['display_order'] ?? 0),

        'is_enabled' =>
            (int)($item['is_enabled'] ?? 0),

        'status' =>
            (string)($item['status'] ?? 'DRAFT'),

        'en' => [
            'title' =>
                (string)(
                    $translations['en']['title'] ??
                    ''
                ),
            'description' =>
                (string)(
                    $translations['en']['description'] ??
                    ''
                ),
            'button_label' =>
                (string)(
                    $translations['en']['button_label'] ??
                    ''
                ),
            'button_url' =>
                (string)(
                    $translations['en']['button_url'] ??
                    ''
                ),
            'alt_text' =>
                (string)(
                    $item['media']['alt_text_en'] ??
                    $translations['en']['alt_text'] ??
                    ''
                ),
        ],

        'ar' => [
            'title' =>
                (string)(
                    $translations['ar']['title'] ??
                    ''
                ),
            'description' =>
                (string)(
                    $translations['ar']['description'] ??
                    ''
                ),
            'button_label' =>
                (string)(
                    $translations['ar']['button_label'] ??
                    ''
                ),
            'button_url' =>
                (string)(
                    $translations['ar']['button_url'] ??
                    ''
                ),
            'alt_text' =>
                (string)(
                    $item['media']['alt_text_ar'] ??
                    $translations['ar']['alt_text'] ??
                    ''
                ),
        ],
    ];
}

function adminHomeBusinessDivisionsBuildView(
    PDO $pdo
): array {
    $section =
        adminHomeBusinessDivisionsRepositorySection(
            $pdo
        );

    if ($section === null) {
        return [
            'found' => false,
            'section' => null,
            'items' => [],
            'summary' => [
                'items' => 0,
                'published' => 0,
                'enabled' => 0,
                'media' => 0,
                'missing_media' => 0,
            ],
        ];
    }

    $sectionId =
        (int)$section['id'];

    $items =
        adminHomeBusinessDivisionsRepositoryItems(
            $pdo,
            $sectionId
        );

    $summary = [
        'items' => count($items),
        'published' => 0,
        'enabled' => 0,
        'media' => 0,
        'missing_media' => 0,
    ];

    foreach ($items as &$item) {
        $itemId =
            (int)$item['id'];

        $item['slug'] =
            adminHomeBusinessDivisionsSlug(
                $item
            );

        $item['translations'] =
            adminHomeBusinessDivisionsRepositoryTranslations(
                $pdo,
                $itemId
            );

        $item['media'] =
            adminHomeBusinessDivisionsRepositoryMedia(
                $pdo,
                $sectionId,
                $itemId
            );

        if (
            (string)$item['status'] ===
            'PUBLISHED'
        ) {
            $summary['published']++;
        }

        if ((int)$item['is_enabled'] === 1) {
            $summary['enabled']++;
        }

        if (is_array($item['media'])) {
            $summary['media']++;
        } else {
            $summary['missing_media']++;
        }
    }

    unset($item);

    return [
        'found' => true,
        'section' => $section,
        'items' => $items,
        'summary' => $summary,
    ];
}