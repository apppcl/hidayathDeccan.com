<?php

declare(strict_types=1);

require_once __DIR__ . '/employees.repository.php';

function adminEmployeeFormTranslations(string $language): array
{
    $translations = [
        'en' => [
            'create_title' => 'Add employee',
            'edit_title' => 'Edit employee',
            'create_intro' => 'Create a secure employee directory and public-profile record.',
            'edit_intro' => 'Update employee details, visibility and contact information.',
            'validation_heading' => 'Please correct the following fields',
            'identity' => 'Identity',
            'organization' => 'Organization',
            'contact' => 'Contact',
            'public_profile' => 'Public profile',
            'visibility' => 'Visibility and ordering',
            'photo' => 'Profile photo',
            'employee_code' => 'Employee code',
            'public_slug' => 'Public URL slug',
            'first_name_en' => 'First name (English)',
            'middle_name_en' => 'Middle name (English)',
            'last_name_en' => 'Last name (English)',
            'display_name_en' => 'Display name (English)',
            'display_name_ar' => 'Display name (Arabic)',
            'department_id' => 'Department',
            'designation_id' => 'Designation',
            'manager_employee_id' => 'Manager',
            'branch_name_en' => 'Branch (English)',
            'branch_name_ar' => 'Branch (Arabic)',
            'work_email' => 'Work email',
            'mobile' => 'Mobile',
            'office_phone' => 'Office phone',
            'extension_number' => 'Extension',
            'whatsapp_number' => 'WhatsApp number',
            'office_address_en' => 'Office address (English)',
            'office_address_ar' => 'Office address (Arabic)',
            'map_url' => 'Map URL',
            'linkedin_url' => 'LinkedIn URL',
            'facebook_url' => 'Facebook URL',
            'instagram_url' => 'Instagram URL',
            'x_url' => 'X URL',
            'website_url' => 'Website URL',
            'bio_en' => 'Biography (English)',
            'bio_ar' => 'Biography (Arabic)',
            'display_order' => 'Directory display order',
            'is_public' => 'Public profile enabled',
            'show_on_homepage' => 'Show on homepage',
            'homepage_display_order' => 'Homepage display order',
            'status' => 'Status',
            'published_at' => 'Published at',
            'choose_option' => 'Choose an option',
            'no_manager' => 'No manager',
            'save' => 'Save employee',
            'save_continue' => 'Save and continue editing',
            'cancel' => 'Cancel',
            'required' => 'Required',
            'photo_hint' => 'JPEG, PNG or WebP, up to 5 MB. Images are safely re-encoded to WebP.',
            'current_photo' => 'Current employee photo',
            'publish_permission_hint' => 'Publishing controls require the employee publishing permission.',
            'created' => 'Employee created successfully.',
            'updated' => 'Employee updated successfully.',
            'not_found' => 'The requested employee was not found.',
            'save_failed' => 'The employee could not be saved. Please try again.',
            'required_error' => 'This field is required.',
            'length_error' => 'This value is too long.',
            'email_error' => 'Enter a valid email address.',
            'url_error' => 'Enter a valid HTTP or HTTPS URL.',
            'integer_error' => 'Enter a valid whole number.',
            'option_error' => 'Choose an active option.',
            'manager_error' => 'Choose an existing employee.',
            'manager_self_error' => 'An employee cannot manage themselves.',
            'status_error' => 'Choose a valid status.',
            'employee_code_unique' => 'This employee code is already in use.',
            'public_slug_unique' => 'This public URL slug is already in use.',
            'work_email_unique' => 'This work email is already in use.',
            'slug_error' => 'Use lowercase letters, numbers and hyphens only.',
            'datetime_error' => 'Enter a valid publication date and time.',
            'upload_failed' => 'The photo upload did not complete.',
            'upload_invalid' => 'Choose a photo no larger than 5 MB.',
            'upload_type' => 'Only JPEG, PNG and WebP photos are accepted.',
            'upload_decode' => 'The uploaded photo could not be decoded safely.',
            'image_processing_unavailable' => 'Secure image processing is unavailable on this server.',
            'image_processing_failed' => 'The photo could not be processed.',
            'upload_storage' => 'The photo could not be stored safely.',
        ],
        'ar' => [
            'create_title' => 'إضافة موظف',
            'edit_title' => 'تعديل الموظف',
            'create_intro' => 'أنشئ سجلاً آمناً للموظف وملفه العام.',
            'edit_intro' => 'حدّث بيانات الموظف والظهور ومعلومات التواصل.',
            'validation_heading' => 'يرجى تصحيح الحقول التالية',
            'identity' => 'الهوية',
            'organization' => 'الهيكل التنظيمي',
            'contact' => 'التواصل',
            'public_profile' => 'الملف العام',
            'visibility' => 'الظهور والترتيب',
            'photo' => 'الصورة الشخصية',
            'employee_code' => 'رمز الموظف',
            'public_slug' => 'معرّف الرابط العام',
            'first_name_en' => 'الاسم الأول (بالإنجليزية)',
            'middle_name_en' => 'الاسم الأوسط (بالإنجليزية)',
            'last_name_en' => 'اسم العائلة (بالإنجليزية)',
            'display_name_en' => 'اسم العرض (بالإنجليزية)',
            'display_name_ar' => 'اسم العرض (بالعربية)',
            'department_id' => 'القسم',
            'designation_id' => 'المسمى الوظيفي',
            'manager_employee_id' => 'المدير',
            'branch_name_en' => 'الفرع (بالإنجليزية)',
            'branch_name_ar' => 'الفرع (بالعربية)',
            'work_email' => 'البريد الإلكتروني للعمل',
            'mobile' => 'الجوال',
            'office_phone' => 'هاتف المكتب',
            'extension_number' => 'التحويلة',
            'whatsapp_number' => 'رقم واتساب',
            'office_address_en' => 'عنوان المكتب (بالإنجليزية)',
            'office_address_ar' => 'عنوان المكتب (بالعربية)',
            'map_url' => 'رابط الخريطة',
            'linkedin_url' => 'رابط LinkedIn',
            'facebook_url' => 'رابط Facebook',
            'instagram_url' => 'رابط Instagram',
            'x_url' => 'رابط X',
            'website_url' => 'رابط الموقع',
            'bio_en' => 'النبذة (بالإنجليزية)',
            'bio_ar' => 'النبذة (بالعربية)',
            'display_order' => 'ترتيب العرض في الدليل',
            'is_public' => 'تفعيل الملف العام',
            'show_on_homepage' => 'إظهار في الصفحة الرئيسية',
            'homepage_display_order' => 'ترتيب العرض في الرئيسية',
            'status' => 'الحالة',
            'published_at' => 'تاريخ النشر',
            'choose_option' => 'اختر خياراً',
            'no_manager' => 'بلا مدير',
            'save' => 'حفظ الموظف',
            'save_continue' => 'حفظ ومتابعة التعديل',
            'cancel' => 'إلغاء',
            'required' => 'مطلوب',
            'photo_hint' => 'JPEG أو PNG أو WebP بحجم أقصى 5 ميجابايت. تُعاد معالجة الصور بأمان إلى WebP.',
            'current_photo' => 'صورة الموظف الحالية',
            'publish_permission_hint' => 'تتطلب إعدادات النشر صلاحية نشر ملفات الموظفين.',
            'created' => 'تم إنشاء الموظف بنجاح.',
            'updated' => 'تم تحديث الموظف بنجاح.',
            'not_found' => 'لم يتم العثور على الموظف المطلوب.',
            'save_failed' => 'تعذر حفظ الموظف. يرجى المحاولة مرة أخرى.',
            'required_error' => 'هذا الحقل مطلوب.',
            'length_error' => 'هذه القيمة طويلة جداً.',
            'email_error' => 'أدخل بريداً إلكترونياً صحيحاً.',
            'url_error' => 'أدخل رابط HTTP أو HTTPS صحيحاً.',
            'integer_error' => 'أدخل رقماً صحيحاً.',
            'option_error' => 'اختر خياراً نشطاً.',
            'manager_error' => 'اختر موظفاً موجوداً.',
            'manager_self_error' => 'لا يمكن للموظف أن يكون مديراً لنفسه.',
            'status_error' => 'اختر حالة صحيحة.',
            'employee_code_unique' => 'رمز الموظف مستخدم بالفعل.',
            'public_slug_unique' => 'معرّف الرابط العام مستخدم بالفعل.',
            'work_email_unique' => 'بريد العمل مستخدم بالفعل.',
            'slug_error' => 'استخدم الأحرف الإنجليزية الصغيرة والأرقام والشرطات فقط.',
            'datetime_error' => 'أدخل تاريخ ووقت نشر صحيحين.',
            'upload_failed' => 'لم يكتمل رفع الصورة.',
            'upload_invalid' => 'اختر صورة لا يتجاوز حجمها 5 ميجابايت.',
            'upload_type' => 'تُقبل صور JPEG وPNG وWebP فقط.',
            'upload_decode' => 'تعذر فك ترميز الصورة المرفوعة بأمان.',
            'image_processing_unavailable' => 'معالجة الصور الآمنة غير متاحة على هذا الخادم.',
            'image_processing_failed' => 'تعذرت معالجة الصورة.',
            'upload_storage' => 'تعذر حفظ الصورة بأمان.',
        ],
    ];

    return $translations[$language === 'ar' ? 'ar' : 'en'];
}

