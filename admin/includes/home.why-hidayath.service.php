<?php

declare(strict_types=1);

require_once __DIR__ . '/home.why-hidayath.repository.php';

function adminHomeWhyHidayathTranslations(string $language): array
{
    $translations = [
        'en' => [
            'page_title' => 'Why Hidayath Deccan',
            'page_description' => 'Manage the bilingual value proposition and six fixed strengths shown on the homepage.',
            'translations' => 'Translations',
            'strengths' => 'Strengths',
            'enabled' => 'Enabled',
            'published' => 'Published',
            'draft' => 'Draft',
            'inactive' => 'Inactive',
            'section_content' => 'Section content',
            'section_description' => 'Edit the English and Arabic section copy. Showcase imagery is reused from Business Divisions.',
            'english' => 'English',
            'arabic' => 'Arabic',
            'kicker' => 'Kicker',
            'headline' => 'Headline',
            'introduction' => 'Introduction',
            'visual_eyebrow' => 'Visual eyebrow',
            'visual_label' => 'Visual label',
            'save_section' => 'Save section content',
            'section_updated' => 'Why section content updated successfully.',
            'strengths_description' => 'The six fixed keys are connected to the approved homepage icons and cannot be changed.',
            'item_key' => 'Item key',
            'title' => 'Title',
            'description' => 'Description',
            'display_order' => 'Display order',
            'status' => 'Status',
            'save_strength' => 'Save strength',
            'strength_updated' => 'Strength updated successfully.',
            'load_failed' => 'Why Hidayath Deccan CMS is unavailable',
            'load_failed_description' => 'The section data could not be loaded.',
            'save_failed' => 'The changes could not be saved. Please try again.',
            'required' => 'This field is required.',
            'too_long' => 'This value is too long.',
            'invalid' => 'This value is invalid.',
            'publish_permission_required' => 'Publishing changes require website.publish permission.',
            'read_only' => 'You have view-only access.',
        ],
        'ar' => [
            'page_title' => 'لماذا هداية الدكن',
            'page_description' => 'إدارة عرض القيمة ثنائي اللغة ونقاط القوة الست الثابتة في الصفحة الرئيسية.',
            'translations' => 'الترجمات',
            'strengths' => 'نقاط القوة',
            'enabled' => 'مفعّل',
            'published' => 'منشور',
            'draft' => 'مسودة',
            'inactive' => 'غير نشط',
            'section_content' => 'محتوى القسم',
            'section_description' => 'تعديل محتوى القسم باللغتين. تستخدم صور العرض وسائط قطاعات الأعمال.',
            'english' => 'الإنجليزية',
            'arabic' => 'العربية',
            'kicker' => 'العنوان التمهيدي',
            'headline' => 'العنوان الرئيسي',
            'introduction' => 'المقدمة',
            'visual_eyebrow' => 'العنوان المرئي التمهيدي',
            'visual_label' => 'العنوان المرئي',
            'save_section' => 'حفظ محتوى القسم',
            'section_updated' => 'تم تحديث محتوى قسم لماذا هداية الدكن بنجاح.',
            'strengths_description' => 'المفاتيح الستة ثابتة ومرتبطة بأيقونات الصفحة الرئيسية المعتمدة.',
            'item_key' => 'مفتاح العنصر',
            'title' => 'العنوان',
            'description' => 'الوصف',
            'display_order' => 'ترتيب العرض',
            'status' => 'الحالة',
            'save_strength' => 'حفظ نقطة القوة',
            'strength_updated' => 'تم تحديث نقطة القوة بنجاح.',
            'load_failed' => 'إدارة قسم لماذا هداية الدكن غير متاحة',
            'load_failed_description' => 'تعذر تحميل بيانات القسم.',
            'save_failed' => 'تعذر حفظ التغييرات. يرجى المحاولة مرة أخرى.',
            'required' => 'هذا الحقل مطلوب.',
            'too_long' => 'هذه القيمة طويلة جدًا.',
            'invalid' => 'هذه القيمة غير صالحة.',
            'publish_permission_required' => 'يتطلب تغيير حالة النشر صلاحية website.publish.',
            'read_only' => 'لديك صلاحية العرض فقط.',
        ],
    ];

    return $translations[$language] ?? $translations['en'];
}

