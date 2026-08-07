<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout/admin.layout.php';

adminSendShellSecurityHeaders();

$administrator = adminRequirePermission(
    $adminDatabase,
    'dashboard.view'
);
$shell = adminCreateShellContext($adminDatabase, $administrator);
$text = $shell['text'];
$lastLogin = trim((string)($administrator['last_login_at'] ?? ''));
$roleSummary = $shell['role_names'] !== []
    ? implode(' · ', $shell['role_names'])
    : $text['no_active_roles'];
$preferredLanguage = ($administrator['preferred_language'] ?? 'en') === 'ar'
    ? $text['arabic']
    : $text['english'];
$accountStatus = ($administrator['status'] ?? '') === 'ACTIVE'
    ? $text['account_active']
    : trim((string)($administrator['status'] ?? $text['not_available']));
$sessionExpiryTimestamp = adminShellSessionExpiryTimestamp();
$sessionExpiry = $sessionExpiryTimestamp !== null
    ? date('Y-m-d H:i', $sessionExpiryTimestamp)
    : $text['not_available'];
$currentDate = date('Y-m-d');
$currentTime = date('H:i T');

if ($lastLogin !== '') {
    $lastLoginTimestamp = strtotime($lastLogin);
    $lastLogin = $lastLoginTimestamp !== false
        ? date('Y-m-d H:i', $lastLoginTimestamp)
        : $text['not_available'];
} else {
    $lastLogin = $text['not_available'];
}

$page = [
    'title' => $text['dashboard'],
    'active_route' => 'dashboard',
    'breadcrumbs' => [
        [
            'label' => $text['dashboard'],
            'url' => '/admin/dashboard/',
        ],
    ],
];

adminRenderPageStart($adminDatabase, $shell, $page);
?>
<section class="dashboard-hero" aria-labelledby="welcome-heading">
    <div class="dashboard-hero__main">
        <p class="dashboard-hero__eyebrow">
            <?= adminIcon('sparkles') ?>
            <span><?= adminEscape($text['hero_kicker']) ?></span>
        </p>
        <h2 id="welcome-heading"><?= adminEscape(sprintf($text['welcome'], $shell['user_name'])) ?></h2>
        <p class="dashboard-hero__intro"><?= adminEscape($text['welcome_intro']) ?></p>

        <dl class="dashboard-hero__meta">
            <div>
                <dt><?= adminEscape($text['role_summary']) ?></dt>
                <dd><?= adminEscape($roleSummary) ?></dd>
            </div>
            <div>
                <dt><?= adminEscape($text['preferred_language']) ?></dt>
                <dd><?= adminEscape($preferredLanguage) ?></dd>
            </div>
            <div>
                <dt><?= adminEscape($text['current_date']) ?></dt>
                <dd><?= adminEscape($currentDate) ?></dd>
            </div>
            <div>
                <dt><?= adminEscape($text['current_time']) ?></dt>
                <dd><?= adminEscape($currentTime) ?></dd>
            </div>
        </dl>

        <div class="dashboard-hero__status">
            <?php adminRenderStatus($text['authenticated'], 'success'); ?>
        </div>
    </div>

    <aside class="dashboard-hero__actions" aria-label="<?= adminEscape($text['quick_actions']) ?>">
        <span class="dashboard-hero__actions-icon"><?= adminIcon('website') ?></span>
        <div>
            <strong><?= adminEscape($text['quick_actions']) ?></strong>
            <p><?= adminEscape($text['view_public_website']) ?></p>
        </div>
        <?php
        adminRenderButton([
            'label' => $text['view_public_website'],
            'href' => '/',
            'variant' => 'secondary',
            'icon' => 'external',
        ]);
        ?>
    </aside>
</section>

<section class="foundation-status" aria-labelledby="foundation-heading">
    <span class="foundation-status__icon"><?= adminIcon('check') ?></span>
    <div>
        <h3 id="foundation-heading"><?= adminEscape($text['foundation_ready']) ?></h3>
        <p><?= adminEscape($text['foundation_description']) ?></p>
    </div>
</section>

<section class="overview-section" aria-labelledby="overview-heading">
    <header class="section-heading">
        <p class="section-heading__eyebrow"><?= adminEscape($text['dashboard_overview']) ?></p>
        <h3 id="overview-heading"><?= adminEscape($text['account_information']) ?></h3>
        <p><?= adminEscape($text['dashboard_overview_intro']) ?></p>
    </header>

    <div class="admin-stat-grid">
        <?php
        adminRenderStatCard([
            'label' => $text['authentication_status'],
            'value' => $text['authenticated'],
            'icon' => 'shield',
            'variant' => 'green',
        ]);
        adminRenderStatCard([
            'label' => $text['active_roles'],
            'value' => $roleSummary,
            'icon' => 'user',
        ]);
        adminRenderStatCard([
            'label' => $text['permission_count'],
            'value' => count($shell['permissions']),
            'icon' => 'key',
        ]);
        adminRenderStatCard([
            'label' => $text['last_login'],
            'value' => $lastLogin,
            'icon' => 'clock',
            'variant' => 'neutral',
        ]);
        adminRenderStatCard([
            'label' => $text['preferred_language'],
            'value' => $preferredLanguage,
            'icon' => 'language',
            'variant' => 'neutral',
        ]);
        adminRenderStatCard([
            'label' => $text['account_status'],
            'value' => $accountStatus,
            'icon' => 'check',
            'variant' => 'green',
        ]);
        adminRenderStatCard([
            'label' => $text['session_expiry'],
            'value' => $sessionExpiry,
            'detail' => $text['session_expiry_detail'],
            'icon' => 'clock',
            'variant' => 'neutral',
        ]);
        ?>
    </div>
</section>
<?php adminRenderPageEnd($shell); ?>
