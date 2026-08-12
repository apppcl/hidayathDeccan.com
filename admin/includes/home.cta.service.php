<?php

declare(strict_types=1);

require_once __DIR__ . '/home.cta.repository.php';

function adminHomeCtaTranslations(string $language): array
{
    $translations = [
        'en' => [
            'page_title' => 'Call to Action',
            'page_description' => 'Manage the bilingual homepage call to action, contact methods and official social media links.',
            'section_content' => 'CTA Content',
            'section_description' => 'Manage the final homepage conversion section shown before the footer.',
            'english' => 'English',
            'arabic' => 'Arabic',
            'kicker' => 'Kicker',
            'heading' => 'Heading',
            'description' => 'Description',
            'primary_cta' => 'Primary action',
            'primary_label' => 'Primary button label',
            'primary_url' => 'Primary button URL',
            'secondary_cta' => 'Secondary action',
            'secondary_label' => 'Secondary button label',
            'secondary_url' => 'Secondary button URL',
            'contact_channels' => 'Contact channels',
            'phone' => 'Telephone',
            'whatsapp' => 'WhatsApp',
            'social_media' => 'Social media',
            'linkedin' => 'LinkedIn',
            'x' => 'X / Twitter',
            'instagram' => 'Instagram',
            'facebook' => 'Facebook',
            'youtube' => 'YouTube',
            'publication' => 'Publication',
            'enabled' => 'Enabled',
            'status' => 'Status',
            'published' => 'Published',
            'draft' => 'Draft',
            'inactive' => 'Inactive',
            'save' => 'Save Call to Action',
            'updated' => 'Call to Action updated successfully.',
            'load_failed' => 'Call to Action CMS is unavailable',
            'load_failed_description' => 'The CTA section data could not be loaded.',
            'save_failed' => 'The changes could not be saved. Please try again.',
            'required' => 'This field is required.',
            'too_long' => 'This value is too long.',
            'invalid' => 'This value is invalid.',
            'invalid_url' => 'Enter a valid URL.',
            'publish_permission_required' => 'Publishing changes require website.publish permission.',
            'read_only' => 'You have view-only access.',
            'home_cms' => 'Home CMS',
            'disabled' => 'Disabled',
            'back_home' => 'Back to Home CMS',
            'view_section' => 'View Public Section',
            'translations' => 'Translations',
            'communication' => 'Communication',
            'contact_description' => 'Configure the telephone and WhatsApp channels displayed in the public CTA.',
            'social_channels' => 'Social Channels',
            'social_description' => 'Add official social media profile URLs. Empty channels will not be displayed publicly.',
            'linkedin_url' => 'LinkedIn',
            'x_url' => 'X / Twitter',
            'instagram_url' => 'Instagram',
            'facebook_url' => 'Facebook',
            'youtube_url' => 'YouTube',
            'visibility' => 'Visibility & Status',
            'publication_description' => 'Control whether the CTA is available on the public homepage and its publication state.',
            'enabled_description' => 'Display this CTA section on the public homepage.',
            'phone_hint' => 'Use the company telephone number including country code.',
            'whatsapp_hint' => 'Enter only a WhatsApp-enabled company number. Leave blank if unavailable.',
            'publish_read_only' => 'Content can be edited, but publication controls require website.publish permission.',
            'save_title' => 'Ready to publish your changes?',
            'save_description' => 'Save the bilingual CTA content, contact channels and social media configuration.',
        ],
        'ar' => [
            'page_title' => 'الدعوة لاتخاذ إجراء',
            'page_description' => 'إدارة قسم الدعوة لاتخاذ إجراء ووسائل التواصل وروابط التواصل الاجتماعي في الصفحة الرئيسية.',
            'section_content' => 'محتوى الدعوة لاتخاذ إجراء',
            'section_description' => 'إدارة القسم الختامي في الصفحة الرئيسية قبل التذييل.',
            'english' => 'الإنجليزية',
            'arabic' => 'العربية',
            'kicker' => 'العنوان التمهيدي',
            'heading' => 'العنوان الرئيسي',
            'description' => 'الوصف',
            'primary_cta' => 'الإجراء الرئيسي',
            'primary_label' => 'نص الزر الرئيسي',
            'primary_url' => 'رابط الزر الرئيسي',
            'secondary_cta' => 'الإجراء الثانوي',
            'secondary_label' => 'نص الزر الثانوي',
            'secondary_url' => 'رابط الزر الثانوي',
            'contact_channels' => 'وسائل التواصل',
            'phone' => 'الهاتف',
            'whatsapp' => 'واتساب',
            'social_media' => 'وسائل التواصل الاجتماعي',
            'linkedin' => 'LinkedIn',
            'x' => 'X / Twitter',
            'instagram' => 'Instagram',
            'facebook' => 'Facebook',
            'youtube' => 'YouTube',
            'publication' => 'النشر',
            'enabled' => 'مفعّل',
            'status' => 'الحالة',
            'published' => 'منشور',
            'draft' => 'مسودة',
            'inactive' => 'غير نشط',
            'save' => 'حفظ قسم الدعوة لاتخاذ إجراء',
            'updated' => 'تم تحديث قسم الدعوة لاتخاذ إجراء بنجاح.',
            'load_failed' => 'إدارة قسم الدعوة لاتخاذ إجراء غير متاحة',
            'load_failed_description' => 'تعذر تحميل بيانات قسم الدعوة لاتخاذ إجراء.',
            'save_failed' => 'تعذر حفظ التغييرات. يرجى المحاولة مرة أخرى.',
            'required' => 'هذا الحقل مطلوب.',
            'too_long' => 'هذه القيمة طويلة جداً.',
            'invalid' => 'هذه القيمة غير صالحة.',
            'invalid_url' => 'أدخل رابطاً صالحاً.',
            'publish_permission_required' => 'يتطلب تغيير حالة النشر صلاحية website.publish.',
            'read_only' => 'لديك صلاحية العرض فقط.',
            'home_cms' => 'إدارة الصفحة الرئيسية',
            'disabled' => 'غير مفعّل',
            'back_home' => 'العودة إلى إدارة الصفحة الرئيسية',
            'view_section' => 'عرض القسم في الموقع',
            'translations' => 'الترجمات',
            'communication' => 'التواصل',
            'contact_description' => 'إدارة رقم الهاتف ورقم واتساب اللذين يظهران في قسم الدعوة لاتخاذ إجراء.',
            'social_channels' => 'قنوات التواصل الاجتماعي',
            'social_description' => 'أضف روابط الحسابات الرسمية فقط. لن تظهر القنوات التي تُترك فارغة في الموقع.',
            'linkedin_url' => 'LinkedIn',
            'x_url' => 'X / Twitter',
            'instagram_url' => 'Instagram',
            'facebook_url' => 'Facebook',
            'youtube_url' => 'YouTube',
            'visibility' => 'الظهور وحالة النشر',
            'publication_description' => 'التحكم في ظهور قسم الدعوة لاتخاذ إجراء في الصفحة الرئيسية وحالة نشره.',
            'enabled_description' => 'إظهار هذا القسم في الصفحة الرئيسية للموقع.',
            'phone_hint' => 'استخدم رقم هاتف الشركة متضمناً رمز الدولة.',
            'whatsapp_hint' => 'أدخل رقم واتساب مفعّلاً للشركة فقط، أو اترك الحقل فارغاً.',
            'publish_read_only' => 'يمكن تعديل المحتوى، لكن التحكم في النشر يتطلب صلاحية website.publish.',
            'save_title' => 'هل التغييرات جاهزة للحفظ؟',
            'save_description' => 'حفظ محتوى الدعوة باللغتين ووسائل التواصل وروابط الحسابات الاجتماعية.',
        ],
    ];

    return $translations[$language] ?? $translations['en'];
}

