<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/layout/admin.layout.php';
require_once __DIR__ . '/../../includes/home.service.php';
require_once __DIR__ . '/../../includes/employees.service.php';
require_once __DIR__ . '/../../includes/home.team.controller.php';
require_once __DIR__ . '/../../includes/home.team.view.php';

adminSendShellSecurityHeaders();

$administrator = adminRequirePermission($adminDatabase, 'website.view');
$shell = adminCreateShellContext($adminDatabase, $administrator);
$teamText = adminHomeTeamTranslations($shell['language']);
$teamView = null;
$loadError = false;

try {
    $teamView = adminHomeTeamController(
        $adminDatabase,
        $administrator,
        $shell['language']
    );
} catch (Throwable $exception) {
    error_log('Admin Team CMS load failed: ' . $exception->getMessage());
    $loadError = true;
}

$page = [
    'title' => $teamText['page_title'],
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
            'label' => $teamText['page_title'],
            'url' => '/admin/home/team/',
        ],
    ],
];

adminRenderPageStart($adminDatabase, $shell, $page);

if (
    $loadError
    || $teamView === null
    || ($teamView['found'] ?? false) !== true
) {
    adminRenderEmptyState([
        'title' => $teamText['load_failed'],
        'description' => $teamText['load_failed_description'],
        'icon' => 'employees',
    ]);
} else {
    adminHomeTeamRenderView($teamView, $teamText, $shell['language']);
}

adminRenderPageEnd();
