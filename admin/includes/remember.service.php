<?php

declare(strict_types=1);

const ADMIN_REMEMBER_COOKIE = 'hdc_admin_remember';
const ADMIN_REMEMBER_LIFETIME_SECONDS = 2592000;

function adminRememberCookieOptions(int $expires): array
{
    return [
        'expires' => $expires,
        'path' => '/admin',
        'domain' => '',
        'secure' => adminIsHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ];
}

function adminSetRememberCookie(
    string $selector,
    string $validator,
    int $expires
): void {
    setcookie(
        ADMIN_REMEMBER_COOKIE,
        $selector . ':' . $validator,
        adminRememberCookieOptions($expires)
    );
}

function adminClearRememberCookie(): void
{
    setcookie(
        ADMIN_REMEMBER_COOKIE,
        '',
        adminRememberCookieOptions(time() - 42000)
    );

    unset($_COOKIE[ADMIN_REMEMBER_COOKIE]);
}

function adminParseRememberCookie(?string $cookieValue): ?array
{
    if (!is_string($cookieValue) || $cookieValue === '') {
        return null;
    }

    $parts = explode(':', $cookieValue, 2);

    if (count($parts) !== 2) {
        return null;
    }

    [$selector, $validator] = $parts;

    if (
        preg_match('/^[a-f0-9]{24}$/', $selector) !== 1 ||
        preg_match('/^[a-f0-9]{64}$/', $validator) !== 1
    ) {
        return null;
    }

    return [
        'selector' => $selector,
        'validator' => $validator,
    ];
}

function adminRevokeRememberTokens(
    PDO $pdo,
    int $adminUserId
): void {
    $statement = $pdo->prepare("
        UPDATE website_admin_remember_tokens
        SET revoked_at = NOW()
        WHERE admin_user_id = ?
          AND revoked_at IS NULL
    ");

    $statement->execute([$adminUserId]);
}

function adminCreateRememberToken(
    PDO $pdo,
    int $adminUserId
): void {
    $selector = bin2hex(random_bytes(12));
    $validator = bin2hex(random_bytes(32));
    $validatorHash = hash('sha256', $validator);

    $expiresTimestamp =
        time() + ADMIN_REMEMBER_LIFETIME_SECONDS;

    $expiresAt = date(
        'Y-m-d H:i:s',
        $expiresTimestamp
    );

    $statement = $pdo->prepare("
        INSERT INTO website_admin_remember_tokens
        (
            admin_user_id,
            selector,
            validator_hash,
            ip_hash,
            user_agent,
            expires_at,
            created_at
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
        $selector,
        $validatorHash,
        adminClientIpHash(),
        adminUserAgent(),
        $expiresAt,
    ]);

    adminSetRememberCookie(
        $selector,
        $validator,
        $expiresTimestamp
    );
}

function adminFindRememberToken(
    PDO $pdo,
    string $selector
): ?array {
    $statement = $pdo->prepare("
        SELECT
            token.id,
            token.admin_user_id,
            token.validator_hash,
            token.expires_at,
            token.revoked_at,
            user.status AS user_status
        FROM website_admin_remember_tokens token
        INNER JOIN website_admin_users user
            ON user.id = token.admin_user_id
        WHERE token.selector = ?
        LIMIT 1
    ");

    $statement->execute([$selector]);
    $token = $statement->fetch(PDO::FETCH_ASSOC);

    return $token ?: null;
}

function adminRevokeRememberTokenById(
    PDO $pdo,
    int $tokenId
): void {
    $statement = $pdo->prepare("
        UPDATE website_admin_remember_tokens
        SET revoked_at = NOW()
        WHERE id = ?
          AND revoked_at IS NULL
    ");

    $statement->execute([$tokenId]);
}

function adminAttemptRememberedAuthentication(
    PDO $pdo
): bool {
    if (adminIsAuthenticated()) {
        return true;
    }

    $parsed = adminParseRememberCookie(
        $_COOKIE[ADMIN_REMEMBER_COOKIE] ?? null
    );

    if ($parsed === null) {
        return false;
    }

    $token = adminFindRememberToken(
        $pdo,
        $parsed['selector']
    );

    if (!$token) {
        adminClearRememberCookie();
        return false;
    }

    $tokenId = (int)$token['id'];
    $adminUserId = (int)$token['admin_user_id'];

    $expiresTimestamp = strtotime(
        (string)$token['expires_at']
    );

    $isExpired =
        $expiresTimestamp === false ||
        $expiresTimestamp <= time();

    $isRevoked = $token['revoked_at'] !== null;
    $isUserActive = $token['user_status'] === 'ACTIVE';

    $validatorIsValid = hash_equals(
        (string)$token['validator_hash'],
        hash('sha256', $parsed['validator'])
    );

    if (
        $isExpired ||
        $isRevoked ||
        !$isUserActive ||
        !$validatorIsValid
    ) {
        adminRevokeRememberTokenById(
            $pdo,
            $tokenId
        );

        adminClearRememberCookie();

        return false;
    }

    $pdo->beginTransaction();

    try {
        adminRevokeRememberTokenById(
            $pdo,
            $tokenId
        );

        adminEstablishAuthentication(
            $pdo,
            $adminUserId
        );

        adminCreateRememberToken(
            $pdo,
            $adminUserId
        );

        $update = $pdo->prepare("
            UPDATE website_admin_remember_tokens
            SET last_used_at = NOW()
            WHERE id = ?
        ");

        $update->execute([$tokenId]);

        adminRecordSecurityEvent(
            $pdo,
            'LOGIN_SUCCESS',
            $adminUserId,
            null,
            'REMEMBER_TOKEN'
        );

        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        adminClearRememberCookie();

        throw $exception;
    }

    return true;
}

function adminEnableRememberMe(
    PDO $pdo,
    int $adminUserId
): void {
    adminRevokeRememberTokens(
        $pdo,
        $adminUserId
    );

    adminCreateRememberToken(
        $pdo,
        $adminUserId
    );
}

function adminDisableRememberMe(
    PDO $pdo,
    ?int $adminUserId = null
): void {
    if ($adminUserId !== null && $adminUserId > 0) {
        adminRevokeRememberTokens(
            $pdo,
            $adminUserId
        );
    } else {
        $parsed = adminParseRememberCookie(
            $_COOKIE[ADMIN_REMEMBER_COOKIE] ?? null
        );

        if ($parsed !== null) {
            $token = adminFindRememberToken(
                $pdo,
                $parsed['selector']
            );

            if ($token) {
                adminRevokeRememberTokenById(
                    $pdo,
                    (int)$token['id']
                );
            }
        }
    }

    adminClearRememberCookie();
}

function adminLogoutWithRememberCleanup(PDO $pdo): void
{
    $adminUserId = adminCurrentUserId();

    adminDisableRememberMe(
        $pdo,
        $adminUserId
    );

    adminLogoutCurrentUser($pdo);
}