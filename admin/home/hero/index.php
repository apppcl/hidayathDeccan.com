<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/layout/admin.layout.php';
require_once __DIR__ . '/../../includes/home.hero.controller.php';
require_once __DIR__ . '/../../includes/home.hero.view.php';

adminSendShellSecurityHeaders();

$administrator = adminRequirePermission(
    $adminDatabase,
    'website.view'
);

$shell = adminCreateShellContext(
    $adminDatabase,
    $administrator
);

$heroText = adminHomeHeroTranslations(
    $shell['language']
);

$heroView = null;
$loadError = false;

try {
    $heroView = adminHomeHeroController(
        $adminDatabase,
        $administrator,
        $shell['language']
    );
} catch (Throwable $exception) {
    error_log(
        'Admin Hero CMS load failed: ' .
        $exception->getMessage()
    );

    $loadError = true;
}

$page = [
    'title' => $heroText['hero_manager'],
    'active_route' => 'home',
    'breadcrumbs' => [
        [
            'label' => $shell['text']['dashboard'],
            'url' => '/admin/dashboard/',
        ],
        [
            'label' => adminHomeTranslations(
                $shell['language']
            )['home'],
            'url' => '/admin/home/',
        ],
        [
            'label' => $heroText['hero_manager'],
            'url' => '/admin/home/hero/',
        ],
    ],
];

adminRenderPageStart(
    $adminDatabase,
    $shell,
    $page
);

if ($loadError || $heroView === null) {
    adminRenderEmptyState([
        'title' => $heroText['load_failed'],
        'description' =>
            $heroText['load_failed_description'],
        'icon' => 'sparkles',
    ]);
} else {
    adminHomeHeroRenderView(
        $heroView,
        $heroText,
        $shell['language']
    );
}

adminRenderPageEnd($shell);
