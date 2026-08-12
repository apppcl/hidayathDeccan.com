<?php

declare(strict_types=1);

function adminNavigationDefinition(array $text): array
{
    return [
        [
            'key' => 'dashboard',
            'label' => $text['nav_dashboard'],
            'icon' => 'dashboard',
            'items' => [
                ['key' => 'dashboard', 'label' => $text['dashboard'], 'href' => '/admin/dashboard/', 'permission' => 'dashboard.view'],
            ],
        ],
        [
            'key' => 'website',
            'label' => $text['nav_website'],
            'icon' => 'website',
            'items' => [
                ['key' => 'home', 'label' => $text['home'], 'href' => '/admin/home/', 'permission' => 'website.view'],
                ['key' => 'about', 'label' => $text['about'], 'permission' => 'website.view'],
                ['key' => 'businesses', 'label' => $text['businesses'], 'permission' => 'website.view'],
                ['key' => 'solutions', 'label' => $text['solutions'], 'permission' => 'website.view'],
                ['key' => 'projects', 'label' => $text['projects'], 'permission' => 'website.view'],
                ['key' => 'careers', 'label' => $text['careers'], 'permission' => 'website.view'],
                ['key' => 'contact', 'label' => $text['contact'], 'permission' => 'website.view'],
            ],
        ],
        [
            'key' => 'content',
            'label' => $text['nav_content'],
            'icon' => 'content',
            'items' => [
                ['key' => 'pages', 'label' => $text['pages'], 'permission' => 'website.view'],
                ['key' => 'menus', 'label' => $text['menus'], 'permission' => 'menus.view'],
                ['key' => 'news', 'label' => $text['news'], 'permission' => 'website.view'],
                ['key' => 'media', 'label' => $text['media'], 'permission' => 'media.view'],
            ],
        ],
        [
            'key' => 'employees',
            'label' => $text['nav_employees'],
            'icon' => 'employees',
            'items' => [
                ['key' => 'employees', 'label' => $text['employees'], 'href' => '/admin/employees/', 'permission' => 'employees.view'],
                ['key' => 'employee_cards', 'label' => $text['employee_cards'], 'permission' => 'employees.view'],
                ['key' => 'departments', 'label' => $text['departments'], 'permission' => 'employees.view'],
                ['key' => 'designations', 'label' => $text['designations'], 'permission' => 'employees.view'],
                ['key' => 'qr_codes', 'label' => $text['qr_codes'], 'permission' => 'employees.view'],
                ['key' => 'employee_analytics', 'label' => $text['analytics'], 'permission' => 'analytics.view'],
            ],
        ],
        [
            'key' => 'crm',
            'label' => $text['nav_crm'],
            'icon' => 'crm',
            'items' => [
                ['key' => 'leads', 'label' => $text['leads'], 'permission' => 'leads.view'],
                ['key' => 'quote_requests', 'label' => $text['quote_requests'], 'permission' => 'leads.view'],
                ['key' => 'messages', 'label' => $text['messages'], 'permission' => 'leads.view'],
            ],
        ],
        [
            'key' => 'hr',
            'label' => $text['nav_hr'],
            'icon' => 'hr',
            'items' => [
                ['key' => 'jobs', 'label' => $text['jobs'], 'permission' => 'careers.view'],
                ['key' => 'applications', 'label' => $text['applications'], 'permission' => 'careers.view'],
            ],
        ],
        [
            'key' => 'reports',
            'label' => $text['nav_reports'],
            'icon' => 'reports',
            'items' => [
                ['key' => 'visitors', 'label' => $text['visitors'], 'permission' => 'analytics.view'],
                ['key' => 'reports', 'label' => $text['reports'], 'permission' => 'analytics.view'],
            ],
        ],
        [
            'key' => 'settings',
            'label' => $text['nav_settings'],
            'icon' => 'settings',
            'items' => [
                ['key' => 'users', 'label' => $text['users'], 'permission' => 'users.view', 'security' => true],
                ['key' => 'roles', 'label' => $text['roles'], 'permission' => 'users.view', 'security' => true],
                ['key' => 'smtp', 'label' => $text['smtp'], 'permission' => 'settings.view'],
                ['key' => 'branding', 'label' => $text['branding'], 'permission' => 'settings.view'],
                ['key' => 'system', 'label' => $text['system'], 'permission' => 'system.view'],
            ],
        ],
    ];
}

