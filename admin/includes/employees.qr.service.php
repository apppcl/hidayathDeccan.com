<?php

declare(strict_types=1);

require_once __DIR__ . '/employees.repository.php';
require_once dirname(__DIR__, 2) . '/includes/employee_cards_qr_shared.php';

function adminEmployeeQrTranslations(string $language): array
{
    $translations = [
        'en' => [
            'title' => 'Employee QR',
            'intro' => 'Preview and manage the secure QR code attached to this employee.',
            'back' => 'Back to employees',
            'employee' => 'Employee',
            'employee_code' => 'Employee code',
            'designation' => 'Designation',
            'profile_url' => 'Profile URL',
            'status' => 'Status',
            'generated' => 'Generated',
            'scans' => 'QR scans',
            'last_scanned' => 'Last scanned',
            'not_available' => 'Not available',
            'qr_active' => 'QR Active',
            'qr_disabled' => 'QR Disabled',
            'no_qr' => 'No QR',
            'qr_error' => 'QR Error / Needs attention',
            'token_based' => 'Token-based QR',
            'legacy' => 'Legacy QR',
            'legacy_metrics' => 'Legacy count',
            'preview_qr' => 'Preview QR',
            'download_png' => 'Download PNG',
            'download_svg' => 'Download SVG',
            'print_qr' => 'Print QR',
            'generate_qr' => 'Generate QR',
            'regenerate_qr' => 'Regenerate QR',
            'enable_qr' => 'Enable QR',
            'disable_qr' => 'Disable QR',
            'qr_actions' => 'QR Actions',
            'print' => 'Print',
            'print_intro' => 'Print this corporate employee QR card using your browser print dialog.',
            'company_name' => 'Hidayath Deccan Company',
            'not_found' => 'The requested employee or QR code was not found.',
            'generated_success' => 'The QR code was generated successfully.',
            'regenerated_success' => 'The QR code was regenerated. The previous token is permanently revoked.',
            'enabled_success' => 'The QR code was enabled successfully.',
            'disabled_success' => 'The QR code was disabled successfully.',
            'not_eligible' => 'This employee is not eligible for a QR code.',
            'already_exists' => 'A current QR code already exists for this employee.',
            'no_current' => 'No current QR code is available for this action.',
            'invalid_transition' => 'The QR status changed before the action completed. Please try again.',
            'action_failed' => 'The QR action could not be completed. Please try again.',
            'files_unavailable' => 'The QR files need attention. Regenerate the QR to replace them safely.',
            'auto_failed' => 'Employee saved successfully, but the QR code could not be generated. Use Generate QR to retry.',
        ],
        'ar' => [
            'title' => 'رمز QR للموظف',
            'intro' => 'معاينة وإدارة رمز QR الآمن المرتبط بهذا الموظف.',
            'back' => 'العودة إلى الموظفين',
            'employee' => 'الموظف',
            'employee_code' => 'رمز الموظف',
            'designation' => 'المسمى الوظيفي',
            'profile_url' => 'رابط الملف',
            'status' => 'الحالة',
            'generated' => 'تاريخ الإنشاء',
            'scans' => 'مرات مسح QR',
            'last_scanned' => 'آخر مسح',
            'not_available' => 'غير متاح',
            'qr_active' => 'رمز QR نشط',
            'qr_disabled' => 'رمز QR معطل',
            'no_qr' => 'لا يوجد رمز QR',
            'qr_error' => 'خطأ في رمز QR / يحتاج إلى مراجعة',
            'token_based' => 'رمز QR قائم على رمز آمن',
            'legacy' => 'رمز QR قديم',
            'legacy_metrics' => 'العدد القديم',
            'preview_qr' => 'معاينة رمز QR',
            'download_png' => 'تنزيل PNG',
            'download_svg' => 'تنزيل SVG',
            'print_qr' => 'طباعة رمز QR',
            'generate_qr' => 'إنشاء رمز QR',
            'regenerate_qr' => 'إعادة إنشاء رمز QR',
            'enable_qr' => 'تفعيل رمز QR',
            'disable_qr' => 'تعطيل رمز QR',
            'qr_actions' => 'إجراءات QR',
            'print' => 'طباعة',
            'print_intro' => 'اطبع بطاقة رمز QR المؤسسية للموظف من نافذة الطباعة في المتصفح.',
            'company_name' => 'شركة هداية ديكان',
            'not_found' => 'لم يتم العثور على الموظف أو رمز QR المطلوب.',
            'generated_success' => 'تم إنشاء رمز QR بنجاح.',
            'regenerated_success' => 'تمت إعادة إنشاء رمز QR وإلغاء الرمز السابق نهائياً.',
            'enabled_success' => 'تم تفعيل رمز QR بنجاح.',
            'disabled_success' => 'تم تعطيل رمز QR بنجاح.',
            'not_eligible' => 'هذا الموظف غير مؤهل للحصول على رمز QR.',
            'already_exists' => 'يوجد رمز QR حالي لهذا الموظف بالفعل.',
            'no_current' => 'لا يوجد رمز QR حالي لهذا الإجراء.',
            'invalid_transition' => 'تغيرت حالة رمز QR قبل اكتمال الإجراء. يرجى المحاولة مرة أخرى.',
            'action_failed' => 'تعذر إكمال إجراء رمز QR. يرجى المحاولة مرة أخرى.',
            'files_unavailable' => 'ملفات رمز QR تحتاج إلى مراجعة. أعد إنشاء الرمز لاستبدالها بأمان.',
            'auto_failed' => 'تم حفظ الموظف بنجاح، ولكن تعذر إنشاء رمز QR. استخدم إنشاء رمز QR للمحاولة مرة أخرى.',
        ],
    ];

    return $translations[$language] ?? $translations['en'];
}

