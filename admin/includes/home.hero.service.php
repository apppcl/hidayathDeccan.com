<?php

declare(strict_types=1);

require_once __DIR__ . '/home.hero.repository.php';
require_once __DIR__ . '/home.service.php';
require_once __DIR__ . '/home.hero.media.service.php';

function adminHomeHeroTranslations(string $language): array
{
    $translations = [
        'en' => [
            'hero_manager' => 'Hero Manager',
            'hero_management' => 'Homepage Hero management',
            'intro' => 'Review the CMS content currently stored for the public homepage Hero.',
            'back_home' => 'Back to Home CMS',
            'public_homepage' => 'View public homepage',
            'read_only' => 'Read-only',
            'edit_mode' => 'Edit mode',
            'publish_mode' => 'Publishing enabled',
            'section_content' => 'Hero section content',
            'section_content_description' => 'Section-level heading, CTA and business-line configuration.',
            'scenes' => 'Hero scenes',
            'scenes_description' => 'Five carousel scenes currently stored in the CMS.',
            'scene' => 'Scene',
            'order' => 'Order',
            'status' => 'Status',
            'enabled' => 'Enabled',
            'published' => 'Published',
            'draft' => 'Draft',
            'inactive' => 'Inactive',
            'yes' => 'Yes',
            'no' => 'No',
            'english' => 'English',
            'arabic' => 'Arabic',
            'kicker' => 'Kicker',
            'heading' => 'Heading',
            'subheading' => 'Highlight',
            'body' => 'Description',
            'primary_cta' => 'Primary CTA',
            'business_lines' => 'Business lines',
            'business_lines_primary' => 'Primary business line',
            'business_lines_secondary' => 'Technology business line',
            'business_lines_help' => 'Separate each item with a comma. The two rows are preserved independently.',
            'secondary_cta' => 'Secondary CTA',
            'title' => 'Title',
            'description' => 'Description',
            'media' => 'Media',
            'main' => 'Main',
            'support_1' => 'Support 1',
            'support_2' => 'Support 2',
            'media_missing' => 'Media missing',
            'alt_text_en' => 'English alt text',
            'alt_text_ar' => 'Arabic alt text',
            'replace_image' => 'Replace Image',
            'save_media' => 'Save Media',
            'upload_hint' => 'JPEG, PNG or WebP • Max 5 MB • Securely converted to WebP',
            'media_updated' => 'Hero media updated successfully.',
            'media_manage_required' => 'Image replacement requires media management permission.',
            'upload_failed_error' => 'The selected image could not be uploaded.',
            'upload_invalid_error' => 'Please choose a valid image file.',
            'upload_type_error' => 'Use a JPEG, PNG, or WebP image.',
            'upload_decode_error' => 'The image file could not be decoded.',
            'image_processing_unavailable_error' => 'Image processing is unavailable on this server.',
            'image_processing_failed_error' => 'The image could not be converted to WebP.',
            'upload_storage_error' => 'The image could not be stored securely.',
            'not_available' => 'Not available',
            'section_missing' => 'Hero CMS section is missing',
            'section_missing_description' => 'The homepage Hero section could not be found in the CMS.',
            'load_failed' => 'Hero Manager is unavailable',
            'load_failed_description' => 'The Hero CMS data could not be loaded.',
            'future_editing' => 'Editing controls will be enabled after this data mapping is visually approved.',
            'cms_source' => 'CMS database source',
            'scenes_count' => 'Scenes',
            'translations_count' => 'Translations',
            'media_count' => 'Media',
            'edit_section' => 'Edit Hero content',
            'save_section' => 'Save Hero content',
            'section_updated' => 'Hero content updated successfully.',
            'validation_heading' => 'Please correct the highlighted Hero fields.',
            'required_error' => 'This field is required.',
            'too_long_error' => 'This value is too long.',
            'invalid_url_error' => 'Enter a valid URL or site-relative path.',
            'too_many_business_lines_error' => 'Use no more than 20 business lines.',
            'business_line_too_long_error' => 'Each business line must be 100 characters or fewer.',
            'save_failed_error' => 'The Hero content could not be saved. Please try again.',
            'edit_permission_required' => 'You do not have permission to edit website content.',
            'edit_scene' => 'Edit scene',
            'save_scene' => 'Save scene',
            'scene_updated' => 'Hero scene updated successfully.',
            'display_order' => 'Display order',
            'scene_status' => 'Scene status',
            'scene_enabled' => 'Enabled',
            'scene_disabled' => 'Disabled',
            'status_draft' => 'Draft',
            'status_published' => 'Published',
            'status_inactive' => 'Inactive',
            'invalid_order_error' => 'Enter a display order between 1 and 9999.',
            'invalid_status_error' => 'Select a valid scene status.',
            'invalid_scene_error' => 'The selected Hero scene is invalid.',
            'publish_permission_error' => 'Publishing or unpublishing requires website publishing permission.',
            'scene_save_failed_error' => 'The Hero scene could not be saved. Please try again.',
            'scene_content_help' => 'Edit text and publishing controls here. Replace Hero images below when needed.',
        ],
        'ar' => [
            'hero_manager' => 'إدارة الواجهة الرئيسية',
            'hero_management' => 'إدارة واجهة الصفحة الرئيسية',
            'intro' => 'مراجعة محتوى الواجهة الرئيسية المخزن حالياً في نظام إدارة المحتوى.',
            'back_home' => 'العودة إلى إدارة الرئيسية',
            'public_homepage' => 'عرض الصفحة الرئيسية',
            'read_only' => 'للعرض فقط',
            'edit_mode' => 'وضع التعديل',
            'publish_mode' => 'صلاحية النشر مفعّلة',
            'section_content' => 'محتوى الواجهة الرئيسية',
            'section_content_description' => 'العنوان الرئيسي وأزرار الإجراء وخطوط الأعمال.',
            'scenes' => 'مشاهد الواجهة',
            'scenes_description' => 'خمسة مشاهد للعرض المتحرك مخزنة حالياً في نظام إدارة المحتوى.',
            'scene' => 'المشهد',
            'order' => 'الترتيب',
            'status' => 'الحالة',
            'enabled' => 'مفعّل',
            'published' => 'منشور',
            'draft' => 'مسودة',
            'inactive' => 'غير نشط',
            'yes' => 'نعم',
            'no' => 'لا',
            'english' => 'الإنجليزية',
            'arabic' => 'العربية',
            'kicker' => 'التعريف',
            'heading' => 'العنوان',
            'subheading' => 'العنوان المميز',
            'body' => 'الوصف',
            'primary_cta' => 'الإجراء الرئيسي',
            'business_lines' => 'خطوط الأعمال',
            'business_lines_primary' => 'مجالات الأعمال الرئيسية',
            'business_lines_secondary' => 'مجالات التقنية والحلول',
            'business_lines_help' => 'افصل بين العناصر بفاصلة. يتم حفظ الصفين بشكل مستقل.',
            'secondary_cta' => 'الإجراء الثانوي',
            'title' => 'العنوان',
            'description' => 'الوصف',
            'media' => 'الصور',
            'main' => 'الرئيسية',
            'support_1' => 'دعم 1',
            'support_2' => 'دعم 2',
            'media_missing' => 'الصورة غير موجودة',
            'alt_text_en' => 'النص البديل بالإنجليزية',
            'alt_text_ar' => 'النص البديل بالعربية',
            'replace_image' => 'استبدال الصورة',
            'save_media' => 'حفظ الوسائط',
            'upload_hint' => 'JPEG أو PNG أو WebP • الحد الأقصى 5 ميغابايت • يتم تحويلها بشكل آمن إلى WebP',
            'media_updated' => 'تم تحديث صور الواجهة بنجاح.',
            'media_manage_required' => 'يتطلب استبدال الصورة صلاحية إدارة الوسائط.',
            'upload_failed_error' => 'تعذر رفع الصورة المحددة.',
            'upload_invalid_error' => 'يرجى اختيار ملف صورة صالح.',
            'upload_type_error' => 'استخدم صورة بصيغة JPEG أو PNG أو WebP.',
            'upload_decode_error' => 'تعذر قراءة ملف الصورة.',
            'image_processing_unavailable_error' => 'معالجة الصور غير متاحة على هذا الخادم.',
            'image_processing_failed_error' => 'تعذر تحويل الصورة إلى WebP.',
            'upload_storage_error' => 'تعذر تخزين الصورة بشكل آمن.',
            'not_available' => 'غير متاح',
            'section_missing' => 'قسم الواجهة غير موجود',
            'section_missing_description' => 'تعذر العثور على قسم الواجهة الرئيسية في نظام إدارة المحتوى.',
            'load_failed' => 'إدارة الواجهة غير متاحة',
            'load_failed_description' => 'تعذر تحميل بيانات الواجهة الرئيسية.',
            'future_editing' => 'سيتم تفعيل أدوات التعديل بعد اعتماد مطابقة البيانات بصرياً.',
            'cms_source' => 'مصدر نظام إدارة المحتوى',
            'scenes_count' => 'المشاهد',
            'translations_count' => 'الترجمات',
            'media_count' => 'الصور',
            'edit_section' => 'تعديل محتوى الواجهة',
            'save_section' => 'حفظ محتوى الواجهة',
            'section_updated' => 'تم تحديث محتوى الواجهة بنجاح.',
            'validation_heading' => 'يرجى تصحيح الحقول المحددة في الواجهة.',
            'required_error' => 'هذا الحقل مطلوب.',
            'too_long_error' => 'القيمة المدخلة طويلة جداً.',
            'invalid_url_error' => 'أدخل رابطاً صالحاً أو مساراً داخلياً.',
            'too_many_business_lines_error' => 'استخدم 20 مجال أعمال كحد أقصى.',
            'business_line_too_long_error' => 'يجب ألا يتجاوز كل مجال أعمال 100 حرف.',
            'save_failed_error' => 'تعذر حفظ محتوى الواجهة. يرجى المحاولة مرة أخرى.',
            'edit_permission_required' => 'ليس لديك صلاحية تعديل محتوى الموقع.',
            'edit_scene' => 'تعديل المشهد',
            'save_scene' => 'حفظ المشهد',
            'scene_updated' => 'تم تحديث مشهد الواجهة بنجاح.',
            'display_order' => 'ترتيب العرض',
            'scene_status' => 'حالة المشهد',
            'scene_enabled' => 'مفعّل',
            'scene_disabled' => 'غير مفعّل',
            'status_draft' => 'مسودة',
            'status_published' => 'منشور',
            'status_inactive' => 'غير نشط',
            'invalid_order_error' => 'أدخل ترتيب عرض بين 1 و9999.',
            'invalid_status_error' => 'اختر حالة صحيحة للمشهد.',
            'invalid_scene_error' => 'مشهد الواجهة المحدد غير صالح.',
            'publish_permission_error' => 'يتطلب النشر أو إلغاء النشر صلاحية نشر محتوى الموقع.',
            'scene_save_failed_error' => 'تعذر حفظ مشهد الواجهة. يرجى المحاولة مرة أخرى.',
            'scene_content_help' => 'يمكن تعديل النص وحالة النشر هنا. ويمكن استبدال صور الواجهة أدناه عند الحاجة.',
        ],
    ];

    return $translations[$language]
        ?? $translations['en'];
}