function adminVisibleNavigationGroups(PDO $pdo, array $text): array
{
    $visibleGroups = [];

    foreach (adminNavigationDefinition($text) as $group) {
        $visibleItems = [];

        foreach ($group['items'] as $item) {
            if (adminHasPermission($pdo, $item['permission'])) {
                $visibleItems[] = $item;
            }
        }

        if ($visibleItems !== []) {
            $group['items'] = $visibleItems;
            $visibleGroups[] = $group;
        }
    }

    return $visibleGroups;
}

function adminRenderSidebar(
    PDO $pdo,
    array $text,
    string $activeRoute,
    string $language
): void {
    $groups = adminVisibleNavigationGroups($pdo, $text);
    ?>
    <aside class="admin-sidebar" id="admin-sidebar" aria-label="<?= adminEscape($text['primary_navigation']) ?>">
        <div class="sidebar-brand">
            <a class="sidebar-brand__link" href="<?= adminEscape(adminShellLanguageUrl($language, '/admin/dashboard/')) ?>">
                <img src="/assets/images/branding/hdc-logo.png" width="158" height="52" alt="<?= adminEscape($text['brand_alt']) ?>">
                <span class="sidebar-brand__text"><?= adminEscape($text['portal_label']) ?></span>
            </a>
            <a class="sidebar-mobile-close" href="#admin-main" data-sidebar-close aria-label="<?= adminEscape($text['close_navigation']) ?>">
                <?= adminIcon('close') ?>
            </a>
        </div>

        <nav class="sidebar-nav">
            <?php foreach ($groups as $group): ?>
                <?php
                $groupId = 'nav-group-' . $group['key'];
                $groupIsCurrent = false;
                foreach ($group['items'] as $groupItem) {
                    if ($groupItem['key'] === $activeRoute) {
                        $groupIsCurrent = true;
                        break;
                    }
                }
                ?>
                <section class="nav-group<?= $groupIsCurrent ? ' is-current' : '' ?>" data-nav-group="<?= adminEscape($group['key']) ?>">
                    <button
                        class="nav-group__toggle"
                        type="button"
                        aria-expanded="true"
                        aria-controls="<?= adminEscape($groupId) ?>"
                        aria-label="<?= adminEscape($group['label']) ?>"
                        data-tooltip="<?= adminEscape($group['label']) ?>"
                        data-nav-group-toggle
                    >
                        <span class="nav-group__identity">
                            <?= adminIcon($group['icon']) ?>
                            <span class="nav-group__label"><?= adminEscape($group['label']) ?></span>
                        </span>
                        <?= adminIcon('chevron', 'icon nav-group__chevron') ?>
                    </button>
                    <ul class="nav-group__list" id="<?= adminEscape($groupId) ?>" data-nav-group-list>
                        <?php foreach ($group['items'] as $item): ?>
                            <?php $isActive = $item['key'] === $activeRoute; ?>
                            <li>
                                <?php if (isset($item['href'])): ?>
                                    <a class="nav-link<?= $isActive ? ' is-active' : '' ?>" href="<?= adminEscape(adminShellLanguageUrl($language, $item['href'])) ?>" data-tooltip="<?= adminEscape($item['label']) ?>" <?= $isActive ? 'aria-current="page"' : '' ?>>
                                        <span class="nav-link__marker" aria-hidden="true"></span>
                                        <span class="nav-link__label"><?= adminEscape($item['label']) ?></span>
                                    </a>
                                <?php else: ?>
                                    <span class="nav-link is-disabled" aria-disabled="true">
                                        <span class="nav-link__marker" aria-hidden="true"></span>
                                        <span class="nav-link__label"><?= adminEscape($item['label']) ?></span>
                                        <span class="visually-hidden">â€” <?= adminEscape($text['coming_later']) ?></span>
                                    </span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-footer">
            <?= adminIcon('shield') ?>
            <span><?= adminEscape($text['secure_workspace']) ?></span>
        </div>
    </aside>
    <a class="sidebar-overlay" href="#admin-main" data-sidebar-overlay aria-label="<?= adminEscape($text['close_navigation']) ?>"></a>
    <?php
}
