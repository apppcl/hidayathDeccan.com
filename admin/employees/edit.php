<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout/admin.layout.php';
require_once __DIR__ . '/../includes/employees.service.php';
require_once __DIR__ . '/../includes/employees.form.controller.php';
require_once __DIR__ . '/../includes/employees.form.view.php';

adminSendShellSecurityHeaders();
$administrator = adminRequirePermission($adminDatabase, 'employees.manage');
$shell = adminCreateShellContext($adminDatabase, $administrator);
$employeeId = adminEmployeeFormPositiveId($_GET['id'] ?? null);

if ($employeeId === null) {
    http_response_code(400);
    echo 'A valid employee ID is required.';
    exit;
}

$form = adminEmployeeFormController(
    $adminDatabase,
    $administrator,
    $shell['language'],
    $employeeId
);
$page = [
    'title' => $form['text']['edit_title'],
    'active_route' => 'employees',
    'breadcrumbs' => [
        ['label' => $shell['text']['dashboard'], 'url' => '/admin/dashboard/'],
        ['label' => adminEmployeesTranslations($shell['language'])['employees'], 'url' => '/admin/employees/'],
        ['label' => $form['text']['edit_title'], 'url' => null],
    ],
];

adminRenderPageStart($adminDatabase, $shell, $page);

if ($form['not_found']) {
    adminRenderEmptyState([
        'title' => $form['text']['not_found'],
        'description' => '',
        'icon' => 'employees',
        'action' => [
            'label' => $form['text']['cancel'],
            'href' => '/admin/employees/?lang=' . rawurlencode($shell['language']),
            'variant' => 'secondary',
        ],
    ]);
} else {
    adminRenderEmployeeForm($form, $shell['language']);
}

adminRenderPageEnd($shell);