function adminHomeHeroDecodeJson(mixed $value): array
{
    $value = trim((string)$value);

    if ($value === '') {
        return [];
    }

    $decoded = json_decode($value, true);

    return is_array($decoded)
        ? $decoded
        : [];
}

function adminHomeHeroStatusLabel(
    string $status,
    array $text
): string {
    return match ($status) {
        'PUBLISHED' => $text['published'],
        'DRAFT' => $text['draft'],
        'INACTIVE' => $text['inactive'],
        default => $status,
    };
}

function adminHomeHeroStatusVariant(string $status): string
{
    return match ($status) {
        'PUBLISHED' => 'success',
        'DRAFT' => 'warning',
        'INACTIVE' => 'neutral',
        default => 'neutral',
    };
}

function adminHomeHeroBuildViewModel(
    PDO $pdo,
    string $language
): array {
    $text = adminHomeHeroTranslations($language);

    $section =
        adminHomeHeroRepositoryFindSection($pdo);

    if ($section === null) {
        return [
            'found' => false,
            'section' => null,
            'translations' => [],
            'scenes' => [],
            'summary' => [
                'scenes' => 0,
                'translations' => 0,
                'media' => 0,
            ],
        ];
    }

    $sectionId = (int)$section['id'];

    $sectionStatus =
        trim((string)$section['status']);

    $section['status_label'] =
        adminHomeHeroStatusLabel(
            $sectionStatus,
            $text
        );

    $section['status_variant'] =
        adminHomeHeroStatusVariant(
            $sectionStatus
        );

    $sectionTranslations =
        adminHomeHeroRepositorySectionTranslations(
            $pdo,
            $sectionId
        );

    foreach ($sectionTranslations as &$translation) {
        $translation['extra'] =
            adminHomeHeroDecodeJson(
                $translation['extra_json'] ?? null
            );
    }
    unset($translation);

    $scenes = [];
    $translationCount = 0;
    $mediaCount = 0;

    foreach (
        adminHomeHeroRepositoryScenes(
            $pdo,
            $sectionId
        )
        as $scene
    ) {
        $itemId = (int)$scene['id'];

        $status = trim(
            (string)$scene['status']
        );

        $scene['status_label'] =
            adminHomeHeroStatusLabel(
                $status,
                $text
            );

        $scene['status_variant'] =
            adminHomeHeroStatusVariant(
                $status
            );

        $scene['settings'] =
            adminHomeHeroDecodeJson(
                $scene['settings_json'] ?? null
            );

        $scene['translations'] =
            adminHomeHeroRepositorySceneTranslations(
                $pdo,
                $itemId
            );

        foreach (
            $scene['translations']
            as &$translation
        ) {
            $translation['extra'] =
                adminHomeHeroDecodeJson(
                    $translation['extra_json']
                        ?? null
                );
        }
        unset($translation);

        $scene['media'] =
            adminHomeHeroRepositorySceneMedia(
                $pdo,
                $itemId
            );

        $translationCount +=
            count($scene['translations']);

        $mediaCount +=
            count($scene['media']);

        $scenes[] = $scene;
    }

    return [
        'found' => true,
        'section' => $section,
        'translations' => $sectionTranslations,
        'scenes' => $scenes,
        'summary' => [
            'scenes' => count($scenes),
            'translations' => $translationCount,
            'media' => $mediaCount,
        ],
    ];
}

