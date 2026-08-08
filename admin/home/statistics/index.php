<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/layout/admin.layout.php';
require_once __DIR__ . '/../../includes/home.service.php';
require_once __DIR__ . '/../../includes/home.statistics.controller.php';
require_once __DIR__ . '/../../includes/home.statistics.view.php';

adminSendShellSecurityHeaders();

$administrator = adminRequirePermission(
    $adminDatabase,
    'website.view'
);

$shell = adminCreateShellContext(
    $adminDatabase,
    $administrator
);

$statisticsText =
    adminHomeStatisticsTranslations(
        $shell['language']
    );

$statisticsView = null;
$loadError = false;

try {
    $statisticsView =
        adminHomeStatisticsController(
            $adminDatabase,
            $administrator,
            $shell['language']
        );
} catch (Throwable $exception) {
    error_log(
        'Admin Statistics CMS load failed: ' .
        $exception->getMessage()
    );

    $loadError = true;
}

$page = [
    'title' =>
        $statisticsText['statistics_manager'],
    'active_route' => 'home',
    'breadcrumbs' => [
        [
            'label' =>
                $shell['text']['dashboard'],
            'url' => '/admin/dashboard/',
        ],
        [
            'label' =>
                adminHomeTranslations(
                    $shell['language']
                )['home'],
            'url' => '/admin/home/',
        ],
        [
            'label' =>
                $statisticsText[
                    'statistics_manager'
                ],
            'url' =>
                '/admin/home/statistics/',
        ],
    ],
];

adminRenderPageStart(
    $adminDatabase,
    $shell,
    $page
);

if (
    $loadError
    || $statisticsView === null
) {
    adminRenderEmptyState([
        'title' =>
            $statisticsText['load_failed'],
        'description' =>
            $statisticsText[
                'load_failed_description'
            ],
        'icon' => 'reports',
    ]);
} else {
    adminHomeStatisticsRenderView(
        $statisticsView,
        $statisticsText,
        $shell['language']
    );
}

adminRenderPageEnd($shell);
