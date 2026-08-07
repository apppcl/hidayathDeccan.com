<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout/admin.layout.php';
require_once __DIR__ . '/../includes/home.controller.php';
require_once __DIR__ . '/../includes/home.view.php';

adminSendShellSecurityHeaders();

$administrator = adminRequirePermission(
    $adminDatabase,
    'website.view'
);

$shell = adminCreateShellContext(
    $adminDatabase,
    $administrator
);

$homeText = adminHomeTranslations(
    $shell['language']
);

$homeView = null;
$loadError = false;

try {
    $homeView = adminHomeController(
        $adminDatabase,
        $shell['language']
    );
} catch (Throwable $exception) {
    error_log(
        'Admin homepage CMS load failed: ' .
        $exception->getMessage()
    );

    $loadError = true;
}

$page = [
    'title' => $homeText['home'],
    'active_route' => 'home',
    'breadcrumbs' => [
        [
            'label' => $shell['text']['dashboard'],
            'url' => '/admin/dashboard/',
        ],
        [
            'label' => $homeText['home'],
            'url' => '/admin/home/',
        ],
    ],
];

adminRenderPageStart(
    $adminDatabase,
    $shell,
    $page
);

if ($loadError || $homeView === null) {
    adminRenderEmptyState([
        'title' => $homeText['management_unavailable'],
        'description' =>
            $homeText['management_unavailable_description'],
        'icon' => 'website',
    ]);
} else {
    adminHomeRenderView(
        $homeView,
        $homeText,
        $shell['language']
    );
}

adminRenderPageEnd($shell);
