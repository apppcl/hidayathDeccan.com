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
$form = adminEmployeeFormController(
    $adminDatabase,
    $administrator,
    $shell['language'],
    null
);
$page = [
    'title' => $form['text']['create_title'],
    'active_route' => 'employees',
    'breadcrumbs' => [
        ['label' => $shell['text']['dashboard'], 'url' => '/admin/dashboard/'],
        ['label' => adminEmployeesTranslations($shell['language'])['employees'], 'url' => '/admin/employees/'],
        ['label' => $form['text']['create_title'], 'url' => null],
    ],
];

adminRenderPageStart($adminDatabase, $shell, $page);
adminRenderEmployeeForm($form, $shell['language']);
adminRenderPageEnd($shell);
