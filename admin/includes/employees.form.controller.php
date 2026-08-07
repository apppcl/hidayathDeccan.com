<?php

declare(strict_types=1);

require_once __DIR__ . '/employees.form.service.php';
require_once __DIR__ . '/employees.photo.service.php';
require_once __DIR__ . '/employees.qr.service.php';

function adminEmployeeFormController(
    PDO $pdo,
    array $administrator,
    string $language,
    ?int $employeeId
): array {
    $text = adminEmployeeFormTranslations($language);
    $existing = $employeeId === null
        ? null
        : adminEmployeesRepositoryFindById($pdo, $employeeId);

    if ($employeeId !== null && $existing === null) {
        http_response_code(404);

        return [
            'not_found' => true,
            'text' => $text,
            'mode' => 'edit',
        ];
    }

    $canPublish = adminHasPermission($pdo, 'employees.publish');
    $values = $existing === null
        ? adminEmployeeFormDefaults()
        : adminEmployeeFormValues($existing);
    $errors = [];

    if (adminIsPostRequest()) {
        adminRequireValidCsrf();
        $result = adminEmployeeFormValidate(
            $pdo,
            $_POST,
            $employeeId,
            $canPublish,
            $existing
        );
        $values = $result['values'];
        $employee = $result['employee'];
        $errors = $result['errors'];
        $photoUpload = is_array($_FILES['photo'] ?? null)
            ? $_FILES['photo']
            : [];
        $stagedPhoto = null;

        if ($errors === [] && adminEmployeePhotoUploadPresent($photoUpload)) {
            try {
                $stagedPhoto = adminEmployeePhotoStage($photoUpload);
            } catch (RuntimeException $exception) {
                $code = $exception->getMessage();
                $errors['photo'] = array_key_exists($code, $text)
                    ? $code
                    : 'image_processing_failed';
            }
        }

        if ($errors === []) {
            $promotion = null;

            try {
                $pdo->beginTransaction();
                $administratorId = (int)$administrator['id'];

                if ($employeeId === null) {
                    $employee['photo_path'] = null;
                    $savedEmployeeId = adminEmployeesRepositoryInsert(
                        $pdo,
                        $employee,
                        $administratorId
                    );
                } else {
                    $savedEmployeeId = $employeeId;
                    $employee['photo_path'] = $existing['photo_path'] ?? null;
                    adminEmployeesRepositoryUpdate(
                        $pdo,
                        $employeeId,
                        $employee,
                        $administratorId
                    );
                }

                if ($stagedPhoto !== null) {
                    $promotion = adminEmployeePhotoPromote(
                        $stagedPhoto,
                        $savedEmployeeId
                    );
                    adminEmployeesRepositoryUpdatePhotoPath(
                        $pdo,
                        $savedEmployeeId,
                        adminEmployeePhotoRelativePath($savedEmployeeId),
                        $administratorId
                    );
                }

                $pdo->commit();

                if ($promotion !== null) {
                    adminEmployeePhotoFinalizePromotion($promotion['backups']);
                }

                $qrGeneration = adminEmployeeQrMaybeGenerateFirst(
                    $pdo,
                    $savedEmployeeId,
                    $administratorId
                );
                $qrFailed = ($qrGeneration['attempted'] ?? false) === true
                    && ($qrGeneration['ok'] ?? false) !== true;
                adminFlashSet(
                    $qrFailed ? 'notice' : 'success',
                    $qrFailed
                        ? adminEmployeeQrTranslations($language)['auto_failed']
                        : ($employeeId === null ? $text['created'] : $text['updated'])
                );
                $continueEditing = ($_POST['save_action'] ?? '') === 'continue';
                $redirect = $continueEditing
                    ? '/admin/employees/edit.php?id=' . $savedEmployeeId
                    : '/admin/employees/';
                $separator = str_contains($redirect, '?') ? '&' : '?';

                adminRedirect(
                    $redirect . $separator . 'lang=' . rawurlencode($language),
                    303
                );
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                if ($promotion !== null) {
                    adminEmployeePhotoRollbackPromotion(
                        $promotion['promoted'],
                        $promotion['backups']
                    );
                } elseif ($stagedPhoto !== null) {
                    adminEmployeePhotoRemoveStagingDirectory(
                        $stagedPhoto['directory']
                    );
                }

                error_log('Admin employee save failed: ' . $exception->getMessage());
                $errors = adminEmployeeFormConflictErrors(
                    $pdo,
                    $employee,
                    $employeeId
                );

                if ($errors === []) {
                    $errors['_form'] = 'save_failed';
                }
            }
        }
    }

    return [
        'not_found' => false,
        'mode' => $employeeId === null ? 'create' : 'edit',
        'employee_id' => $employeeId,
        'existing' => $existing,
        'values' => $values,
        'errors' => $errors,
        'text' => $text,
        'can_publish' => $canPublish,
        'departments' => adminEmployeesRepositoryDepartments($pdo),
        'designations' => adminEmployeesRepositoryDesignations($pdo),
        'managers' => adminEmployeesRepositoryManagerOptions($pdo, $employeeId),
        'statuses' => adminEmployeesRepositoryStatuses(),
    ];
}

function adminEmployeeFormConflictErrors(
    PDO $pdo,
    array $employee,
    ?int $employeeId
): array {
    $errors = [];

    if (adminEmployeesRepositoryEmployeeCodeExists($pdo, (string)$employee['employee_code'], $employeeId)) {
        $errors['employee_code'] = 'employee_code_unique';
    }

    if (adminEmployeesRepositoryPublicSlugExists($pdo, (string)$employee['public_slug'], $employeeId)) {
        $errors['public_slug'] = 'public_slug_unique';
    }

    if (
        is_string($employee['work_email'] ?? null) &&
        $employee['work_email'] !== '' &&
        adminEmployeesRepositoryWorkEmailExists($pdo, $employee['work_email'], $employeeId)
    ) {
        $errors['work_email'] = 'work_email_unique';
    }

    return $errors;
}

function adminEmployeeFormPositiveId(mixed $value): ?int
{
    if (!is_string($value) || preg_match('/^[1-9][0-9]*$/', $value) !== 1) {
        return null;
    }

    return (int)$value;
}