function adminEmployeeQrPositiveId(mixed $value): ?int
{
    if (!is_string($value) || preg_match('/^[1-9][0-9]*$/D', $value) !== 1) {
        return null;
    }

    return (int)$value;
}

function adminEmployeeQrIsTokenBased(int $employeeId): bool
{
    $metadata = hsd_employee_qr_load_metadata($employeeId);

    return is_array($metadata)
        && (int)($metadata['version'] ?? 0) === 2
        && ($metadata['payload_type'] ?? '') === 'TOKEN_REDIRECT';
}

function adminEmployeeQrAsset(int $employeeId, string $format): string
{
    if (!in_array($format, ['png', 'svg'], true)) {
        return '';
    }

    $path = hsd_employee_qr_existing_file($employeeId, 'qr.' . $format);
    if ($path === '') {
        return '';
    }

    $valid = $format === 'png'
        ? hsd_employee_qr_png_file_is_valid($path)
        : hsd_employee_qr_svg_file_is_safe($path);

    return $valid ? $path : '';
}

function adminEmployeeQrFilesReady(int $employeeId): bool
{
    return adminEmployeeQrAsset($employeeId, 'png') !== ''
        && adminEmployeeQrAsset($employeeId, 'svg') !== '';
}

function adminEmployeeQrMaybeGenerateFirst(PDO $pdo, int $employeeId, int $administratorId): array
{
    try {
        $employee = adminEmployeesRepositoryQrEmployeeById($pdo, $employeeId);
        if ($employee === null || !hsd_employee_qr_is_eligible($employee)) {
            return ['attempted' => false, 'ok' => true];
        }

        if (adminEmployeesRepositoryHasCurrentQr($pdo, $employeeId)) {
            return ['attempted' => false, 'ok' => true];
        }

        $result = hsd_employee_qr_generate_assets($employee, $administratorId, $pdo, false);
        if (($result['ok'] ?? false) !== true) {
            error_log('Automatic employee QR generation failed for employee ' . $employeeId . '.');
        }

        return ['attempted' => true, 'ok' => ($result['ok'] ?? false) === true];
    } catch (Throwable $exception) {
        error_log('Automatic employee QR generation failed for employee ' . $employeeId . ': ' . $exception->getMessage());

        return ['attempted' => true, 'ok' => false];
    }
}

