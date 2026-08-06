<?php

declare(strict_types=1);

require_once __DIR__ . '/menu.service.php';
require_once __DIR__ . '/menu.renderer.php';

$site = require __DIR__ . '/../config/site.php';

$pageTitle = $pageTitle ?? 'Hidayath Deccan Company';
$pageDescription = $pageDescription
    ?? 'Hidayath Deccan provides trading, manufacturing, contracting, supplies, business services and technology solutions in Saudi Arabia.';
$currentPage = $currentPage ?? 'home';

$languageCode = websiteLanguage();
$pageDirection = websiteDirection($languageCode);
$primaryMenu = websiteLoadMenuTree('PRIMARY', $languageCode, 4);

$fullTitle = $pageTitle === $site['name']
    ? $site['name']
    : $pageTitle . ' | ' . $site['name'];

$navigationLabel = $languageCode === 'ar'
    ? 'التنقل الرئيسي'
    : 'Primary navigation';

$openNavigationLabel = $languageCode === 'ar'
    ? 'فتح قائمة التنقل'
    : 'Open navigation';

$skipLabel = $languageCode === 'ar'
    ? 'انتقل إلى المحتوى'
    : 'Skip to content';

$requestQuoteLabel = $languageCode === 'ar'
    ? 'طلب عرض سعر'
    : 'Request Quote';

$telephoneLabel = $languageCode === 'ar'
    ? 'اتصل على +966 11 409 2946'
    : 'Call +966 11 409 2946';

$whatsAppLabel = $languageCode === 'ar'
    ? 'تواصل عبر واتساب على +966 58 344 0399'
    : 'WhatsApp +966 58 344 0399';

$englishUrl = websiteLanguageUrl('en');
$arabicUrl = websiteLanguageUrl('ar');
?>
<!DOCTYPE html>
<html
    lang="<?= websiteEscape($languageCode) ?>"
    dir="<?= websiteEscape($pageDirection) ?>"
>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= websiteEscape($fullTitle) ?></title>

    <meta
        name="description"
        content="<?= websiteEscape($pageDescription) ?>"
    >

    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#1E2557">

    <link
        rel="canonical"
        href="<?= websiteEscape($site['url']) ?>"
    >

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= websiteEscape($fullTitle) ?>">
    <meta
        property="og:description"
        content="<?= websiteEscape($pageDescription) ?>"
    >
    <meta property="og:url" content="<?= websiteEscape($site['url']) ?>">
    <meta
        property="og:site_name"
        content="<?= websiteEscape($site['name']) ?>"
    >

    <link rel="stylesheet" href="/assets/css/app.css?v=1.1.0">

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Hidayath Deccan Company",
        "url": "https://hidayathdeccan.com",
        "email": "info@hidayathdeccan.com",
        "telephone": "+966114092946",
        "areaServed": "Saudi Arabia",
        "description": "Trading, manufacturing, contracting, supplies, business services and technology solutions."
    }
    </script>
</head>

<body>
<a class="skip-link" href="#main-content">
    <?= websiteEscape($skipLabel) ?>
</a>

<header class="site-header" id="site-header">
    <div class="header-container header-inner">
        <a
            class="brand"
            href="<?= websiteEscape(
                $languageCode === 'ar' ? '/?lang=ar' : '/'
            ) ?>"
            aria-label="<?= websiteEscape($site['name']) ?>"
        >
            <img
                class="brand-logo-image"
                src="/assets/images/branding/hdc-logo.png"
                alt="Hidayath Deccan Company"
                width="260"
                height="58"
            >
        </a>

        <button
            class="navigation-toggle"
            type="button"
            aria-expanded="false"
            aria-controls="primary-navigation"
            aria-label="<?= websiteEscape($openNavigationLabel) ?>"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav
            class="primary-navigation"
            id="primary-navigation"
            aria-label="<?= websiteEscape($navigationLabel) ?>"
            data-language="<?= websiteEscape($languageCode) ?>"
        >
            <div class="navigation-links">
                <?= websiteRenderPrimaryMenu(
                    $primaryMenu,
                    $currentPage,
                    $languageCode
                ) ?>
            </div>

            <div class="header-actions">
                <a
                    class="header-icon-link"
                    href="tel:+966114092946"
                    aria-label="<?= websiteEscape($telephoneLabel) ?>"
                >
                    <svg aria-hidden="true" viewBox="0 0 24 24">
                        <path d="M7.2 3.5 4.7 5.1c-.7.5-.9 1.4-.5 2.2 2.8 5.6 6.1 8.9 11.7 11.7.8.4 1.7.2 2.2-.5l1.6-2.5c.4-.7.3-1.5-.3-2l-2.8-2.1c-.6-.4-1.3-.4-1.9 0l-1.3.9a14.7 14.7 0 0 1-2.2-1.8 14.7 14.7 0 0 1-1.8-2.2l.9-1.3c.4-.6.4-1.3 0-1.9L9.2 3.8c-.5-.6-1.3-.7-2-.3Z"></path>
                    </svg>
                </a>

                <a
                    class="header-icon-link"
                    href="https://wa.me/966583440399"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="<?= websiteEscape($whatsAppLabel) ?>"
                >
                    <svg aria-hidden="true" viewBox="0 0 24 24">
                        <path d="M20.5 11.7a8.5 8.5 0 0 1-12.6 7.4L3.5 20.5l1.4-4.3a8.5 8.5 0 1 1 15.6-4.5Z"></path>
                        <path d="M8.5 7.9c.3-.3.6-.3.9-.1l1.1 1.7c.2.3.1.6-.1.8l-.7.7c.7 1.5 1.8 2.6 3.3 3.3l.7-.7c.2-.2.5-.3.8-.1l1.7 1.1c.3.2.3.6.1.9-.5.8-1.3 1.2-2.2 1.1-3.5-.5-6.2-3.2-6.7-6.7-.1-.8.3-1.6 1.1-2Z"></path>
                    </svg>
                </a>

                <a
                    class="button button-quote header-quote"
                    href="/contact#request-quote"
                >
                    <?= websiteEscape($requestQuoteLabel) ?>
                </a>

                <div
                    class="language-control"
                    aria-label="Language selection"
                >
                    <a
                        href="<?= websiteEscape($englishUrl) ?>"
                        lang="en"
                        <?= $languageCode === 'en'
                            ? 'aria-current="page"'
                            : '' ?>
                    >
                        EN
                    </a>

                    <span aria-hidden="true">|</span>

                    <a
                        href="<?= websiteEscape($arabicUrl) ?>"
                        lang="ar"
                        dir="rtl"
                        <?= $languageCode === 'ar'
                            ? 'aria-current="page"'
                            : '' ?>
                    >
                        العربية
                    </a>
                </div>
            </div>
        </nav>
    </div>
</header>