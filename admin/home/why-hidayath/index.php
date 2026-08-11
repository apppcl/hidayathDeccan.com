<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/layout/admin.layout.php';
require_once __DIR__ . '/../../includes/home.service.php';
require_once __DIR__ . '/../../includes/home.why-hidayath.controller.php';
require_once __DIR__ . '/../../includes/home.why-hidayath.view.php';

adminSendShellSecurityHeaders();

$administrator = adminRequirePermission($adminDatabase, 'website.view');
$shell = adminCreateShellContext($adminDatabase, $administrator);
$whyText = adminHomeWhyHidayathTranslations($shell['language']);
$whyView = null;
$loadError = false;

try {
    $whyView = adminHomeWhyHidayathController(
        $adminDatabase,
        $administrator,
        $shell['language']
    );
} catch (Throwable $exception) {
    error_log('Admin Why Hidayath CMS load failed: ' . $exception->getMessage());
    $loadError = true;
}

$page = [
    'title' => $whyText['page_title'],
    'active_route' => 'home',
    'breadcrumbs' => [
        [
            'label' => $shell['text']['dashboard'],
            'url' => '/admin/dashboard/',
        ],
        [
            'label' => adminHomeTranslations($shell['language'])['home'],
            'url' => '/admin/home/',
        ],
        [
            'label' => $whyText['page_title'],
            'url' => '/admin/home/why-hidayath/',
        ],
    ],
];

adminRenderPageStart($adminDatabase, $shell, $page);

if (
    $loadError
    || $whyView === null
    || ($whyView['found'] ?? false) !== true
) {
    adminRenderEmptyState([
        'title' => $whyText['load_failed'],
        'description' => $whyText['load_failed_description'],
        'icon' => 'shield',
    ]);
} else {
    adminHomeWhyHidayathRenderView(
        $whyView,
        $whyText,
        $shell['language']
    );
}

adminRenderPageEnd();
