<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/layout/admin.layout.php';
require_once __DIR__ . '/../../includes/home.service.php';
require_once __DIR__ . '/../../includes/home.location-reviews.controller.php';
require_once __DIR__ . '/../../includes/home.location-reviews.view.php';

adminSendShellSecurityHeaders();

$administrator = adminRequirePermission($adminDatabase, 'website.view');
$shell = adminCreateShellContext($adminDatabase, $administrator);
$text = adminHomeLocationReviewsTranslations($shell['language']);
$view = null;
$loadError = false;

try {
    $view = adminHomeLocationReviewsController($adminDatabase, $administrator, $shell['language']);
} catch (Throwable $exception) {
    error_log('Admin Location Reviews CMS load failed: ' . $exception->getMessage());
    $loadError = true;
}

$page = [
    'title' => $text['page_title'],
    'active_route' => 'home',
    'breadcrumbs' => [
        ['label' => $shell['text']['dashboard'], 'url' => '/admin/dashboard/'],
        ['label' => adminHomeTranslations($shell['language'])['home'], 'url' => '/admin/home/'],
        ['label' => $text['page_title'], 'url' => '/admin/home/location-reviews/'],
    ],
];

adminRenderPageStart($adminDatabase, $shell, $page);

if ($loadError || $view === null || ($view['found'] ?? false) !== true) {
    adminRenderEmptyState([
        'title' => $text['load_failed'],
        'description' => $text['load_failed_description'],
        'icon' => 'website',
    ]);
} else {
    adminHomeLocationReviewsRenderView($view, $text, $shell['language']);
}

adminRenderPageEnd();