function adminHomeCtaAllowedStatuses(): array
{
    return ['DRAFT', 'PUBLISHED', 'INACTIVE'];
}

function adminHomeCtaTrim(mixed $value): string
{
    return trim(is_string($value) ? $value : '');
}

function adminHomeCtaLength(string $value): int
{
    return mb_strlen($value, 'UTF-8');
}

function adminHomeCtaDecodeJson(mixed $value): array
{
    $value = adminHomeCtaTrim($value);

    if ($value === '') {
        return [];
    }

    try {
        $decoded = json_decode(
            $value,
            true,
            16,
            JSON_THROW_ON_ERROR
        );
    } catch (JsonException $exception) {
        return [];
    }

    return is_array($decoded) ? $decoded : [];
}

function adminHomeCtaValidActionUrl(string $url): bool
{
    if ($url === '') {
        return false;
    }

    if (
        str_starts_with($url, '/')
        && !str_starts_with($url, '//')
        && !str_contains($url, "\0")
    ) {
        return true;
    }

    $parts = parse_url($url);

    return is_array($parts)
        && in_array(strtolower((string)($parts['scheme'] ?? '')), ['https'], true)
        && trim((string)($parts['host'] ?? '')) !== '';
}

function adminHomeCtaValidExternalUrl(string $url): bool
{
    if ($url === '') {
        return true;
    }

    $parts = parse_url($url);

    return is_array($parts)
        && strtolower((string)($parts['scheme'] ?? '')) === 'https'
        && trim((string)($parts['host'] ?? '')) !== '';
}

