<?php

declare(strict_types=1);

require_once __DIR__ . '/employees.repository.php';

function adminEmployeesTranslations(string $language): array
{
    $translations = [
        'en' => [
            'employees' => 'Employees',
            'employee_directory' => 'Employee directory',
            'directory_description' => 'Search and review employee profiles, visibility, QR status and engagement.',
            'employee_count' => '%d employees',
            'search_employees' => 'Search employees',
            'search_placeholder' => 'Name, code, email, mobile or slug',
            'department' => 'Department',
            'designation' => 'Designation',
            'status' => 'Status',
            'public' => 'Public',
            'homepage' => 'Homepage',
            'qr_status' => 'QR status',
            'sort_by' => 'Sort by',
            'direction' => 'Direction',
            'page_size' => 'Page size',
            'apply_filters' => 'Apply filters',
            'reset' => 'Reset',
            'all' => 'All',
            'active' => 'Active',
            'inactive' => 'Inactive',
            'draft' => 'Draft',
            'archived' => 'Archived',
            'yes' => 'Yes',
            'no' => 'No',
            'public_profile' => 'Public profile',
            'not_public' => 'Not public',
            'on_homepage' => 'On homepage',
            'not_on_homepage' => 'Not on homepage',
            'qr_active' => 'QR active',
            'qr_inactive' => 'QR inactive',
            'qr_revoked' => 'QR revoked',
            'no_qr' => 'No QR',
            'profile_views' => 'Profile views',
            'qr_scans' => 'QR scans',
            'vcard_downloads' => 'vCard downloads',
            'last_scanned' => 'Last scanned',
            'updated' => 'Updated',
            'employee' => 'Employee',
            'code' => 'Code',
            'contact' => 'Contact',
            'visibility' => 'Visibility',
            'qr' => 'QR',
            'engagement' => 'Engagement',
            'actions' => 'Actions',
            'not_available' => 'Not available',
            'no_employees_found' => 'No employees found',
            'no_employees_description' => 'Employee records will appear here when they are available.',
            'no_matching_employees' => 'No matching employees',
            'try_adjusting_filters' => 'Try adjusting your filters or reset the directory view.',
            'management_unavailable' => 'Employee management is currently unavailable',
            'management_unavailable_description' => 'The directory could not be loaded. Please try again later.',
            'coming_future' => 'Coming in a future milestone',
            'showing_range' => 'Showing %d–%d of %d',
            'previous' => 'Previous',
            'next' => 'Next',
            'pagination' => 'Employee directory pages',
            'table_caption' => 'Filtered employee directory results',
            'employee_photo_alt' => 'Photo of %s',
            'open_public_profile' => 'Open public profile for %s',
            'sort_name' => 'Name',
            'sort_code' => 'Employee code',
            'sort_department' => 'Department',
            'sort_designation' => 'Designation',
            'sort_status' => 'Status',
            'sort_updated' => 'Last updated',
            'sort_display_order' => 'Display order',
            'sort_homepage_order' => 'Homepage order',
            'sort_published' => 'Published date',
            'ascending' => 'Ascending',
            'descending' => 'Descending',
            'filters' => 'Employee filters',
            'email' => 'Email',
            'mobile' => 'Mobile',
            'add_employee' => 'Add employee',
            'edit_employee' => 'Edit employee',
        ],
        'ar' => [
            'employees' => 'الموظفون',
            'employee_directory' => 'دليل الموظفين',
            'directory_description' => 'ابحث وراجع ملفات الموظفين وحالة الظهور ورمز QR والتفاعل.',
            'employee_count' => '%d موظف',
            'search_employees' => 'البحث عن الموظفين',
            'search_placeholder' => 'الاسم أو الرمز أو البريد أو الجوال أو الرابط',
            'department' => 'القسم',
            'designation' => 'المسمى الوظيفي',
            'status' => 'الحالة',
            'public' => 'عام',
            'homepage' => 'الصفحة الرئيسية',
            'qr_status' => 'حالة QR',
            'sort_by' => 'الترتيب حسب',
            'direction' => 'اتجاه الترتيب',
            'page_size' => 'حجم الصفحة',
            'apply_filters' => 'تطبيق الفلاتر',
            'reset' => 'إعادة تعيين',
            'all' => 'الكل',
            'active' => 'نشط',
            'inactive' => 'غير نشط',
            'draft' => 'مسودة',
            'archived' => 'مؤرشف',
            'yes' => 'نعم',
            'no' => 'لا',
            'public_profile' => 'الملف العام',
            'not_public' => 'غير عام',
            'on_homepage' => 'ظاهر في الرئيسية',
            'not_on_homepage' => 'غير ظاهر في الرئيسية',
            'qr_active' => 'QR نشط',
            'qr_inactive' => 'QR غير نشط',
            'qr_revoked' => 'QR ملغى',
            'no_qr' => 'لا يوجد QR',
            'profile_views' => 'مشاهدات الملف',
            'qr_scans' => 'مسح QR',
            'vcard_downloads' => 'تنزيلات vCard',
            'last_scanned' => 'آخر مسح',
            'updated' => 'آخر تحديث',
            'employee' => 'الموظف',
            'code' => 'الرمز',
            'contact' => 'التواصل',
            'visibility' => 'الظهور',
            'qr' => 'QR',
            'engagement' => 'التفاعل',
            'actions' => 'الإجراءات',
            'not_available' => 'غير متاح',
            'no_employees_found' => 'لا يوجد موظفون',
            'no_employees_description' => 'ستظهر سجلات الموظفين هنا عند توفرها.',
            'no_matching_employees' => 'لا توجد نتائج مطابقة',
            'try_adjusting_filters' => 'جرّب تعديل الفلاتر أو إعادة تعيين عرض الدليل.',
            'management_unavailable' => 'إدارة الموظفين غير متاحة حالياً',
            'management_unavailable_description' => 'تعذر تحميل الدليل. يرجى المحاولة لاحقاً.',
            'coming_future' => 'قادم في مرحلة مستقبلية',
            'showing_range' => 'عرض %d–%d من %d',
            'previous' => 'السابق',
            'next' => 'التالي',
            'pagination' => 'صفحات دليل الموظفين',
            'table_caption' => 'نتائج دليل الموظفين بعد التصفية',
            'employee_photo_alt' => 'صورة %s',
            'open_public_profile' => 'فتح الملف العام لـ %s',
            'sort_name' => 'الاسم',
            'sort_code' => 'رمز الموظف',
            'sort_department' => 'القسم',
            'sort_designation' => 'المسمى الوظيفي',
            'sort_status' => 'الحالة',
            'sort_updated' => 'آخر تحديث',
            'sort_display_order' => 'ترتيب العرض',
            'sort_homepage_order' => 'ترتيب الصفحة الرئيسية',
            'sort_published' => 'تاريخ النشر',
            'ascending' => 'تصاعدي',
            'descending' => 'تنازلي',
            'filters' => 'فلاتر الموظفين',
            'email' => 'البريد الإلكتروني',
            'mobile' => 'الجوال',
            'add_employee' => 'إضافة موظف',
            'edit_employee' => 'تعديل الموظف',
        ],
    ];

    return $translations[$language] ?? $translations['en'];
}

