<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/layout/admin.layout.php';
require_once __DIR__ . '/../../includes/home.service.php';
require_once __DIR__ . '/../../includes/home.business-divisions.controller.php';
require_once __DIR__ . '/../../includes/home.business-divisions.view.php';

adminSendShellSecurityHeaders();

$administrator = adminRequirePermission(
    $adminDatabase,
    'website.view'
);

$shell = adminCreateShellContext(
    $adminDatabase,
    $administrator
);

$businessDivisionsText =
    adminHomeBusinessDivisionsTranslations(
        $shell['language']
    );

$businessDivisionsView = null;
$loadError = false;

try {
    $businessDivisionsView =
        adminHomeBusinessDivisionsController(
            $adminDatabase,
            $administrator,
            $shell['language']
        );
} catch (Throwable $exception) {
    error_log(
        'Admin Business Divisions CMS load failed: ' .
        $exception->getMessage()
    );

    $loadError = true;
}

$page = [
    'title' =>
        $businessDivisionsText['page_title'],

    'active_route' =>
        'home',

    'breadcrumbs' => [
        [
            'label' =>
                $shell['text']['dashboard'],
            'url' =>
                '/admin/dashboard/',
        ],
        [
            'label' =>
                adminHomeTranslations(
                    $shell['language']
                )['home'],
            'url' =>
                '/admin/home/',
        ],
        [
            'label' =>
                $businessDivisionsText['page_title'],
            'url' =>
                '/admin/home/business-divisions/',
        ],
    ],
];

adminRenderPageStart(
    $adminDatabase,
    $shell,
    $page
);

if (
    $loadError ||
    $businessDivisionsView === null ||
    ($businessDivisionsView['found'] ?? false) !== true
) {
    adminRenderEmptyState([
        'title' =>
            $businessDivisionsText['load_failed'],

        'description' =>
            $businessDivisionsText[
                'load_failed_description'
            ],

        'icon' =>
            'website',
    ]);
} else {
    adminHomeBusinessDivisionsRenderView(
        $businessDivisionsView,
        $businessDivisionsText,
        $shell['language']
    );
}

adminRenderPageEnd();