function adminHomeCtaFormValues(array $section, array $translations): array
{
    $settings = adminHomeCtaDecodeJson($section['settings_json'] ?? null);

    $values = [
        'is_enabled' => (int)($section['is_enabled'] ?? 0),
        'status' => (string)($section['status'] ?? 'DRAFT'),
        'phone' => (string)($settings['phone'] ?? ''),
        'whatsapp' => (string)($settings['whatsapp'] ?? ''),
        'linkedin_url' => (string)($settings['linkedin_url'] ?? ''),
        'x_url' => (string)($settings['x_url'] ?? ''),
        'instagram_url' => (string)($settings['instagram_url'] ?? ''),
        'facebook_url' => (string)($settings['facebook_url'] ?? ''),
        'youtube_url' => (string)($settings['youtube_url'] ?? ''),
        'en' => [],
        'ar' => [],
    ];

    foreach (['en', 'ar'] as $languageCode) {
        $translation = is_array($translations[$languageCode] ?? null)
            ? $translations[$languageCode]
            : [];

        $extra = adminHomeCtaDecodeJson($translation['extra_json'] ?? null);

        $values[$languageCode] = [
            'kicker' => (string)($translation['kicker'] ?? ''),
            'heading' => (string)($translation['heading'] ?? ''),
            'description' => (string)($translation['body'] ?? ''),
            'primary_label' => (string)($translation['button_label'] ?? ''),
            'primary_url' => (string)($translation['button_url'] ?? ''),
            'secondary_label' => (string)($extra['secondary_cta_label'] ?? ''),
            'secondary_url' => (string)($extra['secondary_cta_url'] ?? ''),
        ];
    }

    return $values;
}

