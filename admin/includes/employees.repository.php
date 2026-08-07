<?php

declare(strict_types=1);

const ADMIN_EMPLOYEES_PER_PAGE_OPTIONS = [10, 20, 50, 100];

function adminEmployeesRepositoryStatuses(): array
{
    return ['ACTIVE', 'INACTIVE', 'DRAFT', 'ARCHIVED'];
}

function adminEmployeesRepositoryQrStatuses(): array
{
    return ['ACTIVE', 'INACTIVE', 'REVOKED', 'NONE'];
}

function adminEmployeesRepositorySortMap(): array
{
    return [
        'name' => 'employee.display_name_en',
        'code' => 'employee.employee_code',
        'department' => 'department.name_en',
        'designation' => 'designation.name_en',
        'status' => 'employee.status',
        'updated' => 'employee.updated_at',
        'display_order' => 'employee.display_order',
        'homepage_order' => 'employee.homepage_display_order',
        'published' => 'employee.published_at',
    ];
}

function adminEmployeesRepositoryLatestQrJoin(): string
{
    return "
        LEFT JOIN (
            SELECT
                qr.employee_id,
                qr.id,
                qr.status,
                qr.scan_count,
                qr.last_scanned_at,
                qr.generated_at
            FROM website_employee_qr_codes qr
            INNER JOIN (
                SELECT employee_id, MAX(id) AS latest_qr_id
                FROM website_employee_qr_codes
                GROUP BY employee_id
            ) latest_qr
                ON latest_qr.latest_qr_id = qr.id
        ) employee_qr
            ON employee_qr.employee_id = employee.id
    ";
}

function adminEmployeesRepositoryWhere(
    array $filters,
    array &$parameters
): string {
    $clauses = [];

    if (($filters['search'] ?? '') !== '') {
        $escapedSearch = str_replace(
            ['=', '%', '_'],
            ['==', '=%', '=_'],
            $filters['search']
        );
        $search = '%' . $escapedSearch . '%';
        $clauses[] = '(
            employee.employee_code LIKE ? ESCAPE \'=\' OR
            employee.display_name_en LIKE ? ESCAPE \'=\' OR
            employee.display_name_ar LIKE ? ESCAPE \'=\' OR
            employee.work_email LIKE ? ESCAPE \'=\' OR
            employee.mobile LIKE ? ESCAPE \'=\' OR
            employee.public_slug LIKE ? ESCAPE \'=\'
        )';
        array_push(
            $parameters,
            $search,
            $search,
            $search,
            $search,
            $search,
            $search
        );
    }

    if (($filters['department_id'] ?? null) !== null) {
        $clauses[] = 'employee.department_id = ?';
        $parameters[] = $filters['department_id'];
    }

    if (($filters['designation_id'] ?? null) !== null) {
        $clauses[] = 'employee.designation_id = ?';
        $parameters[] = $filters['designation_id'];
    }

    if (($filters['status'] ?? null) !== null) {
        $clauses[] = 'employee.status = ?';
        $parameters[] = $filters['status'];
    }

    if (($filters['is_public'] ?? null) !== null) {
        $clauses[] = 'employee.is_public = ?';
        $parameters[] = $filters['is_public'];
    }

    if (($filters['show_on_homepage'] ?? null) !== null) {
        $clauses[] = 'employee.show_on_homepage = ?';
        $parameters[] = $filters['show_on_homepage'];
    }

    if (($filters['qr_status'] ?? null) === 'NONE') {
        $clauses[] = 'employee_qr.employee_id IS NULL';
    } elseif (($filters['qr_status'] ?? null) !== null) {
        $clauses[] = 'employee_qr.status = ?';
        $parameters[] = $filters['qr_status'];
    }

    return $clauses === []
        ? ''
        : ' WHERE ' . implode(' AND ', $clauses);
}