function adminHomeWhyHidayathAllowedKeys(): array
{
    return [
        'saudi-market',
        'integrated-solutions',
        'quality-compliance',
        'technology-delivery',
        'reliable-execution',
        'partnership',
    ];
}

function adminHomeWhyHidayathAllowedStatuses(): array
{
    return ['DRAFT', 'PUBLISHED', 'INACTIVE'];
}

function adminHomeWhyHidayathTrim(mixed $value): string
{
    return trim(is_string($value) ? $value : '');
}

function adminHomeWhyHidayathLength(string $value): int
{
    return mb_strlen($value, 'UTF-8');
}

function adminHomeWhyHidayathDecodeExtra(mixed $value): array
{
    $value = adminHomeWhyHidayathTrim($value);
    if ($value === '') {
        return [];
    }

    try {
        $decoded = json_decode($value, true, 16, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        return [];
    }

    return is_array($decoded) ? $decoded : [];
}

function adminHomeWhyHidayathSectionFormValues(array $translations): array
{
    $values = [];
    foreach (['en', 'ar'] as $languageCode) {
        $translation = is_array($translations[$languageCode] ?? null)
            ? $translations[$languageCode]
            : [];
        $extra = adminHomeWhyHidayathDecodeExtra($translation['extra_json'] ?? null);

        $values[$languageCode] = [
            'kicker' => (string)($translation['kicker'] ?? ''),
            'headline' => (string)($translation['heading'] ?? ''),
            'introduction' => (string)($translation['body'] ?? ''),
            'visual_eyebrow' => (string)($extra['visual_eyebrow'] ?? ''),
            'visual_label' => (string)($extra['visual_label'] ?? ''),
        ];
    }

    return $values;
}

function adminHomeWhyHidayathValidateSection(array $post): array
{
    $values = [];
    $records = [];
    $errors = [];
    $limits = [
        'kicker' => 255,
        'headline' => 500,
        'introduction' => 5000,
        'visual_eyebrow' => 255,
        'visual_label' => 500,
    ];

    foreach (['en', 'ar'] as $languageCode) {
        $input = is_array($post['section'][$languageCode] ?? null)
            ? $post['section'][$languageCode]
            : [];

        foreach (array_keys($limits) as $field) {
            $values[$languageCode][$field] =
                adminHomeWhyHidayathTrim($input[$field] ?? '');

            if ($values[$languageCode][$field] === '') {
                $errors[$languageCode][$field] = 'required';
            } elseif (
                adminHomeWhyHidayathLength($values[$languageCode][$field])
                > $limits[$field]
            ) {
                $errors[$languageCode][$field] = 'too_long';
            }
        }

        $records[$languageCode] = [
            'kicker' => $values[$languageCode]['kicker'],
            'heading' => $values[$languageCode]['headline'],
            'body' => $values[$languageCode]['introduction'],
            'extra_json' => json_encode(
                [
                    'visual_eyebrow' => $values[$languageCode]['visual_eyebrow'],
                    'visual_label' => $values[$languageCode]['visual_label'],
                ],
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES |
                JSON_THROW_ON_ERROR
            ),
        ];
    }

    return ['values' => $values, 'records' => $records, 'errors' => $errors];
}

function adminHomeWhyHidayathItemFormValues(array $item): array
{
    $translations = is_array($item['translations'] ?? null)
        ? $item['translations']
        : [];

    return [
        'display_order' => (int)($item['display_order'] ?? 0),
        'is_enabled' => (int)($item['is_enabled'] ?? 0),
        'status' => (string)($item['status'] ?? 'DRAFT'),
        'en' => [
            'title' => (string)($translations['en']['title'] ?? ''),
            'description' => (string)($translations['en']['description'] ?? ''),
        ],
        'ar' => [
            'title' => (string)($translations['ar']['title'] ?? ''),
            'description' => (string)($translations['ar']['description'] ?? ''),
        ],
    ];
}

function adminHomeWhyHidayathValidateItem(
    array $post,
    array $existingItem,
    bool $canPublish
): array {
    $status = strtoupper(adminHomeWhyHidayathTrim($post['status'] ?? ''));
    $displayOrder = filter_var(
        $post['display_order'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0, 'max_range' => 100000]]
    );

    $values = [
        'display_order' => is_int($displayOrder) ? $displayOrder : 0,
        'is_enabled' => isset($post['is_enabled']) ? 1 : 0,
        'status' => $status,
        'en' => [],
        'ar' => [],
    ];
    $errors = [];

    if (!is_int($displayOrder)) {
        $errors['display_order'] = 'invalid';
    }
    if (!in_array($status, adminHomeWhyHidayathAllowedStatuses(), true)) {
        $errors['status'] = 'invalid';
    }

    $existingStatus = (string)($existingItem['status'] ?? 'DRAFT');
    if (
        $status !== $existingStatus
        && ($status === 'PUBLISHED' || $existingStatus === 'PUBLISHED')
        && !$canPublish
    ) {
        $errors['status'] = 'publish_permission_required';
    }

    foreach (['en', 'ar'] as $languageCode) {
        $input = is_array($post['translation'][$languageCode] ?? null)
            ? $post['translation'][$languageCode]
            : [];

        foreach (['title' => 500, 'description' => 5000] as $field => $limit) {
            $values[$languageCode][$field] =
                adminHomeWhyHidayathTrim($input[$field] ?? '');

            if ($values[$languageCode][$field] === '') {
                $errors['translation'][$languageCode][$field] = 'required';
            } elseif (
                adminHomeWhyHidayathLength($values[$languageCode][$field]) > $limit
            ) {
                $errors['translation'][$languageCode][$field] = 'too_long';
            }
        }
    }

    return [
        'values' => $values,
        'errors' => $errors,
        'record' => [
            'display_order' => $values['display_order'],
            'is_enabled' => $values['is_enabled'],
            'status' => $values['status'],
        ],
        'translations' => [
            'en' => $values['en'],
            'ar' => $values['ar'],
        ],
    ];
}