function adminHomeCtaValidate(
    array $post,
    array $existingSection,
    bool $canPublish
): array {
    $status = strtoupper(adminHomeCtaTrim($post['status'] ?? ''));

    $values = [
        'is_enabled' => isset($post['is_enabled']) ? 1 : 0,
        'status' => $status,
        'phone' => adminHomeCtaTrim($post['phone'] ?? ''),
        'whatsapp' => adminHomeCtaTrim($post['whatsapp'] ?? ''),
        'linkedin_url' => adminHomeCtaTrim($post['linkedin_url'] ?? ''),
        'x_url' => adminHomeCtaTrim($post['x_url'] ?? ''),
        'instagram_url' => adminHomeCtaTrim($post['instagram_url'] ?? ''),
        'facebook_url' => adminHomeCtaTrim($post['facebook_url'] ?? ''),
        'youtube_url' => adminHomeCtaTrim($post['youtube_url'] ?? ''),
        'en' => [],
        'ar' => [],
    ];

    $errors = [];

    if (!in_array($status, adminHomeCtaAllowedStatuses(), true)) {
        $errors['status'] = 'invalid';
    }

    $existingStatus = (string)($existingSection['status'] ?? 'DRAFT');
    $existingEnabled = (int)($existingSection['is_enabled'] ?? 0);

    if (
        !$canPublish
        && (
            $status !== $existingStatus
            || $values['is_enabled'] !== $existingEnabled
        )
    ) {
        $errors['status'] = 'publish_permission_required';
    }

    if ($values['phone'] === '') {
        $errors['phone'] = 'required';
    } elseif (adminHomeCtaLength($values['phone']) > 40) {
        $errors['phone'] = 'too_long';
    }

    if (
        $values['whatsapp'] !== ''
        && adminHomeCtaLength($values['whatsapp']) > 40
    ) {
        $errors['whatsapp'] = 'too_long';
    }

    foreach (
        [
            'linkedin_url',
            'x_url',
            'instagram_url',
            'facebook_url',
            'youtube_url',
        ] as $field
    ) {
        if (adminHomeCtaLength($values[$field]) > 500) {
            $errors[$field] = 'too_long';
        } elseif (!adminHomeCtaValidExternalUrl($values[$field])) {
            $errors[$field] = 'invalid_url';
        }
    }

    $limits = [
        'kicker' => 255,
        'heading' => 500,
        'description' => 5000,
        'primary_label' => 255,
        'primary_url' => 500,
        'secondary_label' => 255,
        'secondary_url' => 500,
    ];

    foreach (['en', 'ar'] as $languageCode) {
        $input = is_array($post['translation'][$languageCode] ?? null)
            ? $post['translation'][$languageCode]
            : [];

        foreach ($limits as $field => $limit) {
            $values[$languageCode][$field] =
                adminHomeCtaTrim($input[$field] ?? '');

            if ($values[$languageCode][$field] === '') {
                $errors['translation'][$languageCode][$field] = 'required';
            } elseif (
                adminHomeCtaLength($values[$languageCode][$field]) > $limit
            ) {
                $errors['translation'][$languageCode][$field] = 'too_long';
            }
        }

        foreach (['primary_url', 'secondary_url'] as $field) {
            if (
                $values[$languageCode][$field] !== ''
                && !adminHomeCtaValidActionUrl($values[$languageCode][$field])
            ) {
                $errors['translation'][$languageCode][$field] = 'invalid_url';
            }
        }
    }

    $settingsJson = json_encode(
        [
            'phone' => $values['phone'],
            'whatsapp' => $values['whatsapp'],
            'linkedin_url' => $values['linkedin_url'],
            'x_url' => $values['x_url'],
            'instagram_url' => $values['instagram_url'],
            'facebook_url' => $values['facebook_url'],
            'youtube_url' => $values['youtube_url'],
        ],
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_THROW_ON_ERROR
    );

    $translationRecords = [];

    foreach (['en', 'ar'] as $languageCode) {
        $translationRecords[$languageCode] = [
            'kicker' => $values[$languageCode]['kicker'],
            'heading' => $values[$languageCode]['heading'],
            'body' => $values[$languageCode]['description'],
            'button_label' => $values[$languageCode]['primary_label'],
            'button_url' => $values[$languageCode]['primary_url'],
            'extra_json' => json_encode(
                [
                    'secondary_cta_label' =>
                        $values[$languageCode]['secondary_label'],
                    'secondary_cta_url' =>
                        $values[$languageCode]['secondary_url'],
                ],
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES |
                JSON_THROW_ON_ERROR
            ),
        ];
    }

    return [
        'values' => $values,
        'errors' => $errors,
        'section' => [
            'is_enabled' => $values['is_enabled'],
            'status' => $values['status'],
            'settings_json' => $settingsJson,
        ],
        'translations' => $translationRecords,
    ];
}

function adminHomeCtaBuildView(PDO $pdo): array
{
    $section = adminHomeCtaRepositorySection($pdo);

    if ($section === null) {
        return [
            'found' => false,
            'section' => null,
            'translations' => [],
        ];
    }

    return [
        'found' => true,
        'section' => $section,
        'translations' =>
            adminHomeCtaRepositoryTranslations($pdo, (int)$section['id']),
    ];
}

