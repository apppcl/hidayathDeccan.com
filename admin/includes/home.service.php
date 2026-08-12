<?php

declare(strict_types=1);

require_once __DIR__ . '/home.repository.php';

function adminHomeTranslations(string $language): array
{
    $translations = [
        'en' => [
            'home' => 'Home',
            'homepage_management' => 'Homepage management',
            'intro' => 'Review homepage configuration, localization and publishing status.',
            'public_homepage' => 'View public homepage',
            'page_information' => 'Page information',
            'page_information_description' => 'Core CMS information for the public homepage.',
            'status' => 'Status',
            'slug' => 'Slug',
            'template' => 'Template',
            'homepage' => 'Homepage',
            'published_at' => 'Published',
            'updated_at' => 'Updated',
            'yes' => 'Yes',
            'no' => 'No',
            'not_available' => 'Not available',
            'translations' => 'Page translations',
            'translations_description' => 'English and Arabic metadata currently stored for the homepage.',
            'language' => 'Language',
            'title' => 'Title',
            'meta_title' => 'Meta title',
            'meta_description' => 'Meta description',
            'canonical_url' => 'Canonical URL',
            'english' => 'English',
            'arabic' => 'Arabic',
            'sections' => 'Homepage sections',
            'sections_description' => 'CMS sections registered for the homepage in display order.',
            'section' => 'Section',
            'type' => 'Type',
            'order' => 'Order',
            'enabled' => 'Enabled',
            'section_translations' => 'Translations',
            'items' => 'Items',
            'hero' => 'Hero',
            'statistics' => 'Statistics',
            'business_divisions' => 'Business Divisions',
            'why_hidayath' => 'Why Hidayath Deccan',
            'team' => 'Team',
            'location_reviews' => 'Location & Google Reviews',
            'cta' => 'Call to Action',
            'published' => 'Published',
            'draft' => 'Draft',
            'inactive' => 'Inactive',
            'management_unavailable' => 'Homepage management is unavailable',
            'management_unavailable_description' => 'The homepage CMS data could not be loaded.',
            'page_missing' => 'Homepage CMS record is missing',
            'page_missing_description' => 'The Home page seed record could not be found in the CMS.',
            'read_only' => 'Read-only milestone',
            'read_only_description' => 'Editing and publishing controls will be introduced in the next Home CMS milestones.',
        ],
        'ar' => [
            'home' => 'الرئيسية',
            'homepage_management' => 'إدارة الصفحة الرئيسية',
            'intro' => 'مراجعة إعدادات الصفحة الرئيسية والترجمة وحالة النشر.',
            'public_homepage' => 'عرض الصفحة الرئيسية',
            'page_information' => 'معلومات الصفحة',
            'page_information_description' => 'معلومات نظام إدارة المحتوى الأساسية للصفحة الرئيسية.',
            'status' => 'الحالة',
            'slug' => 'المسار',
            'template' => 'القالب',
            'homepage' => 'الصفحة الرئيسية',
            'published_at' => 'تاريخ النشر',
            'updated_at' => 'آخر تحديث',
            'yes' => 'نعم',
            'no' => 'لا',
            'not_available' => 'غير متاح',
            'translations' => 'ترجمات الصفحة',
            'translations_description' => 'بيانات الصفحة الرئيسية المخزنة باللغتين الإنجليزية والعربية.',
            'language' => 'اللغة',
            'title' => 'العنوان',
            'meta_title' => 'عنوان محركات البحث',
            'meta_description' => 'وصف محركات البحث',
            'canonical_url' => 'الرابط الأساسي',
            'english' => 'الإنجليزية',
            'arabic' => 'العربية',
            'sections' => 'أقسام الصفحة الرئيسية',
            'sections_description' => 'أقسام نظام إدارة المحتوى للصفحة الرئيسية حسب ترتيب العرض.',
            'section' => 'القسم',
            'type' => 'النوع',
            'order' => 'الترتيب',
            'enabled' => 'مفعّل',
            'section_translations' => 'الترجمات',
            'items' => 'العناصر',
            'hero' => 'الواجهة الرئيسية',
            'statistics' => 'الإحصائيات',
            'business_divisions' => 'قطاعات الأعمال',
            'why_hidayath' => 'لماذا هداية الدكن',
            'team' => 'الفريق',
            'location_reviews' => 'الموقع وتقييمات Google',
            'cta' => 'الدعوة لاتخاذ إجراء',
            'published' => 'منشور',
            'draft' => 'مسودة',
            'inactive' => 'غير نشط',
            'management_unavailable' => 'إدارة الصفحة الرئيسية غير متاحة',
            'management_unavailable_description' => 'تعذر تحميل بيانات الصفحة الرئيسية.',
            'page_missing' => 'سجل الصفحة الرئيسية غير موجود',
            'page_missing_description' => 'تعذر العثور على سجل الصفحة الرئيسية في نظام إدارة المحتوى.',
            'read_only' => 'مرحلة للعرض فقط',
            'read_only_description' => 'ستتم إضافة أدوات التعديل والنشر في المراحل التالية.',
        ],
    ];

    return $translations[$language] ?? $translations['en'];
}