function adminEmployeesQueryValue(array $query, string $key): ?string
{
    $value = $query[$key] ?? null;

    return is_string($value) ? $value : null;
}

function adminEmployeesNormalizeSearch(?string $search): string
{
    $search = preg_replace('/\s+/u', ' ', trim((string)$search));

    return mb_substr(is_string($search) ? $search : '', 0, 190);
}

function adminEmployeesPositiveInteger(?string $value): ?int
{
    if (!is_string($value) || preg_match('/^[1-9][0-9]*$/', $value) !== 1) {
        return null;
    }

    $number = (int)$value;

    return $number > 0 ? $number : null;
}

function adminEmployeesBooleanFilter(?string $value): ?int
{
    return match ($value) {
        '1' => 1,
        '0' => 0,
        default => null,
    };
}

function adminEmployeesOptionHasId(array $options, ?int $id): bool
{
    if ($id === null) {
        return false;
    }

    foreach ($options as $option) {
        if ((int)($option['id'] ?? 0) === $id) {
            return true;
        }
    }

    return false;
}

function adminEmployeesBuildUrl(array $state, array $overrides = []): string
{
    $parameters = [
        'lang' => $state['language'] ?? 'en',
        'search' => $state['filters']['search'] ?? '',
        'department_id' => $state['filters']['department_id'] ?? null,
        'designation_id' => $state['filters']['designation_id'] ?? null,
        'status' => $state['filters']['status'] ?? null,
        'is_public' => $state['filters']['is_public'] ?? null,
        'show_on_homepage' => $state['filters']['show_on_homepage'] ?? null,
        'qr_status' => $state['filters']['qr_status'] ?? null,
        'sort' => $state['sort'] ?? 'display_order',
        'direction' => $state['direction'] ?? 'asc',
        'per_page' => $state['per_page'] ?? 20,
        'page' => $state['page'] ?? 1,
    ];
    $parameters = array_replace($parameters, $overrides);

    foreach ($parameters as $key => $value) {
        if ($value === null || $value === '') {
            unset($parameters[$key]);
        }
    }

    if (($parameters['page'] ?? 1) === 1) {
        unset($parameters['page']);
    }

    return '/admin/employees/?' . http_build_query(
        $parameters,
        '',
        '&',
        PHP_QUERY_RFC3986
    );
}

