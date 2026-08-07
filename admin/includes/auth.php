<?php

declare(strict_types=1);

const ADMIN_AUTH_SESSION_USER_ID = 'admin_user_id';
const ADMIN_AUTH_SESSION_DB_TOKEN = 'admin_db_session_token';
const ADMIN_AUTH_SESSION_PERMISSIONS = 'admin_permissions';

function adminCurrentUserId(): ?int
{
    $userId = $_SESSION[ADMIN_AUTH_SESSION_USER_ID] ?? null;

    if (!is_int($userId) && !ctype_digit((string)$userId)) {
        return null;
    }

    $userId = (int)$userId;

    return $userId > 0 ? $userId : null;
}

function adminIsAuthenticated(): bool
{
    return adminCurrentUserId() !== null;
}

function adminLoadUser(PDO $pdo, int $adminUserId): ?array
{
    $statement = $pdo->prepare("
        SELECT
            id,
            email,
            display_name_en,
            display_name_ar,
            preferred_language,
            avatar_path,
            status,
            must_change_password,
            email_verified_at,
            failed_login_attempts,
            locked_until,
            last_login_at
        FROM website_admin_users
        WHERE id = ?
        LIMIT 1
    ");

    $statement->execute([$adminUserId]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    return $user ?: null;
}

function adminLoadPermissions(PDO $pdo, int $adminUserId): array
{
    $statement = $pdo->prepare("
        SELECT DISTINCT
            permission.permission_code
        FROM website_admin_user_roles user_role
        INNER JOIN website_admin_roles role
            ON role.id = user_role.role_id
           AND role.status = 'ACTIVE'
        INNER JOIN website_admin_role_permissions role_permission
            ON role_permission.role_id = role.id
        INNER JOIN website_admin_permissions permission
            ON permission.id = role_permission.permission_id
           AND permission.status = 'ACTIVE'
        WHERE user_role.admin_user_id = ?
        ORDER BY permission.permission_code
    ");

    $statement->execute([$adminUserId]);

    return array_values(
        array_filter(
            $statement->fetchAll(PDO::FETCH_COLUMN),
            static fn(mixed $permission): bool =>
                is_string($permission) && $permission !== ''
        )
    );
}

function adminCurrentPermissions(PDO $pdo): array
{
    $permissions = $_SESSION[ADMIN_AUTH_SESSION_PERMISSIONS] ?? null;

    if (is_array($permissions)) {
        return array_values(
            array_filter(
                $permissions,
                static fn(mixed $permission): bool =>
                    is_string($permission) && $permission !== ''
            )
        );
    }

    $adminUserId = adminCurrentUserId();

    if ($adminUserId === null) {
        return [];
    }

    $permissions = adminLoadPermissions($pdo, $adminUserId);
    $_SESSION[ADMIN_AUTH_SESSION_PERMISSIONS] = $permissions;

    return $permissions;
}

function adminHasPermission(PDO $pdo, string $permissionCode): bool
{
    return in_array(
        $permissionCode,
        adminCurrentPermissions($pdo),
        true
    );
}

function adminCreateDatabaseSession(
    PDO $pdo,
    int $adminUserId
): string {
    $rawToken = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $rawToken);
    $csrfTokenHash = hash('sha256', adminCsrfToken());

    $statement = $pdo->prepare("
        INSERT INTO website_admin_sessions
        (
            admin_user_id,
            session_token_hash,
            csrf_token_hash,
            ip_hash,
            user_agent,
            last_activity_at,
            expires_at
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            NOW(),
            DATE_ADD(NOW(), INTERVAL 8 HOUR)
        )
    ");

    $statement->execute([
        $adminUserId,
        $tokenHash,
        $csrfTokenHash,
        adminClientIpHash(),
        adminUserAgent(),
    ]);

    $_SESSION[ADMIN_AUTH_SESSION_DB_TOKEN] = $rawToken;

    return $rawToken;
}

function adminValidateDatabaseSession(PDO $pdo): bool
{
    $adminUserId = adminCurrentUserId();
    $rawToken = $_SESSION[ADMIN_AUTH_SESSION_DB_TOKEN] ?? null;

    if (
        $adminUserId === null ||
        !is_string($rawToken) ||
        strlen($rawToken) !== 64
    ) {
        return false;
    }

    $statement = $pdo->prepare("
        SELECT
            id,
            expires_at,
            revoked_at
        FROM website_admin_sessions
        WHERE admin_user_id = ?
          AND session_token_hash = ?
          AND revoked_at IS NULL
          AND expires_at > NOW()
        LIMIT 1
    ");

    $statement->execute([
        $adminUserId,
        hash('sha256', $rawToken),
    ]);

    $databaseSession = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$databaseSession) {
        return false;
    }

    $update = $pdo->prepare("
        UPDATE website_admin_sessions
        SET last_activity_at = NOW()
        WHERE id = ?
    ");

    $update->execute([(int)$databaseSession['id']]);

    return true;
}

function adminRevokeCurrentDatabaseSession(
    PDO $pdo,
    string $reason = 'LOGOUT'
): void {
    $adminUserId = adminCurrentUserId();
    $rawToken = $_SESSION[ADMIN_AUTH_SESSION_DB_TOKEN] ?? null;

    if (
        $adminUserId === null ||
        !is_string($rawToken) ||
        $rawToken === ''
    ) {
        return;
    }

    $statement = $pdo->prepare("
        UPDATE website_admin_sessions
        SET
            revoked_at = NOW(),
            revoke_reason = ?
        WHERE admin_user_id = ?
          AND session_token_hash = ?
          AND revoked_at IS NULL
    ");

    $statement->execute([
        mb_substr($reason, 0, 255),
        $adminUserId,
        hash('sha256', $rawToken),
    ]);
}

function adminEstablishAuthentication(
    PDO $pdo,
    int $adminUserId
): void {
    adminRegenerateSession();
    adminRotateCsrfToken();

    $_SESSION[ADMIN_AUTH_SESSION_USER_ID] = $adminUserId;
    $_SESSION[ADMIN_AUTH_SESSION_PERMISSIONS] =
        adminLoadPermissions($pdo, $adminUserId);

    adminCreateDatabaseSession($pdo, $adminUserId);
}

function adminClearAuthentication(PDO $pdo): void
{
    adminRevokeCurrentDatabaseSession($pdo);

    unset(
        $_SESSION[ADMIN_AUTH_SESSION_USER_ID],
        $_SESSION[ADMIN_AUTH_SESSION_DB_TOKEN],
        $_SESSION[ADMIN_AUTH_SESSION_PERMISSIONS]
    );

    adminRotateCsrfToken();
}

function adminRequireAuthentication(PDO $pdo): array
{
    if (
        adminSessionIsExpired() ||
        !adminIsAuthenticated() ||
        !adminValidateDatabaseSession($pdo)
    ) {
        if (adminIsAuthenticated()) {
            adminRevokeCurrentDatabaseSession(
                $pdo,
                'SESSION_EXPIRED'
            );
        }

        adminDestroyPhpSession();

        $returnTo = rawurlencode(adminCurrentPath());

        adminRedirect(
            '/admin/login.php?reason=session_expired&return_to=' .
            $returnTo
        );
    }

    $adminUserId = adminCurrentUserId();

    if ($adminUserId === null) {
        adminRedirect('/admin/login.php');
    }

    $user = adminLoadUser($pdo, $adminUserId);

    if (!$user || $user['status'] !== 'ACTIVE') {
        adminClearAuthentication($pdo);
        adminDestroyPhpSession();

        adminRedirect('/admin/login.php?reason=account_unavailable');
    }

    adminTouchSession();

    return $user;
}

function adminRequirePermission(
    PDO $pdo,
    string $permissionCode
): array {
    $user = adminRequireAuthentication($pdo);

    if (!adminHasPermission($pdo, $permissionCode)) {
        http_response_code(403);

        echo 'You do not have permission to access this resource.';
        exit;
    }

    return $user;
}