function adminHomeStatusVariant(string $status): string
{
    return match ($status) {
        'PUBLISHED' => 'success',
        'DRAFT' => 'warning',
        'INACTIVE' => 'neutral',
        default => 'neutral',
    };
}

function adminHomeStatusLabel(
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

function adminHomeSectionLabel(
    string $sectionKey,
    array $text
): string {
    return $text[$sectionKey] ?? $sectionKey;
}

function adminHomeFormatDate(
    mixed $value,
    string $fallback
): string {
    $value = trim((string)$value);

    if ($value === '') {
        return $fallback;
    }

    $timestamp = strtotime($value);

    return $timestamp === false
        ? $fallback
        : date('Y-m-d H:i', $timestamp);
}

function adminHomeBuildViewModel(
    PDO $pdo,
    string $language
): array {
    $text = adminHomeTranslations($language);

    $page = adminHomeRepositoryFindPage($pdo);

    if ($page === null) {
        return [
            'found' => false,
            'page' => null,
            'translations' => [],
            'sections' => [],
        ];
    }

    $pageId = (int)$page['id'];

    $translations =
        adminHomeRepositoryTranslations($pdo, $pageId);

    $translationCounts =
        adminHomeRepositorySectionTranslationCounts(
            $pdo,
            $pageId
        );

    $itemCounts =
        adminHomeRepositorySectionItemCounts(
            $pdo,
            $pageId
        );

    $sections = [];

    foreach (
        adminHomeRepositorySections($pdo, $pageId)
        as $section
    ) {
        $sectionId = (int)$section['id'];
        $status = trim((string)$section['status']);

        $section['label'] = adminHomeSectionLabel(
            (string)$section['section_key'],
            $text
        );

        $section['status_label'] =
            adminHomeStatusLabel($status, $text);

        $section['status_variant'] =
            adminHomeStatusVariant($status);

        $section['translation_count'] =
            $translationCounts[$sectionId] ?? 0;

        $section['item_count'] =
            $itemCounts[$sectionId] ?? 0;

        $sections[] = $section;
    }

    $pageStatus = trim((string)$page['status']);

    $page['status_label'] =
        adminHomeStatusLabel($pageStatus, $text);

    $page['status_variant'] =
        adminHomeStatusVariant($pageStatus);

    $page['published_display'] =
        adminHomeFormatDate(
            $page['published_at'] ?? null,
            $text['not_available']
        );

    $page['updated_display'] =
        adminHomeFormatDate(
            $page['updated_at'] ?? null,
            $text['not_available']
        );

    return [
        'found' => true,
        'page' => $page,
        'translations' => $translations,
        'sections' => $sections,
    ];
}
