<?php

declare(strict_types=1);

const ADMIN_LOGIN_FEEDBACK_KEY = 'admin_login_feedback';

function adminSendAuthenticationHeaders(): void
{
    if (headers_sent()) {
        return;
    }

    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header(
        "Content-Security-Policy: default-src 'none'; " .
        "base-uri 'none'; form-action 'self'; frame-ancestors 'none'; " .
        "img-src 'self'; style-src 'self'; script-src 'self'"
    );
}

function adminLoginLanguage(mixed $language): string
{
    return is_string($language) && strtolower($language) === 'ar'
        ? 'ar'
        : 'en';
}

function adminLoginTranslations(string $language): array
{
    $translations = [
        'en' => [
            'page_title' => 'Administration Sign In | Hidayath Deccan',
            'brand_alt' => 'Hidayath Deccan',
            'eyebrow' => 'Administration',
            'heading' => 'Welcome back',
            'intro' => 'Sign in to continue to the administration portal.',
            'email' => 'Email address',
            'email_placeholder' => 'name@company.com',
            'password' => 'Password',
            'show_password' => 'Show password',
            'hide_password' => 'Hide password',
            'remember_me' => 'Remember me',
            'forgot_password' => 'Forgot password?',
            'sign_in' => 'Sign in',
            'signing_in' => 'Signing in…',
            'language_label' => 'Choose language',
            'english' => 'English',
            'arabic' => 'العربية',
            'back_to_website' => 'Back to public website',
            'secure_access' => 'Authorized personnel only',
            'error_heading' => 'There was a problem signing in',
            'invalid_credentials' => 'The email address or password is incorrect.',
            'account_locked' => 'Sign-in is temporarily unavailable. Please try again later.',
            'account_unavailable' => 'Sign-in is currently unavailable. Please contact an administrator.',
            'session_expired' => 'Your session expired. Please sign in again.',
            'logged_out' => 'You have been signed out securely.',
            'unexpected_error' => 'We could not complete sign-in. Please try again.',
            'csrf_error' => 'Your security token expired. Refresh the page and try again.',
        ],
        'ar' => [
            'page_title' => 'تسجيل دخول الإدارة | هداية ديكان',
            'brand_alt' => 'هداية ديكان',
            'eyebrow' => 'الإدارة',
            'heading' => 'مرحباً بعودتك',
            'intro' => 'سجّل الدخول للمتابعة إلى بوابة الإدارة.',
            'email' => 'البريد الإلكتروني',
            'email_placeholder' => 'name@company.com',
            'password' => 'كلمة المرور',
            'show_password' => 'إظهار كلمة المرور',
            'hide_password' => 'إخفاء كلمة المرور',
            'remember_me' => 'تذكرني',
            'forgot_password' => 'هل نسيت كلمة المرور؟',
            'sign_in' => 'تسجيل الدخول',
            'signing_in' => 'جارٍ تسجيل الدخول…',
            'language_label' => 'اختر اللغة',
            'english' => 'English',
            'arabic' => 'العربية',
            'back_to_website' => 'العودة إلى الموقع العام',
            'secure_access' => 'للموظفين المخولين فقط',
            'error_heading' => 'تعذر تسجيل الدخول',
            'invalid_credentials' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
            'account_locked' => 'تسجيل الدخول غير متاح مؤقتاً. يرجى المحاولة لاحقاً.',
            'account_unavailable' => 'تسجيل الدخول غير متاح حالياً. يرجى التواصل مع مسؤول النظام.',
            'session_expired' => 'انتهت صلاحية جلستك. يرجى تسجيل الدخول مرة أخرى.',
            'logged_out' => 'تم تسجيل خروجك بأمان.',
            'unexpected_error' => 'تعذر إكمال تسجيل الدخول. يرجى المحاولة مرة أخرى.',
            'csrf_error' => 'انتهت صلاحية رمز الأمان. حدّث الصفحة وحاول مرة أخرى.',
        ],
    ];

    return $translations[$language] ?? $translations['en'];
}

function adminLoginSafeReturnTo(mixed $returnTo): string
{
    $candidate = adminSafeInternalPath(
        is_string($returnTo) ? $returnTo : null,
        '/admin/dashboard/'
    );
    $path = parse_url($candidate, PHP_URL_PATH);

    if (
        !is_string($path) ||
        !str_starts_with($path, '/admin/') ||
        str_contains($candidate, '\\')
    ) {
        return '/admin/dashboard/';
    }

    return $candidate;
}

function adminLoginUrl(string $language, string $returnTo): string
{
    $query = http_build_query([
        'lang' => $language,
        'return_to' => $returnTo,
    ], '', '&', PHP_QUERY_RFC3986);

    return '/admin/login.php?' . $query;
}

function adminLoginHasValidSession(PDO $pdo): bool
{
    if (!adminIsAuthenticated()) {
        return false;
    }

    if (!adminSessionIsExpired() && adminValidateDatabaseSession($pdo)) {
        adminTouchSession();
        return true;
    }

    adminClearAuthentication($pdo);

    return false;
}

function adminLoginStoreFeedback(array $feedback): void
{
    $_SESSION[ADMIN_LOGIN_FEEDBACK_KEY] = $feedback;
}

