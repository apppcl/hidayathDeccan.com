<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout/admin.layout.php';
require_once __DIR__ . '/../includes/employees.service.php';
require_once __DIR__ . '/../includes/employees.qr.controller.php';
require_once __DIR__ . '/../includes/employees.qr.view.php';

adminSendShellSecurityHeaders();
$method = adminRequestMethod();

if (!in_array($method, ['GET', 'HEAD', 'POST'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD, POST');
    exit;
}

$administrator = adminRequirePermission(
    $adminDatabase,
    $method === 'POST' ? 'employee_qr.manage' : 'employee_qr.view'
);

$shell = adminCreateShellContext($adminDatabase, $administrator);
$idValue = $method === 'POST' ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null);
$employeeId = adminEmployeeQrPositiveId($idValue);

if ($employeeId === null) {
    http_response_code(400);
    echo 'A valid employee ID is required.';
    exit;
}

$view = adminEmployeeQrController(
    $adminDatabase,
    $administrator,
    $shell['language'],
    $employeeId
);
$page = [
    'title' => $view['text']['title'],
    'active_route' => 'employees',
    'breadcrumbs' => [
        ['label' => $shell['text']['dashboard'], 'url' => '/admin/dashboard/'],
        ['label' => adminEmployeesTranslations($shell['language'])['employees'], 'url' => '/admin/employees/?lang=' . rawurlencode($shell['language'])],
        ['label' => $view['text']['title'], 'url' => null],
    ],
];

adminRenderPageStart($adminDatabase, $shell, $page);

if ($view['model'] === null) {
    http_response_code(404);
    adminRenderEmptyState([
        'title' => $view['text']['not_found'],
        'description' => '',
        'icon' => 'employees',
        'action' => [
            'label' => $view['text']['back'],
            'href' => '/admin/employees/?lang=' . rawurlencode($shell['language']),
            'variant' => 'secondary',
        ],
    ]);
} else {
    adminRenderEmployeeQr($view);
}

adminRenderPageEnd($shell);