function adminEmployeesBuildViewModel(
    PDO $pdo,
    string $language,
    array $query
): array {
    $departments = adminEmployeesRepositoryDepartments($pdo);
    $designations = adminEmployeesRepositoryDesignations($pdo);
    $statuses = adminEmployeesRepositoryStatuses();
    $qrStatuses = adminEmployeesRepositoryQrStatuses();
    $sortMap = adminEmployeesRepositorySortMap();
    $departmentId = adminEmployeesPositiveInteger(
        adminEmployeesQueryValue($query, 'department_id')
    );
    $designationId = adminEmployeesPositiveInteger(
        adminEmployeesQueryValue($query, 'designation_id')
    );
    $statusCandidate = strtoupper(
        trim((string)adminEmployeesQueryValue($query, 'status'))
    );
    $qrStatusCandidate = strtoupper(
        trim((string)adminEmployeesQueryValue($query, 'qr_status'))
    );
    $sortCandidate = trim((string)adminEmployeesQueryValue($query, 'sort'));
    $directionCandidate = strtolower(
        trim((string)adminEmployeesQueryValue($query, 'direction'))
    );
    $perPageCandidate = adminEmployeesPositiveInteger(
        adminEmployeesQueryValue($query, 'per_page')
    );
    $pageCandidate = adminEmployeesPositiveInteger(
        adminEmployeesQueryValue($query, 'page')
    );
    $filters = [
        'search' => adminEmployeesNormalizeSearch(
            adminEmployeesQueryValue($query, 'search')
        ),
        'department_id' => adminEmployeesOptionHasId($departments, $departmentId)
            ? $departmentId
            : null,
        'designation_id' => adminEmployeesOptionHasId($designations, $designationId)
            ? $designationId
            : null,
        'status' => in_array($statusCandidate, $statuses, true)
            ? $statusCandidate
            : null,
        'is_public' => adminEmployeesBooleanFilter(
            adminEmployeesQueryValue($query, 'is_public')
        ),
        'show_on_homepage' => adminEmployeesBooleanFilter(
            adminEmployeesQueryValue($query, 'show_on_homepage')
        ),
        'qr_status' => in_array($qrStatusCandidate, $qrStatuses, true)
            ? $qrStatusCandidate
            : null,
    ];
    $sort = array_key_exists($sortCandidate, $sortMap)
        ? $sortCandidate
        : 'display_order';
    $direction = in_array($directionCandidate, ['asc', 'desc'], true)
        ? $directionCandidate
        : 'asc';
    $perPage = in_array(
        $perPageCandidate,
        ADMIN_EMPLOYEES_PER_PAGE_OPTIONS,
        true
    ) ? $perPageCandidate : 20;
    $total = adminEmployeesRepositoryCount($pdo, $filters);
    $totalPages = max(1, (int)ceil($total / $perPage));
    $page = min($pageCandidate ?? 1, $totalPages);
    $offset = ($page - 1) * $perPage;
    $employees = adminEmployeesRepositoryList(
        $pdo,
        $filters,
        $sort,
        $direction,
        $perPage,
        $offset
    );
    $hasFilters =
        $filters['search'] !== '' ||
        $filters['department_id'] !== null ||
        $filters['designation_id'] !== null ||
        $filters['status'] !== null ||
        $filters['is_public'] !== null ||
        $filters['show_on_homepage'] !== null ||
        $filters['qr_status'] !== null;
    $state = [
        'language' => $language,
        'filters' => $filters,
        'sort' => $sort,
        'direction' => $direction,
        'page' => $page,
        'per_page' => $perPage,
    ];

    return $state + [
        'text' => adminEmployeesTranslations($language),
        'employees' => $employees,
        'departments' => $departments,
        'designations' => $designations,
        'statuses' => $statuses,
        'qr_statuses' => $qrStatuses,
        'sort_options' => array_keys($sortMap),
        'per_page_options' => ADMIN_EMPLOYEES_PER_PAGE_OPTIONS,
        'total' => $total,
        'total_pages' => $totalPages,
        'from' => $total === 0 ? 0 : $offset + 1,
        'to' => min($offset + $perPage, $total),
        'has_filters' => $hasFilters,
        'pagination_base_url' => adminEmployeesBuildUrl(
            $state,
            ['page' => null]
        ),
        'reset_url' => '/admin/employees/?' . http_build_query(
            ['lang' => $language],
            '',
            '&',
            PHP_QUERY_RFC3986
        ),
    ];
}

function adminEmployeeLocalizedValue(
    array $employee,
    string $base,
    string $language
): string {
    $english = trim((string)($employee[$base . '_en'] ?? ''));
    $arabic = trim((string)($employee[$base . '_ar'] ?? ''));

    if ($language === 'ar' && $arabic !== '') {
        return $arabic;
    }

    return $english !== '' ? $english : $arabic;
}

