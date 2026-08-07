<?php

declare(strict_types=1);

require_once __DIR__ . '/employees.qr.service.php';

function adminEmployeeQrController(
    PDO $pdo,
    array $administrator,
    string $language,
    int $employeeId
): array {
    $text = adminEmployeeQrTranslations($language);

    if (adminIsPostRequest()) {
        adminRequirePermission($pdo, 'employee_qr.manage');
        adminRequireValidCsrf();

        $actionValue = $_POST['action'] ?? null;
        $action = is_string($actionValue) ? strtoupper(trim($actionValue)) : '';
        $result = adminEmployeeQrPerformAction(
            $pdo,
            $employeeId,
            $action,
            (int)$administrator['id']
        );
        $messageKey = is_string($result['message'] ?? null)
            ? $result['message']
            : 'action_failed';
        adminFlashSet(
            ($result['ok'] ?? false) === true ? 'success' : 'error',
            $text[$messageKey] ?? $text['action_failed']
        );

        $fallback = '/admin/employees/qr.php?id=' . $employeeId
            . '&lang=' . rawurlencode($language);
        $returnTo = adminSafeInternalPath(
            is_string($_POST['return_to'] ?? null) ? $_POST['return_to'] : null,
            $fallback
        );
        if (!str_starts_with(parse_url($returnTo, PHP_URL_PATH) ?: '', '/admin/employees/')) {
            $returnTo = $fallback;
        }

        adminRedirect($returnTo, 303);
    }

    return [
        'text' => $text,
        'model' => adminEmployeeQrViewModel($pdo, $employeeId, $language),
        'can_manage' => adminHasPermission($pdo, 'employee_qr.manage'),
        'can_download' => adminHasPermission($pdo, 'employee_qr.download'),
        'language' => $language,
    ];
}
