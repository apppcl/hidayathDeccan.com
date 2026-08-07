<?php

declare(strict_types=1);

const ADMIN_LOGIN_MAX_ATTEMPTS = 5;
const ADMIN_LOGIN_LOCK_MINUTES = 15;

function adminRecordSecurityEvent(
    PDO $pdo,
    string $eventType,
    ?int $adminUserId = null,
    ?string $attemptedEmail = null,
    ?string $failureReason = null
): void {
    $statement = $pdo->prepare("
        INSERT INTO website_admin_login_history
        (
            admin_user_id,
            attempted_email,
            event_type,
            failure_reason,
            ip_hash,
            user_agent,
            occurred_at
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            NOW()
        )
    ");

    $statement->execute([
        $adminUserId,
        $attemptedEmail !== null
            ? mb_substr(adminNormalizeEmail($attemptedEmail), 0, 190)
            : null,
        $eventType,
        $failureReason !== null
            ? mb_substr($failureReason, 0, 100)
            : null,
        adminClientIpHash(),
        adminUserAgent(),
    ]);
}

function adminFindUserForLogin(
    PDO $pdo,
    string $email
): ?array {
    $statement = $pdo->prepare("
        SELECT
            id,
            email,
            password_hash,
            display_name_en,
            display_name_ar,
            preferred_language,
            status,
            must_change_password,
            failed_login_attempts,
            locked_until,
            last_login_at
        FROM website_admin_users
        WHERE email = ?
        LIMIT 1
    ");

    $statement->execute([
        adminNormalizeEmail($email),
    ]);

    $user = $statement->fetch(PDO::FETCH_ASSOC);

    return $user ?: null;
}

function adminAccountIsTemporarilyLocked(array $user): bool
{
    $lockedUntil = $user['locked_until'] ?? null;

    if (!is_string($lockedUntil) || trim($lockedUntil) === '') {
        return false;
    }

    $lockedTimestamp = strtotime($lockedUntil);

    return $lockedTimestamp !== false && $lockedTimestamp > time();
}

function adminAccountLockRemainingSeconds(array $user): int
{
    $lockedUntil = $user['locked_until'] ?? null;

    if (!is_string($lockedUntil) || trim($lockedUntil) === '') {
        return 0;
    }

    $lockedTimestamp = strtotime($lockedUntil);

    if ($lockedTimestamp === false) {
        return 0;
    }

    return max(0, $lockedTimestamp - time());
}

function adminResetFailedLoginState(
    PDO $pdo,
    int $adminUserId
): void {
    $statement = $pdo->prepare("
        UPDATE website_admin_users
        SET
            failed_login_attempts = 0,
            locked_until = NULL
        WHERE id = ?
    ");

    $statement->execute([$adminUserId]);
}

function adminRegisterFailedLogin(
    PDO $pdo,
    array $user,
    string $email
): array {
    $adminUserId = (int)$user['id'];
    $currentAttempts = (int)$user['failed_login_attempts'];
    $nextAttempts = $currentAttempts + 1;
    $shouldLock = $nextAttempts >= ADMIN_LOGIN_MAX_ATTEMPTS;

    if ($shouldLock) {
        $statement = $pdo->prepare("
            UPDATE website_admin_users
            SET
                failed_login_attempts = ?,
                locked_until = DATE_ADD(
                    NOW(),
                    INTERVAL ? MINUTE
                )
            WHERE id = ?
        ");

        $statement->execute([
            $nextAttempts,
            ADMIN_LOGIN_LOCK_MINUTES,
            $adminUserId,
        ]);

        adminRecordSecurityEvent(
            $pdo,
            'ACCOUNT_LOCKED',
            $adminUserId,
            $email,
            'MAXIMUM_LOGIN_ATTEMPTS'
        );
    } else {
        $statement = $pdo->prepare("
            UPDATE website_admin_users
            SET failed_login_attempts = ?
            WHERE id = ?
        ");

        $statement->execute([
            $nextAttempts,
            $adminUserId,
        ]);
    }

    adminRecordSecurityEvent(
        $pdo,
        'LOGIN_FAILED',
        $adminUserId,
        $email,
        'INVALID_CREDENTIALS'
    );

    return [
        'attempts' => $nextAttempts,
        'locked' => $shouldLock,
        'remaining_attempts' => max(
            0,
            ADMIN_LOGIN_MAX_ATTEMPTS - $nextAttempts
        ),
    ];
}

function adminUpdateSuccessfulLogin(
    PDO $pdo,
    int $adminUserId
): void {
    $statement = $pdo->prepare("
        UPDATE website_admin_users
        SET
            failed_login_attempts = 0,
            locked_until = NULL,
            last_login_at = NOW(),
            last_login_ip_hash = ?
        WHERE id = ?
    ");

    $statement->execute([
        adminClientIpHash(),
        $adminUserId,
    ]);
}

function adminAttemptLogin(
    PDO $pdo,
    string $email,
    string $password
): array {
    $email = adminNormalizeEmail($email);

    if (
        $email === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        return [
            'success' => false,
            'code' => 'INVALID_CREDENTIALS',
            'message' => 'The email address or password is incorrect.',
        ];
    }

    if ($password === '') {
        return [
            'success' => false,
            'code' => 'INVALID_CREDENTIALS',
            'message' => 'The email address or password is incorrect.',
        ];
    }

    $user = adminFindUserForLogin($pdo, $email);

    if (!$user) {
        password_verify(
            $password,
            '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'
        );

        adminRecordSecurityEvent(
            $pdo,
            'LOGIN_FAILED',
            null,
            $email,
            'INVALID_CREDENTIALS'
        );

        return [
            'success' => false,
            'code' => 'INVALID_CREDENTIALS',
            'message' => 'The email address or password is incorrect.',
        ];
    }

    $adminUserId = (int)$user['id'];

    if (adminAccountIsTemporarilyLocked($user)) {
        adminRecordSecurityEvent(
            $pdo,
            'LOGIN_FAILED',
            $adminUserId,
            $email,
            'ACCOUNT_TEMPORARILY_LOCKED'
        );

        return [
            'success' => false,
            'code' => 'ACCOUNT_LOCKED',
            'message' => 'This account is temporarily locked.',
            'retry_after' =>
                adminAccountLockRemainingSeconds($user),
        ];
    }

    if ($user['status'] !== 'ACTIVE') {
        adminRecordSecurityEvent(
            $pdo,
            'LOGIN_FAILED',
            $adminUserId,
            $email,
            'ACCOUNT_NOT_ACTIVE'
        );

        return [
            'success' => false,
            'code' => 'ACCOUNT_UNAVAILABLE',
            'message' => 'This administrator account is unavailable.',
        ];
    }

    if (!password_verify($password, $user['password_hash'])) {
        $failure = adminRegisterFailedLogin(
            $pdo,
            $user,
            $email
        );

        return [
            'success' => false,
            'code' => $failure['locked']
                ? 'ACCOUNT_LOCKED'
                : 'INVALID_CREDENTIALS',
            'message' => $failure['locked']
                ? 'This account is temporarily locked.'
                : 'The email address or password is incorrect.',
            'remaining_attempts' =>
                $failure['remaining_attempts'],
        ];
    }

    if (password_needs_rehash(
        $user['password_hash'],
        PASSWORD_DEFAULT
    )) {
        $newHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        if (is_string($newHash) && $newHash !== '') {
            $rehashStatement = $pdo->prepare("
                UPDATE website_admin_users
                SET
                    password_hash = ?,
                    password_changed_at = NOW()
                WHERE id = ?
            ");

            $rehashStatement->execute([
                $newHash,
                $adminUserId,
            ]);
        }
    }

    $pdo->beginTransaction();

    try {
        adminUpdateSuccessfulLogin(
            $pdo,
            $adminUserId
        );

        adminEstablishAuthentication(
            $pdo,
            $adminUserId
        );

        adminRecordSecurityEvent(
            $pdo,
            'LOGIN_SUCCESS',
            $adminUserId,
            $email
        );

        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }

    return [
        'success' => true,
        'code' => 'LOGIN_SUCCESS',
        'user_id' => $adminUserId,
        'must_change_password' =>
            (bool)$user['must_change_password'],
    ];
}

function adminLogoutCurrentUser(PDO $pdo): void
{
    $adminUserId = adminCurrentUserId();

    if ($adminUserId !== null) {
        adminRecordSecurityEvent(
            $pdo,
            'LOGOUT',
            $adminUserId
        );
    }

    adminClearAuthentication($pdo);
    adminDestroyPhpSession();
}