function adminEmployeesRepositoryList(
    PDO $pdo,
    array $filters,
    string $sort,
    string $direction,
    int $limit,
    int $offset
): array {
    $sortMap = adminEmployeesRepositorySortMap();
    $sortExpression = $sortMap[$sort] ?? $sortMap['display_order'];
    $sortDirection = $direction === 'desc' ? 'DESC' : 'ASC';
    $parameters = [];
    $where = adminEmployeesRepositoryWhere($filters, $parameters);
    $sql = "
        SELECT
            employee.id,
            employee.employee_code,
            employee.public_slug,
            employee.display_name_en,
            employee.display_name_ar,
            employee.photo_path,
            employee.work_email,
            employee.mobile,
            employee.status,
            employee.is_public,
            employee.show_on_homepage,
            employee.homepage_display_order,
            employee.display_order,
            employee.published_at,
            employee.updated_at,
            department.name_en AS department_name_en,
            department.name_ar AS department_name_ar,
            designation.name_en AS designation_name_en,
            designation.name_ar AS designation_name_ar,
            employee_qr.status AS qr_status,
            employee_qr.id AS qr_id,
            COALESCE(employee_qr.scan_count, 0) AS qr_scan_count,
            employee_qr.last_scanned_at AS qr_last_scanned_at,
            employee_qr.generated_at AS qr_generated_at,
            COALESCE(profile_views.profile_view_count, 0) AS profile_view_count,
            COALESCE(vcard_downloads.vcard_download_count, 0) AS vcard_download_count
        FROM website_employees employee
        LEFT JOIN website_employee_departments department
            ON department.id = employee.department_id
        LEFT JOIN website_employee_designations designation
            ON designation.id = employee.designation_id
        " . adminEmployeesRepositoryLatestQrJoin() . "
        LEFT JOIN (
            SELECT employee_id, COUNT(*) AS profile_view_count
            FROM website_employee_profile_views
            WHERE event_type = 'PROFILE_VIEW'
            GROUP BY employee_id
        ) profile_views
            ON profile_views.employee_id = employee.id
        LEFT JOIN (
            SELECT employee_id, COUNT(*) AS vcard_download_count
            FROM website_employee_vcard_downloads
            GROUP BY employee_id
        ) vcard_downloads
            ON vcard_downloads.employee_id = employee.id
        " . $where . "
        ORDER BY " . $sortExpression . " " . $sortDirection . ", employee.id ASC
        LIMIT ? OFFSET ?
    ";
    $statement = $pdo->prepare($sql);
    $position = 1;

    foreach ($parameters as $parameter) {
        $type = is_int($parameter) ? PDO::PARAM_INT : PDO::PARAM_STR;
        $statement->bindValue($position, $parameter, $type);
        $position++;
    }

    $statement->bindValue($position, $limit, PDO::PARAM_INT);
    $statement->bindValue($position + 1, $offset, PDO::PARAM_INT);
    $statement->execute();

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function adminEmployeesRepositoryCount(PDO $pdo, array $filters): int
{
    $parameters = [];
    $where = adminEmployeesRepositoryWhere($filters, $parameters);
    $sql = "
        SELECT COUNT(*)
        FROM website_employees employee
        " . adminEmployeesRepositoryLatestQrJoin() . "
        " . $where . "
    ";
    $statement = $pdo->prepare($sql);
    $statement->execute($parameters);

    return (int)$statement->fetchColumn();
}

function adminEmployeesRepositoryDepartments(PDO $pdo): array
{
    $statement = $pdo->prepare("
        SELECT id, name_en, name_ar
        FROM website_employee_departments
        WHERE status = ?
        ORDER BY display_order, name_en, id
    ");
    $statement->execute(['ACTIVE']);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function adminEmployeesRepositoryDesignations(PDO $pdo): array
{
    $statement = $pdo->prepare("
        SELECT id, name_en, name_ar
        FROM website_employee_designations
        WHERE status = ?
        ORDER BY display_order, name_en, id
    ");
    $statement->execute(['ACTIVE']);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function adminEmployeesRepositoryFindById(PDO $pdo, int $employeeId): ?array
{
    $statement = $pdo->prepare("
        SELECT *
        FROM website_employees
        WHERE id = ?
        LIMIT 1
    ");
    $statement->execute([$employeeId]);
    $employee = $statement->fetch(PDO::FETCH_ASSOC);

    return $employee ?: null;
}

function adminEmployeesRepositoryPhotoById(
    PDO $pdo,
    int $employeeId
): ?array {
    $statement = $pdo->prepare("
        SELECT id, photo_path, updated_at
        FROM website_employees
        WHERE id = ?
        LIMIT 1
    ");
    $statement->execute([$employeeId]);
    $employee = $statement->fetch(PDO::FETCH_ASSOC);

    return $employee ?: null;
}

function adminEmployeesRepositoryValueExists(
    PDO $pdo,
    string $column,
    string $value,
    ?int $excludeEmployeeId = null
): bool {
    $allowedColumns = ['employee_code', 'public_slug', 'work_email'];

    if (!in_array($column, $allowedColumns, true)) {
        throw new InvalidArgumentException('Unsupported employee lookup column.');
    }

    $sql = 'SELECT 1 FROM website_employees WHERE ' . $column . ' = ?';
    $parameters = [$value];

    if ($excludeEmployeeId !== null) {
        $sql .= ' AND id <> ?';
        $parameters[] = $excludeEmployeeId;
    }

    $sql .= ' LIMIT 1';
    $statement = $pdo->prepare($sql);
    $statement->execute($parameters);

    return $statement->fetchColumn() !== false;
}

function adminEmployeesRepositoryEmployeeCodeExists(
    PDO $pdo,
    string $employeeCode,
    ?int $excludeEmployeeId = null
): bool {
    return adminEmployeesRepositoryValueExists(
        $pdo,
        'employee_code',
        $employeeCode,
        $excludeEmployeeId
    );
}

function adminEmployeesRepositoryPublicSlugExists(
    PDO $pdo,
    string $publicSlug,
    ?int $excludeEmployeeId = null
): bool {
    return adminEmployeesRepositoryValueExists(
        $pdo,
        'public_slug',
        $publicSlug,
        $excludeEmployeeId
    );
}

function adminEmployeesRepositoryWorkEmailExists(
    PDO $pdo,
    string $workEmail,
    ?int $excludeEmployeeId = null
): bool {
    return adminEmployeesRepositoryValueExists(
        $pdo,
        'work_email',
        $workEmail,
        $excludeEmployeeId
    );
}

function adminEmployeesRepositoryActiveOptionExists(
    PDO $pdo,
    string $table,
    int $id
): bool {
    $allowedTables = [
        'website_employee_departments',
        'website_employee_designations',
    ];

    if (!in_array($table, $allowedTables, true)) {
        throw new InvalidArgumentException('Unsupported employee option table.');
    }

    $statement = $pdo->prepare(
        'SELECT 1 FROM ' . $table . ' WHERE id = ? AND status = ? LIMIT 1'
    );
    $statement->execute([$id, 'ACTIVE']);

    return $statement->fetchColumn() !== false;
}

function adminEmployeesRepositoryManagerOptions(
    PDO $pdo,
    ?int $excludeEmployeeId = null
): array {
    $sql = "
        SELECT id, employee_code, display_name_en, display_name_ar
        FROM website_employees
        WHERE 1 = 1
    ";
    $parameters = [];

    if ($excludeEmployeeId !== null) {
        $sql .= ' AND id <> ?';
        $parameters[] = $excludeEmployeeId;
    }

    $sql .= ' ORDER BY display_name_en, id';
    $statement = $pdo->prepare($sql);
    $statement->execute($parameters);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function adminEmployeesRepositoryInsert(
    PDO $pdo,
    array $employee,
    int $adminUserId
): int {
    $statement = $pdo->prepare("
        INSERT INTO website_employees (
            employee_code, public_slug, first_name_en, middle_name_en,
            last_name_en, display_name_en, display_name_ar, department_id,
            designation_id, manager_employee_id, branch_name_en,
            branch_name_ar, work_email, mobile, office_phone,
            extension_number, whatsapp_number, photo_path,
            office_address_en, office_address_ar, map_url, linkedin_url,
            facebook_url, instagram_url, x_url, website_url, bio_en,
            bio_ar, display_order, is_public, show_on_homepage,
            homepage_display_order, status, published_at, created_by,
            updated_by
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )
    ");
    $statement->execute(adminEmployeesRepositoryWriteParameters(
        $employee,
        $adminUserId,
        true
    ));

    return (int)$pdo->lastInsertId();
}

function adminEmployeesRepositoryUpdate(
    PDO $pdo,
    int $employeeId,
    array $employee,
    int $adminUserId
): void {
    $statement = $pdo->prepare("
        UPDATE website_employees SET
            employee_code = ?, public_slug = ?, first_name_en = ?,
            middle_name_en = ?, last_name_en = ?, display_name_en = ?,
            display_name_ar = ?, department_id = ?, designation_id = ?,
            manager_employee_id = ?, branch_name_en = ?, branch_name_ar = ?,
            work_email = ?, mobile = ?, office_phone = ?, extension_number = ?,
            whatsapp_number = ?, photo_path = ?, office_address_en = ?,
            office_address_ar = ?, map_url = ?, linkedin_url = ?,
            facebook_url = ?, instagram_url = ?, x_url = ?, website_url = ?,
            bio_en = ?, bio_ar = ?, display_order = ?, is_public = ?,
            show_on_homepage = ?, homepage_display_order = ?, status = ?,
            published_at = ?, updated_by = ?
        WHERE id = ?
    ");
    $parameters = adminEmployeesRepositoryWriteParameters(
        $employee,
        $adminUserId,
        false
    );
    $parameters[] = $employeeId;
    $statement->execute($parameters);
}

function adminEmployeesRepositoryUpdatePhotoPath(
    PDO $pdo,
    int $employeeId,
    string $photoPath,
    int $adminUserId
): void {
    $statement = $pdo->prepare("
        UPDATE website_employees
        SET photo_path = ?, updated_by = ?
        WHERE id = ?
    ");
    $statement->execute([$photoPath, $adminUserId, $employeeId]);
}

function adminEmployeesRepositoryWriteParameters(
    array $employee,
    int $adminUserId,
    bool $includeCreatedBy
): array {
    $columns = [
        'employee_code', 'public_slug', 'first_name_en', 'middle_name_en',
        'last_name_en', 'display_name_en', 'display_name_ar', 'department_id',
        'designation_id', 'manager_employee_id', 'branch_name_en',
        'branch_name_ar', 'work_email', 'mobile', 'office_phone',
        'extension_number', 'whatsapp_number', 'photo_path',
        'office_address_en', 'office_address_ar', 'map_url', 'linkedin_url',
        'facebook_url', 'instagram_url', 'x_url', 'website_url', 'bio_en',
        'bio_ar', 'display_order', 'is_public', 'show_on_homepage',
        'homepage_display_order', 'status', 'published_at',
    ];
    $parameters = [];

    foreach ($columns as $column) {
        $parameters[] = $employee[$column] ?? null;
    }

    if ($includeCreatedBy) {
        $parameters[] = $adminUserId;
    }

    $parameters[] = $adminUserId;

    return $parameters;
}

function adminEmployeesRepositoryCurrentQr(
    PDO $pdo,
    int $employeeId,
    bool $forUpdate = false
): ?array {
    $sql = "
        SELECT
            id,
            employee_id,
            profile_url,
            file_path,
            checksum,
            status,
            scan_count,
            last_scanned_at,
            generated_by,
            generated_at,
            updated_at
        FROM website_employee_qr_codes
        WHERE employee_id = ?
          AND status IN ('ACTIVE', 'INACTIVE')
        ORDER BY id DESC
        LIMIT 1
    ";

    if ($forUpdate) {
        $sql .= ' FOR UPDATE';
    }

    $statement = $pdo->prepare($sql);
    $statement->execute([$employeeId]);
    $qr = $statement->fetch(PDO::FETCH_ASSOC);

    return $qr ?: null;
}

function adminEmployeesRepositoryHasCurrentQr(
    PDO $pdo,
    int $employeeId
): bool {
    return adminEmployeesRepositoryCurrentQr($pdo, $employeeId) !== null;
}

function adminEmployeesRepositoryUpdateQrStatus(
    PDO $pdo,
    int $qrCodeId,
    int $employeeId,
    string $fromStatus,
    string $toStatus
): bool {
    if (
        !in_array($fromStatus, ['ACTIVE', 'INACTIVE'], true) ||
        !in_array($toStatus, ['ACTIVE', 'INACTIVE'], true)
    ) {
        throw new InvalidArgumentException('Unsupported employee QR status transition.');
    }

    $statement = $pdo->prepare("
        UPDATE website_employee_qr_codes
        SET status = ?, updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
          AND employee_id = ?
          AND status = ?
    ");
    $statement->execute([
        $toStatus,
        $qrCodeId,
        $employeeId,
        $fromStatus,
    ]);

    return $statement->rowCount() === 1;
}

function adminEmployeesRepositoryQrEmployeeById(
    PDO $pdo,
    int $employeeId,
    bool $forUpdate = false
): ?array {
    $sql = "
        SELECT
            employee.*,
            department.name_en AS department_name_en,
            department.name_ar AS department_name_ar,
            designation.name_en AS designation_name_en,
            designation.name_ar AS designation_name_ar
        FROM website_employees employee
        LEFT JOIN website_employee_departments department
            ON department.id = employee.department_id
        LEFT JOIN website_employee_designations designation
            ON designation.id = employee.designation_id
        WHERE employee.id = ?
        LIMIT 1
    ";

    if ($forUpdate) {
        $sql .= ' FOR UPDATE';
    }

    $statement = $pdo->prepare($sql);
    $statement->execute([$employeeId]);
    $employee = $statement->fetch(PDO::FETCH_ASSOC);

    return $employee ?: null;
}