function adminHomeHeroTrim(mixed $value): string
{
    return is_string($value)
        ? trim($value)
        : '';
}

function adminHomeHeroNullableString(mixed $value): ?string
{
    $value = adminHomeHeroTrim($value);

    return $value === ''
        ? null
        : $value;
}

function adminHomeHeroMediaFieldValidate(mixed $value): ?string
{
    $value = adminHomeHeroTrim($value);

    if ($value === '') {
        return null;
    }

    if (adminHomeHeroStringLength($value) > 500) {
        return 'too_long';
    }

    return null;
}

function adminHomeHeroStringLength(string $value): int
{
    return function_exists('mb_strlen')
        ? mb_strlen($value, 'UTF-8')
        : strlen($value);
}

function adminHomeHeroSectionFormLanguageDefaults(): array
{
    return [
        'kicker' => '',
        'heading' => '',
        'subheading' => '',
        'body' => '',
        'button_label' => '',
        'button_url' => '',
        'business_lines_primary' => '',
        'business_lines_secondary' => '',
        'secondary_cta_label' => '',
        'secondary_cta_url' => '',
    ];
}

function adminHomeHeroMediaFormValidate(array $post, array $existingMedia): array
{
    $values = [
        'scene_id' => (int)($post['scene_id'] ?? 0),
        'media_id' => (int)($post['media_id'] ?? 0),
        'alt_text_en' => adminHomeHeroTrim($post['alt_text_en'] ?? ''),
        'alt_text_ar' => adminHomeHeroTrim($post['alt_text_ar'] ?? ''),
    ];

    $errors = [];

    if ($values['scene_id'] < 1 || $values['media_id'] < 1) {
        $errors['_form'] = 'invalid_scene';

        return ['values' => $values, 'errors' => $errors];
    }

    $altTextEnError = adminHomeHeroMediaFieldValidate($values['alt_text_en']);
    if ($altTextEnError !== null) {
        $errors['alt_text_en'] = $altTextEnError;
    }

    $altTextArError = adminHomeHeroMediaFieldValidate($values['alt_text_ar']);
    if ($altTextArError !== null) {
        $errors['alt_text_ar'] = $altTextArError;
    }

    if (($existingMedia['id'] ?? 0) !== $values['media_id']) {
        $errors['_form'] = 'invalid_scene';
    }

    return ['values' => $values, 'errors' => $errors];
}