function adminEmployeeQrPerformAction(
    PDO $pdo,
    int $employeeId,
    string $action,
    int $administratorId
): array {
    $action = strtoupper($action);
    if (!in_array($action, ['GENERATE', 'REGENERATE', 'ENABLE', 'DISABLE'], true)) {
        return ['ok' => false, 'message' => 'action_failed'];
    }

    try {
        $employee = adminEmployeesRepositoryQrEmployeeById($pdo, $employeeId);
        if ($employee === null) {
            return ['ok' => false, 'message' => 'not_found'];
        }

        if (in_array($action, ['GENERATE', 'REGENERATE'], true)) {
            if (!hsd_employee_qr_is_eligible($employee)) {
                return ['ok' => false, 'message' => 'not_eligible'];
            }

            $current = adminEmployeesRepositoryCurrentQr($pdo, $employeeId);
            if ($action === 'GENERATE' && $current !== null) {
                return ['ok' => false, 'message' => 'already_exists'];
            }
            if ($action === 'REGENERATE' && $current === null) {
                return ['ok' => false, 'message' => 'no_current'];
            }

            $result = hsd_employee_qr_generate_assets(
                $employee,
                $administratorId,
                $pdo,
                $action === 'REGENERATE'
            );

            return ($result['ok'] ?? false) === true
                ? ['ok' => true, 'message' => $action === 'GENERATE' ? 'generated_success' : 'regenerated_success']
                : ['ok' => false, 'message' => 'action_failed'];
        }

        $pdo->beginTransaction();
        $employee = adminEmployeesRepositoryQrEmployeeById($pdo, $employeeId, true);
        $current = adminEmployeesRepositoryCurrentQr($pdo, $employeeId, true);
        if ($employee === null || $current === null) {
            $pdo->rollBack();

            return ['ok' => false, 'message' => 'no_current'];
        }

        $expected = $action === 'ENABLE' ? 'INACTIVE' : 'ACTIVE';
        $target = $action === 'ENABLE' ? 'ACTIVE' : 'INACTIVE';
        if ((string)$current['status'] !== $expected) {
            $pdo->rollBack();

            return ['ok' => false, 'message' => 'invalid_transition'];
        }
        if ($action === 'ENABLE' && !hsd_employee_qr_is_eligible($employee)) {
            $pdo->rollBack();

            return ['ok' => false, 'message' => 'not_eligible'];
        }

        $updated = adminEmployeesRepositoryUpdateQrStatus(
            $pdo,
            (int)$current['id'],
            $employeeId,
            $expected,
            $target
        );
        if (!$updated) {
            $pdo->rollBack();

            return ['ok' => false, 'message' => 'invalid_transition'];
        }

        $pdo->commit();

        return ['ok' => true, 'message' => $action === 'ENABLE' ? 'enabled_success' : 'disabled_success'];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Admin employee QR action failed for employee ' . $employeeId . ': ' . $exception->getMessage());

        return ['ok' => false, 'message' => 'action_failed'];
    }
}

function adminEmployeeQrViewModel(PDO $pdo, int $employeeId, string $language): ?array
{
    $employee = adminEmployeesRepositoryQrEmployeeById($pdo, $employeeId);
    if ($employee === null) {
        return null;
    }

    $qr = adminEmployeesRepositoryCurrentQr($pdo, $employeeId);
    $profileUrl = hsd_employee_qr_canonical_url($employee['public_slug'] ?? '');

    return [
        'employee' => $employee,
        'qr' => $qr,
        'eligible' => hsd_employee_qr_is_eligible($employee),
        'files_ready' => $qr !== null && adminEmployeeQrFilesReady($employeeId),
        'token_based' => $qr !== null && adminEmployeeQrIsTokenBased($employeeId),
        'profile_url' => $profileUrl,
        'name' => adminEmployeeQrLocalizedValue($employee, 'display_name', $language),
        'designation' => adminEmployeeQrLocalizedValue($employee, 'designation_name', $language),
    ];
}

function adminEmployeeQrLocalizedValue(array $employee, string $base, string $language): string
{
    $english = trim((string)($employee[$base . '_en'] ?? ''));
    $arabic = trim((string)($employee[$base . '_ar'] ?? ''));

    return $language === 'ar' && $arabic !== '' ? $arabic : ($english !== '' ? $english : $arabic);
}

function adminEmployeeQrDownloadFilename(array $employee, string $format): string
{
    $code = preg_replace('/[^A-Za-z0-9_-]+/', '-', (string)($employee['employee_code'] ?? 'employee'));
    $name = preg_replace('/[^A-Za-z0-9_-]+/', '-', strtolower((string)($employee['display_name_en'] ?? 'employee')));
    $base = trim((string)$code, '-') . '-' . trim((string)$name, '-');

    return trim($base, '-') . '-qr.' . ($format === 'svg' ? 'svg' : 'png');
}
