<?php

declare(strict_types=1);

require_once __DIR__ . '/home.hero.repository.php';
require_once __DIR__ . '/home.service.php';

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
            'secondary_cta' => 'Secondary CTA',
            'title' => 'Title',
            'description' => 'Description',
            'media' => 'Media',
            'main' => 'Main',
            'support_1' => 'Support 1',
            'support_2' => 'Support 2',
            'media_missing' => 'Media missing',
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
        ],
        'ar' => [
            'hero_manager' => 'إدارة الواجهة الرئيسية',
            'hero_management' => 'إدارة واجهة الصفحة الرئيسية',
            'intro' => 'مراجعة محتوى الواجهة الرئيسية المخزن حالياً في نظام إدارة المحتوى.',
            'back_home' => 'العودة إلى إدارة الرئيسية',
            'public_homepage' => 'عرض الصفحة الرئيسية',
            'read_only' => 'للعرض فقط',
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
            'secondary_cta' => 'الإجراء الثانوي',
            'title' => 'العنوان',
            'description' => 'الوصف',
            'media' => 'الصور',
            'main' => 'الرئيسية',
            'support_1' => 'دعم 1',
            'support_2' => 'دعم 2',
            'media_missing' => 'الصورة غير موجودة',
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