function adminHomeWhyHidayathBuildView(PDO $pdo): array
{
    $section = adminHomeWhyHidayathRepositorySection($pdo);
    if ($section === null) {
        return [
            'found' => false,
            'section' => null,
            'translations' => [],
            'items' => [],
            'summary' => ['translations' => 0, 'strengths' => 0, 'enabled' => 0, 'published' => 0],
        ];
    }

    $sectionId = (int)$section['id'];
    $translations =
        adminHomeWhyHidayathRepositorySectionTranslations($pdo, $sectionId);
    $items = [];
    $summary = [
        'translations' => count($translations),
        'strengths' => 0,
        'enabled' => 0,
        'published' => 0,
    ];

    foreach (adminHomeWhyHidayathRepositoryItems($pdo, $sectionId) as $item) {
        if (!in_array((string)$item['item_key'], adminHomeWhyHidayathAllowedKeys(), true)) {
            continue;
        }

        $item['translations'] =
            adminHomeWhyHidayathRepositoryItemTranslations($pdo, (int)$item['id']);
        $items[] = $item;
        $summary['strengths']++;
        $summary['enabled'] += (int)$item['is_enabled'] === 1 ? 1 : 0;
        $summary['published'] += (string)$item['status'] === 'PUBLISHED' ? 1 : 0;
    }

    return [
        'found' => true,
        'section' => $section,
        'translations' => $translations,
        'items' => $items,
        'summary' => $summary,
    ];
}
