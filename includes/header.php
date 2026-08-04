<?php

declare(strict_types=1);

$site = require __DIR__ . '/../config/site.php';

$pageTitle = $pageTitle ?? 'Complete IT Solutions';
$pageDescription = $pageDescription
    ?? 'Professional ERP, software, cloud, infrastructure, hardware and managed IT solutions for modern businesses.';
$currentPage = $currentPage ?? 'home';

$fullTitle = $pageTitle === $site['name']
    ? $site['name']
    : $pageTitle . ' | ' . $site['name'];
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($fullTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <meta
        name="description"
        content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>"
    >

    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#081a36">

    <link rel="canonical" href="<?= htmlspecialchars($site['url'], ENT_QUOTES, 'UTF-8') ?>">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($fullTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($site['url'], ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:site_name" content="<?= htmlspecialchars($site['name'], ENT_QUOTES, 'UTF-8') ?>">

    <link rel="stylesheet" href="/assets/css/app.css?v=1.0.0">

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Hidayath Deccan",
        "url": "https://hidayathdeccan.com",
        "email": "info@hidayathdeccan.com",
        "areaServed": "Saudi Arabia",
        "description": "ERP, software, cloud, hardware, infrastructure and managed IT solutions."
    }
    </script>
</head>

<body>
<a class="skip-link" href="#main-content">Skip to content</a>

<header class="site-header" id="site-header">
    <div class="container header-inner">
        <a class="brand" href="/" aria-label="Hidayath Deccan home">
            <span class="brand-mark" aria-hidden="true">HD</span>

            <span class="brand-copy">
                <strong>Hidayath Deccan</strong>
                <small>Complete IT Solutions</small>
            </span>
        </a>

        <button
            class="navigation-toggle"
            type="button"
            aria-expanded="false"
            aria-controls="primary-navigation"
            aria-label="Open navigation"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav
            class="primary-navigation"
            id="primary-navigation"
            aria-label="Primary navigation"
        >
            <a href="#home">Home</a>
            <a href="#solutions">Solutions</a>
            <a href="#platforms">Platforms</a>
            <a href="#approach">Our Approach</a>
            <a href="#contact" class="navigation-cta">Contact Us</a>
        </nav>
    </div>
</header>