function adminHomeHeroBusinessLineGroupToText(
    array $extra,
    int $groupIndex
): string {
    $groups = $extra['business_lines'] ?? [];

    if (
        !is_array($groups) ||
        !is_array($groups[$groupIndex] ?? null)
    ) {
        return '';
    }

    $values = [];

    foreach ($groups[$groupIndex] as $value) {
        $value = trim((string)$value);

        if ($value !== '') {
            $values[] = $value;
        }
    }

    return implode(', ', $values);
}

function adminHomeHeroSectionFormValues(array $translations): array
{
    $values = [];

    foreach (['en', 'ar'] as $languageCode) {
        $translation =
            $translations[$languageCode] ?? [];

        $extra =
            $translation['extra'] ??
            adminHomeHeroDecodeJson(
                $translation['extra_json'] ?? null
            );

        $secondary =
            is_array($extra['secondary_cta'] ?? null)
                ? $extra['secondary_cta']
                : [];

        $values[$languageCode] = [
            'kicker' =>
                (string)($translation['kicker'] ?? ''),
            'heading' =>
                (string)($translation['heading'] ?? ''),
            'subheading' =>
                (string)($translation['subheading'] ?? ''),
            'body' =>
                (string)($translation['body'] ?? ''),
            'button_label' =>
                (string)($translation['button_label'] ?? ''),
            'button_url' =>
                (string)($translation['button_url'] ?? ''),
            'business_lines_primary' =>
                adminHomeHeroBusinessLineGroupToText(
                    $extra,
                    0
                ),
            'business_lines_secondary' =>
                adminHomeHeroBusinessLineGroupToText(
                    $extra,
                    1
                ),
            'secondary_cta_label' =>
                (string)($secondary['label'] ?? ''),
            'secondary_cta_url' =>
                (string)($secondary['url'] ?? ''),
        ];
    }

    return $values;
}