function adminEmployeeInitials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name));
    $initials = '';

    foreach (is_array($parts) ? $parts : [] as $part) {
        if ($part === '') {
            continue;
        }

        $initials .= mb_substr($part, 0, 1);
        if (mb_strlen($initials) >= 2) {
            break;
        }
    }

    return mb_strtoupper($initials);
}

function adminEmployeePhotoPathMatches(array $employee): bool
{
    $employeeId = $employee['id'] ?? null;

    if (
        (!is_int($employeeId) && !ctype_digit((string)$employeeId)) ||
        (int)$employeeId < 1
    ) {
        return false;
    }

    $expected = '/uploads/employee-cards/employees/'
        . (int)$employeeId
        . '/profile.webp';

    return is_string($employee['photo_path'] ?? null)
        && $employee['photo_path'] === $expected;
}

function adminEmployeePhotoFilePath(array $employee): ?string
{
    if (!adminEmployeePhotoPathMatches($employee)) {
        return null;
    }

    $root = realpath(
        dirname(__DIR__, 2)
        . DIRECTORY_SEPARATOR . 'uploads'
        . DIRECTORY_SEPARATOR . 'employee-cards'
        . DIRECTORY_SEPARATOR . 'employees'
    );

    if ($root === false || !is_dir($root)) {
        return null;
    }

    $employeeId = (int)$employee['id'];
    $directoryCandidate = $root . DIRECTORY_SEPARATOR . $employeeId;

    if (is_link($directoryCandidate)) {
        return null;
    }

    $directory = realpath($directoryCandidate);

    if (
        $directory === false ||
        !is_dir($directory) ||
        !adminEmployeePathIsInside($directory, $root)
    ) {
        return null;
    }

    $fileCandidate = $directory . DIRECTORY_SEPARATOR . 'profile.webp';

    if (is_link($fileCandidate)) {
        return null;
    }

    $file = realpath($fileCandidate);

    if (
        $file === false ||
        !is_file($file) ||
        basename($file) !== 'profile.webp' ||
        !adminEmployeePathIsInside($file, $directory) ||
        !adminEmployeePathIsInside($file, $root) ||
        !class_exists('finfo')
    ) {
        return null;
    }

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);

    return $fileInfo->file($file) === 'image/webp' ? $file : null;
}

function adminEmployeePathIsInside(string $candidate, string $root): bool
{
    $candidate = str_replace('\\', '/', $candidate);
    $root = rtrim(str_replace('\\', '/', $root), '/');

    if (DIRECTORY_SEPARATOR === '\\') {
        $candidate = strtolower($candidate);
        $root = strtolower($root);
    }

    return str_starts_with($candidate, $root . '/');
}

function adminEmployeeSafePhotoUrl(mixed $employee): ?string
{
    if (!is_array($employee) || adminEmployeePhotoFilePath($employee) === null) {
        return null;
    }

    $url = '/admin/employees/photo.php?id=' . (int)$employee['id'];
    $updatedAt = $employee['updated_at'] ?? null;

    if (is_string($updatedAt) && trim($updatedAt) !== '') {
        $url .= '&v=' . substr(hash('sha256', $updatedAt), 0, 12);
    }

    return $url;
}

function adminEmployeePublicProfileUrl(
    mixed $slug,
    string $language
): ?string {
    if (
        !is_string($slug) ||
        preg_match('/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/', $slug) !== 1
    ) {
        return null;
    }

    $url = '/team/' . rawurlencode($slug) . '/';

    return $language === 'ar' ? $url . '?lang=ar' : $url;
}

function adminEmployeeFormatDate(mixed $value, string $fallback): string
{
    $timestamp = is_string($value) ? strtotime($value) : false;

    return $timestamp !== false ? date('Y-m-d H:i', $timestamp) : $fallback;
}

function adminEmployeeStatusLabel(string $status, array $text): string
{
    return match ($status) {
        'ACTIVE' => $text['active'],
        'INACTIVE' => $text['inactive'],
        'DRAFT' => $text['draft'],
        'ARCHIVED' => $text['archived'],
        default => $text['not_available'],
    };
}

function adminEmployeeStatusVariant(string $status): string
{
    return match ($status) {
        'ACTIVE' => 'green',
        'DRAFT' => 'warning',
        'ARCHIVED' => 'danger',
        default => 'neutral',
    };
}

function adminEmployeeQrLabel(?string $status, array $text): string
{
    return match ($status) {
        'ACTIVE' => $text['qr_active'],
        'INACTIVE' => $text['qr_inactive'],
        'REVOKED' => $text['qr_revoked'],
        default => $text['no_qr'],
    };
}

function adminEmployeeQrVariant(?string $status): string
{
    return match ($status) {
        'ACTIVE' => 'green',
        'REVOKED' => 'danger',
        default => 'neutral',
    };
}