function adminLoginPullFeedback(): ?array
{
    $feedback = $_SESSION[ADMIN_LOGIN_FEEDBACK_KEY] ?? null;
    unset($_SESSION[ADMIN_LOGIN_FEEDBACK_KEY]);

    return is_array($feedback) ? $feedback : null;
}

function adminLoginMessageForCode(array $text, string $code): string
{
    return match ($code) {
        'ACCOUNT_LOCKED' => $text['account_locked'],
        'ACCOUNT_UNAVAILABLE' => $text['invalid_credentials'],
        'account_unavailable' => $text['account_unavailable'],
        'session_expired' => $text['session_expired'],
        'logged_out' => $text['logged_out'],
        'CSRF_INVALID' => $text['csrf_error'],
        'UNEXPECTED_ERROR' => $text['unexpected_error'],
        default => $text['invalid_credentials'],
    };
}

function adminHandleLoginRequest(PDO $pdo): array
{
    adminSendAuthenticationHeaders();

    $language = adminLoginLanguage(
        $_POST['lang'] ?? $_GET['lang'] ?? 'en'
    );
    $text = adminLoginTranslations($language);
    $returnTo = adminLoginSafeReturnTo(
        $_POST['return_to'] ?? $_GET['return_to'] ?? null
    );
    $view = [
        'language' => $language,
        'direction' => $language === 'ar' ? 'rtl' : 'ltr',
        'text' => $text,
        'return_to' => $returnTo,
        'email' => '',
        'message' => null,
        'message_type' => null,
        'error_code' => null,
    ];

    if (!adminIsPostRequest()) {
        try {
            if (
                adminLoginHasValidSession($pdo) ||
                adminAttemptRememberedAuthentication($pdo)
            ) {
                adminRedirect('/admin/dashboard/');
            }
        } catch (Throwable $exception) {
            error_log('Admin automatic authentication failed: ' . $exception->getMessage());
            $view['message'] = $text['unexpected_error'];
            $view['message_type'] = 'error';
            $view['error_code'] = 'UNEXPECTED_ERROR';
        }

        $feedback = adminLoginPullFeedback();
        if ($feedback !== null) {
            $view['email'] = is_string($feedback['email'] ?? null)
                ? $feedback['email']
                : '';
            $code = is_string($feedback['code'] ?? null)
                ? $feedback['code']
                : 'INVALID_CREDENTIALS';
            $view['message'] = adminLoginMessageForCode($text, $code);
            $view['message_type'] = 'error';
            $view['error_code'] = $code;
        } elseif ($view['message'] === null) {
            $reason = is_string($_GET['reason'] ?? null)
                ? $_GET['reason']
                : '';
            if (in_array(
                $reason,
                ['session_expired', 'account_unavailable', 'logged_out'],
                true
            )) {
                $view['message'] = adminLoginMessageForCode($text, $reason);
                $view['message_type'] = $reason === 'logged_out' ? 'success' : 'notice';
            }
        }

        return $view;
    }

    adminRequireValidCsrf();

    $submittedEmail = is_string($_POST['email'] ?? null)
        ? adminNormalizeEmail($_POST['email'])
        : '';
    $view['email'] = mb_substr($submittedEmail, 0, 190);
    $password = is_string($_POST['password'] ?? null)
        ? $_POST['password']
        : '';
    $rememberMe = filter_var(
        $_POST['remember_me'] ?? false,
        FILTER_VALIDATE_BOOLEAN
    );
    $emailIsValid =
        $submittedEmail !== '' &&
        mb_strlen($submittedEmail) <= 190 &&
        filter_var($submittedEmail, FILTER_VALIDATE_EMAIL) !== false;

    try {
        $result = $emailIsValid
            ? adminAttemptLogin($pdo, $submittedEmail, $password)
            : [
                'success' => false,
                'code' => 'INVALID_CREDENTIALS',
            ];

        if (($result['success'] ?? false) === true) {
            $adminUserId = isset($result['user_id'])
                ? (int)$result['user_id']
                : 0;

            if ($rememberMe && $adminUserId > 0) {
                adminEnableRememberMe($pdo, $adminUserId);
            } else {
                adminDisableRememberMe($pdo);
            }

            // adminAttemptLogin() establishes the session and rotates CSRF.
            adminRedirect($returnTo, 303);
        }

        $code = is_string($result['code'] ?? null)
            ? $result['code']
            : 'INVALID_CREDENTIALS';
        adminLoginStoreFeedback([
            'code' => $code,
            'email' => $view['email'],
        ]);
        adminRedirect(adminLoginUrl($language, $returnTo), 303);
    } catch (Throwable $exception) {
        error_log('Admin login request failed: ' . $exception->getMessage());

        if (adminIsAuthenticated()) {
            try {
                adminLogoutWithRememberCleanup($pdo);
                adminStartSession();
            } catch (Throwable $cleanupException) {
                error_log('Admin login cleanup failed: ' . $cleanupException->getMessage());
            }
        }

        $view['message'] = $text['unexpected_error'];
        $view['message_type'] = 'error';
        $view['error_code'] = 'UNEXPECTED_ERROR';
        return $view;
    }
}

$adminLoginView = adminHandleLoginRequest($adminDatabase);