function adminHomeHeroBusinessLinesFromInput(
    string $value
): array {
    $parts = preg_split(
        '/[,;\r\n]+/u',
        $value
    );

    if (!is_array($parts)) {
        return [];
    }

    $values = [];

    foreach ($parts as $part) {
        $part = trim($part);

        if ($part === '') {
            continue;
        }

        if (!in_array($part, $values, true)) {
            $values[] = $part;
        }
    }

    return $values;
}

function adminHomeHeroSectionFormValidateLanguage(
    array $input,
    string $languageCode
): array {
    $defaults =
        adminHomeHeroSectionFormLanguageDefaults();

    $values = [];

    foreach (array_keys($defaults) as $field) {
        $values[$field] =
            adminHomeHeroTrim(
                $input[$field] ?? ''
            );
    }

    $errors = [];

    $required = [
        'kicker',
        'heading',
        'subheading',
        'button_label',
    ];

    foreach ($required as $field) {
        if ($values[$field] === '') {
            $errors[$field] = 'required';
        }
    }

    $limits = [
        'kicker' => 255,
        'heading' => 500,
        'subheading' => 500,
        'body' => 5000,
        'button_label' => 255,
        'button_url' => 500,
        'business_lines_primary' => 750,
        'business_lines_secondary' => 750,
        'secondary_cta_label' => 255,
        'secondary_cta_url' => 500,
    ];

    foreach ($limits as $field => $maximum) {
        if (
            adminHomeHeroStringLength(
                $values[$field]
            ) > $maximum
        ) {
            $errors[$field] = 'too_long';
        }
    }

    foreach (
        ['button_url', 'secondary_cta_url']
        as $field
    ) {
        $url = $values[$field];

        if (
            $url !== '' &&
            !str_starts_with($url, '/') &&
            !str_starts_with($url, '#') &&
            !str_starts_with($url, 'mailto:') &&
            !str_starts_with($url, 'tel:') &&
            filter_var($url, FILTER_VALIDATE_URL) === false
        ) {
            $errors[$field] = 'invalid_url';
        }
    }

    $businessLineGroups = [];

    foreach (
        [
            'business_lines_primary',
            'business_lines_secondary',
        ]
        as $field
    ) {
        $businessLineGroups[$field] =
            adminHomeHeroBusinessLinesFromInput(
                $values[$field]
            );

        if (
            count(
                $businessLineGroups[$field]
            ) > 10
        ) {
            $errors[$field] =
                'too_many_business_lines';
        }

        foreach (
            $businessLineGroups[$field]
            as $line
        ) {
            if (
                adminHomeHeroStringLength(
                    $line
                ) > 100
            ) {
                $errors[$field] =
                    'business_line_too_long';

                break;
            }
        }
    }

    $extra = [
        'business_lines' => [
            $businessLineGroups[
                'business_lines_primary'
            ],
            $businessLineGroups[
                'business_lines_secondary'
            ],
        ],
        'secondary_cta' => [
            'label' =>
                $values['secondary_cta_label'],
            'url' =>
                $values['secondary_cta_url'],
        ],
    ];

    $encodedExtra = json_encode(
        $extra,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_THROW_ON_ERROR
    );

    return [
        'language' => $languageCode,
        'values' => $values,
        'errors' => $errors,
        'record' => [
            'kicker' => $values['kicker'],
            'heading' => $values['heading'],
            'subheading' => $values['subheading'],
            'body' =>
                adminHomeHeroNullableString(
                    $values['body']
                ),
            'button_label' =>
                $values['button_label'],
            'button_url' =>
                adminHomeHeroNullableString(
                    $values['button_url']
                ),
            'extra_json' => $encodedExtra,
        ],
    ];
}