function adminEmployeeFormDefaults(): array
{
    return [
        'employee_code' => '', 'public_slug' => '', 'first_name_en' => '',
        'middle_name_en' => '', 'last_name_en' => '', 'display_name_en' => '',
        'display_name_ar' => '', 'department_id' => '', 'designation_id' => '',
        'manager_employee_id' => '', 'branch_name_en' => '', 'branch_name_ar' => '',
        'work_email' => '', 'mobile' => '', 'office_phone' => '',
        'extension_number' => '', 'whatsapp_number' => '', 'photo_path' => '',
        'office_address_en' => '', 'office_address_ar' => '', 'map_url' => '',
        'linkedin_url' => '', 'facebook_url' => '', 'instagram_url' => '',
        'x_url' => '', 'website_url' => '', 'bio_en' => '', 'bio_ar' => '',
        'display_order' => '0', 'is_public' => '0', 'show_on_homepage' => '0',
        'homepage_display_order' => '0', 'status' => 'DRAFT', 'published_at' => '',
    ];
}

function adminEmployeeFormValues(array $source): array
{
    $values = adminEmployeeFormDefaults();

    foreach ($values as $key => $default) {
        if (in_array($key, ['is_public', 'show_on_homepage'], true)) {
            $values[$key] = isset($source[$key]) && (string)$source[$key] === '1'
                ? '1'
                : '0';
            continue;
        }

        $value = $source[$key] ?? $default;
        $values[$key] = is_scalar($value) ? trim((string)$value) : $default;
    }

    if ($values['published_at'] !== '') {
        $values['published_at'] = str_replace(' ', 'T', substr($values['published_at'], 0, 16));
    }

    return $values;
}

