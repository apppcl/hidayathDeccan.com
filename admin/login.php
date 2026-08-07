<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/login.controller.php';

$language = $adminLoginView['language'];
$direction = $adminLoginView['direction'];
$text = $adminLoginView['text'];
$returnTo = $adminLoginView['return_to'];
$englishUrl = adminLoginUrl('en', $returnTo);
$arabicUrl = adminLoginUrl('ar', $returnTo);
$forgotPasswordUrl = '/admin/forgot-password.php?' . http_build_query([
    'lang' => $language,
], '', '&', PHP_QUERY_RFC3986);
?>
<!doctype html>
<html lang="<?= adminEscape($language) ?>" dir="<?= adminEscape($direction) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title><?= adminEscape($text['page_title']) ?></title>
    <link rel="stylesheet" href="/admin/assets/css/login.css">
    <script src="/admin/assets/js/login.js" defer></script>
</head>
<body>
    <main class="login-shell">
        <section class="login-card" aria-labelledby="login-heading">
            <header class="login-header">
                <a class="brand-link" href="/" aria-label="<?= adminEscape($text['back_to_website']) ?>">
                    <img
                        class="brand-logo"
                        src="/assets/images/branding/hdc-logo.png"
                        alt="<?= adminEscape($text['brand_alt']) ?>"
                        width="210"
                        height="70"
                    >
                </a>
                <p class="eyebrow"><?= adminEscape($text['eyebrow']) ?></p>
                <h1 id="login-heading"><?= adminEscape($text['heading']) ?></h1>
                <p class="login-intro"><?= adminEscape($text['intro']) ?></p>
            </header>

            <?php if (is_string($adminLoginView['message'])): ?>
                <div
                    class="alert alert--<?= adminEscape($adminLoginView['message_type']) ?>"
                    role="<?= $adminLoginView['message_type'] === 'error' ? 'alert' : 'status' ?>"
                    <?= $adminLoginView['message_type'] === 'error' ? 'tabindex="-1" data-validation-summary' : '' ?>
                >
                    <?php if ($adminLoginView['message_type'] === 'error'): ?>
                        <span class="visually-hidden"><?= adminEscape($text['error_heading']) ?>: </span>
                    <?php endif; ?>
                    <?= adminEscape($adminLoginView['message']) ?>
                </div>
            <?php endif; ?>

            <form
                class="login-form"
                method="post"
                action="<?= adminEscape(adminLoginUrl($language, $returnTo)) ?>"
                data-login-form
            >
                <?= adminCsrfField() ?>
                <input type="hidden" name="lang" value="<?= adminEscape($language) ?>">
                <input type="hidden" name="return_to" value="<?= adminEscape($returnTo) ?>">

                <div class="field">
                    <label for="email"><?= adminEscape($text['email']) ?></label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="<?= adminEscape($adminLoginView['email']) ?>"
                        placeholder="<?= adminEscape($text['email_placeholder']) ?>"
                        autocomplete="email"
                        inputmode="email"
                        maxlength="190"
                        required
                        autofocus
                        <?= $adminLoginView['error_code'] !== null ? 'aria-invalid="true"' : '' ?>
                    >
                </div>

                <div class="field">
                    <label for="password"><?= adminEscape($text['password']) ?></label>
                    <div class="password-control">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            required
                            data-password-input
                            <?= $adminLoginView['error_code'] !== null ? 'aria-invalid="true"' : '' ?>
                        >
                        <button
                            class="password-toggle"
                            type="button"
                            aria-controls="password"
                            aria-pressed="false"
                            data-password-toggle
                            data-show-label="<?= adminEscape($text['show_password']) ?>"
                            data-hide-label="<?= adminEscape($text['hide_password']) ?>"
                        ><?= adminEscape($text['show_password']) ?></button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-label" for="remember-me">
                        <input id="remember-me" name="remember_me" type="checkbox" value="1">
                        <span><?= adminEscape($text['remember_me']) ?></span>
                    </label>
                    <a href="<?= adminEscape($forgotPasswordUrl) ?>">
                        <?= adminEscape($text['forgot_password']) ?>
                    </a>
                </div>

                <button
                    class="submit-button"
                    type="submit"
                    data-submit-button
                    data-loading-label="<?= adminEscape($text['signing_in']) ?>"
                >
                    <span data-submit-label><?= adminEscape($text['sign_in']) ?></span>
                    <span class="button-spinner" aria-hidden="true"></span>
                </button>
            </form>

            <footer class="login-footer">
                <nav class="language-switch" aria-label="<?= adminEscape($text['language_label']) ?>">
                    <a href="<?= adminEscape($englishUrl) ?>" hreflang="en" lang="en" <?= $language === 'en' ? 'aria-current="page"' : '' ?>>
                        <?= adminEscape($text['english']) ?>
                    </a>
                    <span aria-hidden="true">·</span>
                    <a href="<?= adminEscape($arabicUrl) ?>" hreflang="ar" lang="ar" dir="rtl" <?= $language === 'ar' ? 'aria-current="page"' : '' ?>>
                        <?= adminEscape($text['arabic']) ?>
                    </a>
                </nav>
                <a class="public-link" href="/">
                    <span aria-hidden="true"><?= $direction === 'rtl' ? '←' : '←' ?></span>
                    <?= adminEscape($text['back_to_website']) ?>
                </a>
                <p class="security-note"><?= adminEscape($text['secure_access']) ?></p>
            </footer>
        </section>
    </main>
</body>
</html>