function adminHomeHeroSectionFormValidate(
    array $post
): array {
    $values = [];
    $records = [];
    $errors = [];

    foreach (['en', 'ar'] as $languageCode) {
        $input =
            is_array(
                $post['section'][$languageCode]
                    ?? null
            )
                ? $post['section'][$languageCode]
                : [];

        $result =
            adminHomeHeroSectionFormValidateLanguage(
                $input,
                $languageCode
            );

        $values[$languageCode] =
            $result['values'];

        $records[$languageCode] =
            $result['record'];

        if ($result['errors'] !== []) {
            $errors[$languageCode] =
                $result['errors'];
        }
    }

    return [
        'values' => $values,
        'records' => $records,
        'errors' => $errors,
    ];
}

function adminHomeHeroSceneFormValues(array $scene): array
{
    $translations =
        is_array($scene['translations'] ?? null)
            ? $scene['translations']
            : [];

    return [
        'scene_id' =>
            (int)($scene['id'] ?? 0),
        'item_key' =>
            (string)($scene['item_key'] ?? ''),
        'display_order' =>
            (string)($scene['display_order'] ?? ''),
        'is_enabled' =>
            (int)($scene['is_enabled'] ?? 0) === 1
                ? '1'
                : '0',
        'status' =>
            (string)($scene['status'] ?? 'DRAFT'),
        'translations' => [
            'en' => [
                'title' =>
                    (string)(
                        $translations['en']['title']
                        ?? ''
                    ),
                'description' =>
                    (string)(
                        $translations['en']['description']
                        ?? ''
                    ),
            ],
            'ar' => [
                'title' =>
                    (string)(
                        $translations['ar']['title']
                        ?? ''
                    ),
                'description' =>
                    (string)(
                        $translations['ar']['description']
                        ?? ''
                    ),
            ],
        ],
    ];
}

