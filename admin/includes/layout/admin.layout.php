<?php

declare(strict_types=1);

require_once __DIR__ . '/admin.headers.php';
require_once __DIR__ . '/admin.icons.php';
require_once __DIR__ . '/admin.components.php';
require_once __DIR__ . '/admin.navigation.php';
require_once __DIR__ . '/admin.breadcrumbs.php';
require_once __DIR__ . '/admin.flash.php';

function adminVersionedAssetUrl(string $relativePath): string
{
    $relativePath = trim(str_replace('\\', '/', $relativePath), '/');
    $plainUrl = '/admin/' . $relativePath;
    $adminRoot = realpath(dirname(__DIR__, 2));

    if ($relativePath === '' || $adminRoot === false) {
        return $plainUrl;
    }

    $candidate = $adminRoot . DIRECTORY_SEPARATOR
        . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    $assetFile = realpath($candidate);
    $rootPrefix = rtrim($adminRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

    if (
        $assetFile === false ||
        !str_starts_with($assetFile, $rootPrefix) ||
        !is_file($assetFile)
    ) {
        return $plainUrl;
    }

    $modifiedAt = @filemtime($assetFile);

    return $modifiedAt === false
        ? $plainUrl
        : $plainUrl . '?v=' . $modifiedAt;
}

function adminShellTranslations(string $language): array
{
    $translations = [
        'en' => [
            'brand_alt' => 'Hidayath Deccan',
            'portal_label' => 'Administration Portal',
            'skip_to_content' => 'Skip to main content',
            'primary_navigation' => 'Primary navigation',
            'open_navigation' => 'Open navigation',
            'close_navigation' => 'Close navigation',
            'collapse_navigation' => 'Collapse navigation',
            'expand_navigation' => 'Expand navigation',
            'secure_workspace' => 'Secure administration workspace',
            'coming_later' => 'Module not yet available',
            'search' => 'Search administration',
            'search_unavailable' => 'Search will be available in a future milestone',
            'notifications' => 'Notifications',
            'notifications_unconfigured' => 'Notifications are not configured',
            'notifications_description' => 'System notifications will appear here when the notification service is enabled.',
            'language' => 'Language',
            'english' => 'English',
            'arabic' => 'العربية',
            'user_menu' => 'Open user menu',
            'active_roles' => 'Active roles',
            'no_active_roles' => 'No active roles',
            'sign_out' => 'Sign out',
            'breadcrumbs' => 'Breadcrumbs',
            'notification' => 'Notification',
            'footer_text' => 'Hidayath Deccan Administration Portal',
            'nav_dashboard' => 'Dashboard',
            'nav_website' => 'Website',
            'nav_content' => 'Content',
            'nav_employees' => 'Employees',
            'nav_crm' => 'CRM',
            'nav_hr' => 'HR',
            'nav_reports' => 'Reports',
            'nav_settings' => 'Settings',
            'dashboard' => 'Dashboard',
            'home' => 'Home',
            'about' => 'About',
            'businesses' => 'Businesses',
            'solutions' => 'Solutions',
            'projects' => 'Projects',
            'careers' => 'Careers',
            'contact' => 'Contact',
            'pages' => 'Pages',
            'menus' => 'Menus',
            'news' => 'News',
            'media' => 'Media',
            'employees' => 'Employees',
            'employee_cards' => 'Employee Cards',
            'departments' => 'Departments',
            'designations' => 'Designations',
            'qr_codes' => 'QR Codes',
            'analytics' => 'Analytics',
            'leads' => 'Leads',
            'quote_requests' => 'Quote Requests',
            'messages' => 'Messages',
            'jobs' => 'Jobs',
            'applications' => 'Applications',
            'visitors' => 'Visitors',
            'reports' => 'Reports',
            'users' => 'Users',
            'roles' => 'Roles',
            'smtp' => 'SMTP',
            'branding' => 'Branding',
            'system' => 'System',
            'welcome' => 'Welcome back, %s',
            'welcome_intro' => 'Your secure administration workspace is ready.',
            'foundation_ready' => 'Administration foundation ready',
            'foundation_description' => 'Authentication, role access and the reusable administration shell are active.',
            'authentication_status' => 'Authentication status',
            'authenticated' => 'Secure session active',
            'permission_count' => 'Permission count',
            'last_login' => 'Last login',
            'not_available' => 'Not available',
            'dashboard_overview' => 'Access overview',
            'dashboard_overview_intro' => 'Live information from your authenticated administrator account.',
            'hero_kicker' => 'Secure administration workspace',
            'role_summary' => 'Role access',
            'preferred_language' => 'Preferred language',
            'current_date' => 'Current date',
            'current_time' => 'Current time',
            'account_status' => 'Account status',
            'account_active' => 'Active',
            'session_expiry' => 'Session expiry',
            'session_expiry_detail' => 'Based on the current secure session limits',
            'view_public_website' => 'View public website',
            'quick_actions' => 'Quick actions',
            'account_information' => 'Account and session information',
            'page_title_format' => '%s | Hidayath Deccan Administration',
        ],
        'ar' => [
            'brand_alt' => 'هداية ديكان',
            'portal_label' => 'بوابة الإدارة',
            'skip_to_content' => 'الانتقال إلى المحتوى الرئيسي',
            'primary_navigation' => 'التنقل الرئيسي',
            'open_navigation' => 'فتح قائمة التنقل',
            'close_navigation' => 'إغلاق قائمة التنقل',
            'collapse_navigation' => 'طي قائمة التنقل',
            'expand_navigation' => 'توسيع قائمة التنقل',
            'secure_workspace' => 'مساحة إدارة آمنة',
            'coming_later' => 'الوحدة غير متاحة بعد',
            'search' => 'البحث في الإدارة',
            'search_unavailable' => 'سيتوفر البحث في مرحلة لاحقة',
            'notifications' => 'الإشعارات',
            'notifications_unconfigured' => 'الإشعارات غير مهيأة',
            'notifications_description' => 'ستظهر إشعارات النظام هنا عند تفعيل خدمة الإشعارات.',
            'language' => 'اللغة',
            'english' => 'English',
            'arabic' => 'العربية',
            'user_menu' => 'فتح قائمة المستخدم',
            'active_roles' => 'الأدوار النشطة',
            'no_active_roles' => 'لا توجد أدوار نشطة',
            'sign_out' => 'تسجيل الخروج',
            'breadcrumbs' => 'مسار التنقل',
            'notification' => 'إشعار',
            'footer_text' => 'بوابة إدارة هداية ديكان',
            'nav_dashboard' => 'لوحة التحكم',
            'nav_website' => 'الموقع الإلكتروني',
            'nav_content' => 'المحتوى',
            'nav_employees' => 'الموظفون',
            'nav_crm' => 'إدارة العملاء',
            'nav_hr' => 'الموارد البشرية',
            'nav_reports' => 'التقارير',
            'nav_settings' => 'الإعدادات',
            'dashboard' => 'لوحة التحكم',
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'businesses' => 'الأعمال',
            'solutions' => 'الحلول',
            'projects' => 'المشاريع',
            'careers' => 'الوظائف',
            'contact' => 'اتصل بنا',
            'pages' => 'الصفحات',
            'menus' => 'القوائم',
            'news' => 'الأخبار',
            'media' => 'الوسائط',
            'employees' => 'الموظفون',
            'employee_cards' => 'بطاقات الموظفين',
            'departments' => 'الأقسام',
            'designations' => 'المسميات الوظيفية',
            'qr_codes' => 'رموز QR',
            'analytics' => 'التحليلات',
            'leads' => 'العملاء المحتملون',
            'quote_requests' => 'طلبات عروض الأسعار',
            'messages' => 'الرسائل',
            'jobs' => 'الوظائف',
            'applications' => 'طلبات التوظيف',
            'visitors' => 'الزوار',
            'reports' => 'التقارير',
            'users' => 'المستخدمون',
            'roles' => 'الأدوار',
            'smtp' => 'البريد SMTP',
            'branding' => 'الهوية البصرية',
            'system' => 'النظام',
            'welcome' => 'مرحباً بعودتك، %s',
            'welcome_intro' => 'مساحة الإدارة الآمنة جاهزة للاستخدام.',
            'foundation_ready' => 'أساس الإدارة جاهز',
            'foundation_description' => 'المصادقة وصلاحيات الأدوار وواجهة الإدارة القابلة لإعادة الاستخدام نشطة.',
            'authentication_status' => 'حالة المصادقة',
            'authenticated' => 'الجلسة الآمنة نشطة',
            'permission_count' => 'عدد الصلاحيات',
            'last_login' => 'آخر تسجيل دخول',
            'not_available' => 'غير متاح',
            'dashboard_overview' => 'نظرة عامة على الوصول',
            'dashboard_overview_intro' => 'معلومات مباشرة من حساب المسؤول المصادق عليه.',
            'hero_kicker' => 'مساحة إدارة آمنة',
            'role_summary' => 'صلاحيات الدور',
            'preferred_language' => 'اللغة المفضلة',
            'current_date' => 'التاريخ الحالي',
            'current_time' => 'الوقت الحالي',
            'account_status' => 'حالة الحساب',
            'account_active' => 'نشط',
            'session_expiry' => 'انتهاء الجلسة',
            'session_expiry_detail' => 'استناداً إلى حدود الجلسة الآمنة الحالية',
            'view_public_website' => 'عرض الموقع العام',
            'quick_actions' => 'إجراءات سريعة',
            'account_information' => 'معلومات الحساب والجلسة',
            'page_title_format' => '%s | إدارة هداية ديكان',
        ],
    ];

    return $translations[$language] ?? $translations['en'];
}

function adminLoadActiveRoles(PDO $pdo, int $adminUserId): array
{
    if ($adminUserId <= 0) {
        return [];
    }

    $statement = $pdo->prepare("
        SELECT
            role.id,
            role.role_code,
            role.role_name_en,
            role.role_name_ar
        FROM website_admin_user_roles user_role
        INNER JOIN website_admin_roles role
            ON role.id = user_role.role_id
           AND role.status = 'ACTIVE'
        WHERE user_role.admin_user_id = ?
        ORDER BY role.display_order, role.role_name_en
    ");
    $statement->execute([$adminUserId]);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function adminAuthenticatedDisplayName(array $user, string $language): string
{
    $arabicName = trim((string)($user['display_name_ar'] ?? ''));
    $englishName = trim((string)($user['display_name_en'] ?? ''));
    $email = trim((string)($user['email'] ?? ''));

    if ($language === 'ar' && $arabicName !== '') {
        return $arabicName;
    }

    if ($englishName !== '') {
        return $englishName;
    }

    return $email !== '' ? $email : '—';
}

function adminTranslatedRoleNames(array $roles, string $language): array
{
    $names = [];

    foreach ($roles as $role) {
        $arabicName = trim((string)($role['role_name_ar'] ?? ''));
        $englishName = trim((string)($role['role_name_en'] ?? ''));
        $roleCode = trim((string)($role['role_code'] ?? ''));
        $name = $language === 'ar' && $arabicName !== ''
            ? $arabicName
            : $englishName;

        if ($name === '') {
            $name = $roleCode;
        }

        if ($name !== '') {
            $names[] = $name;
        }
    }

    return $names;
}

function adminCreateShellContext(PDO $pdo, array $user): array
{
    $language = adminResolveShellLanguage(
        $_GET['lang'] ?? null,
        $user['preferred_language'] ?? null
    );
    $adminUserId = adminCurrentUserId() ?? 0;
    $roles = adminLoadActiveRoles($pdo, $adminUserId);

    return [
        'language' => $language,
        'direction' => $language === 'ar' ? 'rtl' : 'ltr',
        'text' => adminShellTranslations($language),
        'user' => $user,
        'user_name' => adminAuthenticatedDisplayName($user, $language),
        'roles' => $roles,
        'role_names' => adminTranslatedRoleNames($roles, $language),
        'permissions' => adminCurrentPermissions($pdo),
    ];
}

function adminShellSessionExpiryTimestamp(): ?int
{
    $startedAt = (int)($_SESSION['admin_session_started_at'] ?? 0);
    $lastActivityAt = (int)($_SESSION['admin_last_activity_at'] ?? 0);

    if ($startedAt <= 0 || $lastActivityAt <= 0) {
        return null;
    }

    return min(
        $startedAt + ADMIN_SESSION_ABSOLUTE_SECONDS,
        $lastActivityAt + ADMIN_SESSION_IDLE_SECONDS
    );
}

function adminRenderTopbar(array $context, array $page): void
{
    $text = $context['text'];
    $userName = $context['user_name'];
    $roleNames = $context['role_names'];
    $roleSummary = $roleNames !== []
        ? implode(' · ', $roleNames)
        : $text['no_active_roles'];
    $initial = mb_strtoupper(mb_substr($userName, 0, 1));
    ?>
    <header class="admin-topbar">
        <div class="topbar-primary">
            <div class="topbar-heading">
                <a class="icon-button mobile-menu-button" href="#admin-sidebar" data-sidebar-open aria-controls="admin-sidebar" aria-label="<?= adminEscape($text['open_navigation']) ?>">
                    <?= adminIcon('menu') ?>
                </a>
                <button class="icon-button sidebar-collapse-button" type="button" data-sidebar-collapse aria-controls="admin-sidebar" aria-pressed="false" aria-label="<?= adminEscape($text['collapse_navigation']) ?>" data-collapse-label="<?= adminEscape($text['collapse_navigation']) ?>" data-expand-label="<?= adminEscape($text['expand_navigation']) ?>">
                    <?= adminIcon('collapse') ?>
                </button>
                <div>
                    <h1><?= adminEscape($page['title']) ?></h1>
                    <?php adminRenderBreadcrumbs($page['breadcrumbs'] ?? [], $text['breadcrumbs'], $context['language']); ?>
                </div>
            </div>

            <div class="topbar-actions">
                <div class="topbar-search" aria-disabled="true" title="<?= adminEscape($text['search_unavailable']) ?>">
                    <?= adminIcon('search') ?>
                    <span><?= adminEscape($text['search']) ?></span>
                    <kbd aria-hidden="true">/</kbd>
                </div>
                <details class="notification-menu" data-shell-dropdown>
                    <summary class="icon-button" aria-label="<?= adminEscape($text['notifications']) ?>" aria-expanded="false">
                        <?= adminIcon('bell') ?>
                    </summary>
                    <div class="notification-menu__panel">
                        <span class="notification-menu__icon"><?= adminIcon('bell') ?></span>
                        <strong><?= adminEscape($text['notifications_unconfigured']) ?></strong>
                        <p><?= adminEscape($text['notifications_description']) ?></p>
                    </div>
                </details>
                <div class="language-switcher" aria-label="<?= adminEscape($text['language']) ?>">
                    <?= adminIcon('language') ?>
                    <a href="<?= adminEscape(adminShellLanguageUrl('en')) ?>" lang="en" hreflang="en" <?= $context['language'] === 'en' ? 'aria-current="page"' : '' ?>><?= adminEscape($text['english']) ?></a>
                    <span aria-hidden="true">/</span>
                    <a href="<?= adminEscape(adminShellLanguageUrl('ar')) ?>" lang="ar" hreflang="ar" <?= $context['language'] === 'ar' ? 'aria-current="page"' : '' ?>><?= adminEscape($text['arabic']) ?></a>
                </div>

                <details class="user-menu" data-shell-dropdown data-user-menu>
                    <summary aria-label="<?= adminEscape($text['user_menu']) ?>" aria-expanded="false">
                        <span class="user-avatar" aria-hidden="true"><?= adminEscape($initial) ?></span>
                        <span class="user-summary">
                            <strong><?= adminEscape($userName) ?></strong>
                            <small><?= adminEscape($roleSummary) ?></small>
                        </span>
                        <?= adminIcon('chevron', 'icon user-menu__chevron') ?>
                    </summary>
                    <div class="user-menu__panel">
                        <div class="user-menu__identity">
                            <strong><?= adminEscape($userName) ?></strong>
                            <span><?= adminEscape($text['active_roles']) ?></span>
                            <small><?= adminEscape($roleSummary) ?></small>
                        </div>
                        <form method="post" action="/admin/logout.php">
                            <?= adminCsrfField() ?>
                            <button type="submit" class="user-menu__logout">
                                <?= adminIcon('logout') ?>
                                <span><?= adminEscape($text['sign_out']) ?></span>
                            </button>
                        </form>
                    </div>
                </details>
            </div>
        </div>
    </header>
    <?php
}

function adminRenderPageStart(PDO $pdo, array $context, array $page): void
{
    $text = $context['text'];
    $documentTitle = sprintf($text['page_title_format'], $page['title']);
    $stylesheetUrl = adminVersionedAssetUrl('assets/css/admin.css');
    $scriptUrl = adminVersionedAssetUrl('assets/js/admin.js');
    ?>
    <!doctype html>
    <html lang="<?= adminEscape($context['language']) ?>" dir="<?= adminEscape($context['direction']) ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light">
        <title><?= adminEscape($documentTitle) ?></title>
        <link rel="stylesheet" href="<?= adminEscape($stylesheetUrl) ?>">
        <script src="<?= adminEscape($scriptUrl) ?>" defer></script>
    </head>
    <body>
        <a class="skip-link" href="#admin-main"><?= adminEscape($text['skip_to_content']) ?></a>
        <?php adminRenderSidebar($pdo, $text, $page['active_route'], $context['language']); ?>
        <div class="admin-shell">
            <?php adminRenderTopbar($context, $page); ?>
            <main class="admin-main" id="admin-main" tabindex="-1">
                <div class="page-container">
                    <?php adminRenderFlash($text); ?>
    <?php
}

function adminRenderPageEnd(array $context): void
{
    ?>
                </div>
            </main>
            <footer class="admin-footer">
                <span><?= adminEscape($context['text']['footer_text']) ?></span>
                <span aria-hidden="true">·</span>
                <span><?= adminEscape((string)date('Y')) ?></span>
            </footer>
        </div>
    </body>
    </html>
    <?php
}