function adminEmployeeNormalizeCode(string $value): string
{
    $value = strtoupper(trim($value));
    $value = preg_replace('/[^A-Z0-9_-]+/', '-', $value) ?? '';

    return trim($value, '-');
}

function adminEmployeeNormalizeSlug(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';

    return trim($value, '-');
}

function adminEmployeeFormValidate(
    PDO $pdo,
    array $submitted,
    ?int $employeeId,
    bool $canPublish,
    ?array $existing
): array {
    $values = adminEmployeeFormValues($submitted);
    $values['employee_code'] = adminEmployeeNormalizeCode($values['employee_code']);
    $values['public_slug'] = adminEmployeeNormalizeSlug($values['public_slug']);
    $values['work_email'] = adminNormalizeEmail($values['work_email']);
    $errors = [];

    if (!$canPublish) {
        $publishValues = adminEmployeeFormValues(
            $existing ?? adminEmployeeFormDefaults()
        );

        foreach (['status', 'is_public', 'show_on_homepage', 'homepage_display_order', 'published_at'] as $field) {
            $values[$field] = $publishValues[$field];
        }
    }

    $required = ['employee_code', 'public_slug', 'first_name_en', 'display_name_en'];

    foreach ($required as $field) {
        if ($values[$field] === '') {
            $errors[$field] = 'required_error';
        }
    }

    $maximumLengths = [
        'employee_code' => 50, 'public_slug' => 190, 'first_name_en' => 100,
        'middle_name_en' => 100, 'last_name_en' => 100,
        'display_name_en' => 190, 'display_name_ar' => 190,
        'branch_name_en' => 150, 'branch_name_ar' => 150,
        'work_email' => 190, 'mobile' => 50, 'office_phone' => 50,
        'extension_number' => 30, 'whatsapp_number' => 50,
        'map_url' => 500, 'linkedin_url' => 500, 'facebook_url' => 500,
        'instagram_url' => 500, 'x_url' => 500, 'website_url' => 500,
        'office_address_en' => 2000, 'office_address_ar' => 2000,
        'bio_en' => 10000, 'bio_ar' => 10000,
    ];

    foreach ($maximumLengths as $field => $maximum) {
        if (mb_strlen($values[$field]) > $maximum) {
            $errors[$field] = 'length_error';
        }
    }

    if (
        $values['public_slug'] !== '' &&
        preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $values['public_slug']) !== 1
    ) {
        $errors['public_slug'] = 'slug_error';
    }

    if (
        $values['work_email'] !== '' &&
        filter_var($values['work_email'], FILTER_VALIDATE_EMAIL) === false
    ) {
        $errors['work_email'] = 'email_error';
    }

    foreach (['map_url', 'linkedin_url', 'facebook_url', 'instagram_url', 'x_url', 'website_url'] as $field) {
        if ($values[$field] !== '' && !adminEmployeeHttpUrlIsValid($values[$field])) {
            $errors[$field] = 'url_error';
        }
    }

    foreach (['display_order', 'homepage_display_order'] as $field) {
        if (filter_var($values[$field], FILTER_VALIDATE_INT) === false) {
            $errors[$field] = 'integer_error';
        }
    }

    $normalized = $values;

    foreach (['department_id', 'designation_id', 'manager_employee_id'] as $field) {
        $normalized[$field] = adminEmployeeNullablePositiveInteger($values[$field]);

        if ($values[$field] !== '' && $normalized[$field] === null) {
            $errors[$field] = $field === 'manager_employee_id'
                ? 'manager_error'
                : 'option_error';
        }
    }

    if (
        $normalized['department_id'] !== null &&
        !adminEmployeesRepositoryActiveOptionExists(
            $pdo,
            'website_employee_departments',
            $normalized['department_id']
        )
    ) {
        $errors['department_id'] = 'option_error';
    }

    if (
        $normalized['designation_id'] !== null &&
        !adminEmployeesRepositoryActiveOptionExists(
            $pdo,
            'website_employee_designations',
            $normalized['designation_id']
        )
    ) {
        $errors['designation_id'] = 'option_error';
    }

    if ($normalized['manager_employee_id'] !== null) {
        if ($employeeId !== null && $normalized['manager_employee_id'] === $employeeId) {
            $errors['manager_employee_id'] = 'manager_self_error';
        } elseif (adminEmployeesRepositoryFindById($pdo, $normalized['manager_employee_id']) === null) {
            $errors['manager_employee_id'] = 'manager_error';
        }
    }

    if (!isset($errors['employee_code']) && adminEmployeesRepositoryEmployeeCodeExists($pdo, $values['employee_code'], $employeeId)) {
        $errors['employee_code'] = 'employee_code_unique';
    }

    if (!isset($errors['public_slug']) && adminEmployeesRepositoryPublicSlugExists($pdo, $values['public_slug'], $employeeId)) {
        $errors['public_slug'] = 'public_slug_unique';
    }

    if ($values['work_email'] !== '' && !isset($errors['work_email']) && adminEmployeesRepositoryWorkEmailExists($pdo, $values['work_email'], $employeeId)) {
        $errors['work_email'] = 'work_email_unique';
    }

    $statuses = adminEmployeesRepositoryStatuses();

    if (!in_array($values['status'], $statuses, true)) {
        $errors['status'] = 'status_error';
    }

    $publishedAt = null;

    if ($values['published_at'] !== '') {
        $date = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $values['published_at']);
        $dateErrors = DateTimeImmutable::getLastErrors();

        if (
            $date === false ||
            (is_array($dateErrors) && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
        ) {
            $errors['published_at'] = 'datetime_error';
        } else {
            $publishedAt = $date->format('Y-m-d H:i:00');
        }
    }

    $normalized['display_order'] = (int)$values['display_order'];
    $normalized['homepage_display_order'] = (int)$values['homepage_display_order'];
    $normalized['is_public'] = $values['is_public'] === '1' ? 1 : 0;
    $normalized['show_on_homepage'] = $values['show_on_homepage'] === '1' ? 1 : 0;
    $normalized['published_at'] = $publishedAt;

    foreach ($normalized as $field => $value) {
        if (is_string($value) && $value === '' && !in_array($field, ['employee_code', 'public_slug', 'first_name_en', 'display_name_en'], true)) {
            $normalized[$field] = null;
        }
    }

    if (!$canPublish) {
        $normalized['status'] = $existing['status'] ?? 'DRAFT';
        $normalized['is_public'] = (int)($existing['is_public'] ?? 0);
        $normalized['show_on_homepage'] = (int)($existing['show_on_homepage'] ?? 0);
        $normalized['homepage_display_order'] = (int)($existing['homepage_display_order'] ?? 0);
        $normalized['published_at'] = is_array($existing)
            ? ($existing['published_at'] ?? null)
            : null;
    } elseif ($normalized['status'] === 'ACTIVE' && $normalized['is_public'] === 1) {
        $normalized['published_at'] = $normalized['published_at']
            ?? ($existing['published_at'] ?? date('Y-m-d H:i:00'));
    } else {
        $normalized['is_public'] = 0;
        $normalized['show_on_homepage'] = 0;
        $normalized['published_at'] = null;
    }

    return ['values' => $values, 'employee' => $normalized, 'errors' => $errors];
}

function adminEmployeeNullablePositiveInteger(string $value): ?int
{
    if ($value === '' || preg_match('/^[1-9][0-9]*$/', $value) !== 1) {
        return null;
    }

    return (int)$value;
}

function adminEmployeeHttpUrlIsValid(string $value): bool
{
    if (filter_var($value, FILTER_VALIDATE_URL) === false) {
        return false;
    }

    $scheme = strtolower((string)parse_url($value, PHP_URL_SCHEME));

    return in_array($scheme, ['http', 'https'], true);
}