function adminHomeHeroSceneFindInView(
    array $scenes,
    int $sceneId
): ?array {
    foreach ($scenes as $scene) {
        if (
            (int)($scene['id'] ?? 0)
            === $sceneId
        ) {
            return $scene;
        }
    }

    return null;
}

function adminHomeHeroSceneFormValidate(
    array $post,
    array $existingScene,
    bool $canPublish
): array {
    $sceneId =
        filter_var(
            $post['scene_id'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                ],
            ]
        );

    $values = [
        'scene_id' =>
            is_int($sceneId)
                ? $sceneId
                : 0,
        'item_key' =>
            (string)(
                $existingScene['item_key']
                ?? ''
            ),
        'display_order' =>
            adminHomeHeroTrim(
                $post['display_order'] ?? ''
            ),
        'is_enabled' =>
            isset($post['is_enabled'])
                && (string)$post['is_enabled'] === '1'
                    ? '1'
                    : '0',
        'status' =>
            adminHomeHeroTrim(
                $post['status'] ?? ''
            ),
        'translations' => [
            'en' => [
                'title' =>
                    adminHomeHeroTrim(
                        $post['scene']['en']['title']
                            ?? ''
                    ),
                'description' =>
                    adminHomeHeroTrim(
                        $post['scene']['en']['description']
                            ?? ''
                    ),
            ],
            'ar' => [
                'title' =>
                    adminHomeHeroTrim(
                        $post['scene']['ar']['title']
                            ?? ''
                    ),
                'description' =>
                    adminHomeHeroTrim(
                        $post['scene']['ar']['description']
                            ?? ''
                    ),
            ],
        ],
    ];

    $errors = [];

    if (
        $values['scene_id'] <= 0 ||
        $values['scene_id'] !==
            (int)($existingScene['id'] ?? 0)
    ) {
        $errors['_form'] =
            'invalid_scene';
    }

    $displayOrder =
        filter_var(
            $values['display_order'],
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

    $allowedStatuses = [
        'DRAFT',
        'PUBLISHED',
        'INACTIVE',
    ];

    if (
        !in_array(
            $values['status'],
            $allowedStatuses,
            true
        )
    ) {
        $errors['status'] =
            'invalid_status';
    }

    foreach (['en', 'ar'] as $languageCode) {
        $translation =
            $values['translations'][$languageCode];

        if ($translation['title'] === '') {
            $errors['translations'][$languageCode]['title'] =
                'required';
        }

        if ($translation['description'] === '') {
            $errors['translations'][$languageCode]['description'] =
                'required';
        }

        if (
            adminHomeHeroStringLength(
                $translation['title']
            ) > 500
        ) {
            $errors['translations'][$languageCode]['title'] =
                'too_long';
        }

        if (
            adminHomeHeroStringLength(
                $translation['description']
            ) > 5000
        ) {
            $errors['translations'][$languageCode]['description'] =
                'too_long';
        }
    }

    $existingStatus =
        (string)(
            $existingScene['status']
            ?? 'DRAFT'
        );

    if (
        $values['status'] !== $existingStatus &&
        (
            $values['status'] === 'PUBLISHED' ||
            $existingStatus === 'PUBLISHED'
        ) &&
        !$canPublish
    ) {
        $errors['status'] =
            'publish_permission_required';
    }

    return [
        'values' => $values,
        'errors' => $errors,
        'record' => [
            'display_order' =>
                is_int($displayOrder)
                    ? $displayOrder
                    : 0,
            'is_enabled' =>
                $values['is_enabled'] === '1'
                    ? 1
                    : 0,
            'status' =>
                $values['status'],
        ],
        'translations' =>
            $values['translations'],
    ];
}

function adminHomeHeroSceneForms(array $scenes): array
{
    $forms = [];

    foreach ($scenes as $scene) {
        $sceneId = (int)($scene['id'] ?? 0);

        if ($sceneId <= 0) {
            continue;
        }

        $forms[$sceneId] = [
            'values' =>
                adminHomeHeroSceneFormValues(
                    $scene
                ),
            'errors' => [],
            'media_forms' => [],
        ];
    }

    return $forms;
}
