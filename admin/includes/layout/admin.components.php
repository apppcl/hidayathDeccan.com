<?php

declare(strict_types=1);

function adminComponentVariant(
    mixed $variant,
    array $allowed,
    string $fallback
): string {
    return is_string($variant) && in_array($variant, $allowed, true)
        ? $variant
        : $fallback;
}

function adminComponentSafeHref(mixed $href, string $fallback = '#'): string
{
    return adminSafeInternalPath(
        is_string($href) ? $href : null,
        $fallback
    );
}

function adminComponentText(string $key, mixed $language): string
{
    $translations = [
        'en' => [
            'pagination' => 'Pagination',
            'close' => 'Close',
            'previous' => 'Previous',
            'next' => 'Next',
        ],
        'ar' => [
            'pagination' => 'ترقيم الصفحات',
            'close' => 'إغلاق',
            'previous' => 'السابق',
            'next' => 'التالي',
        ],
    ];
    $resolvedLanguage = is_string($language) && $language === 'ar'
        ? 'ar'
        : 'en';

    return $translations[$resolvedLanguage][$key] ?? '';
}

function adminRenderButton(array $options): void
{
    $label = is_string($options['label'] ?? null) ? $options['label'] : '';
    $variant = adminComponentVariant(
        $options['variant'] ?? null,
        ['primary', 'secondary', 'ghost', 'danger'],
        'primary'
    );
    $icon = is_string($options['icon'] ?? null) ? $options['icon'] : null;
    $disabled = (bool)($options['disabled'] ?? false);
    $accessibleLabel = is_string($options['accessible_label'] ?? null)
        ? $options['accessible_label']
        : $label;
    $class = 'admin-button admin-button--' . $variant;

    if ($disabled) {
        $class .= ' is-disabled';
    }

    if (isset($options['href'])) {
        $href = $disabled
            ? null
            : adminComponentSafeHref($options['href']);

        if ($href === null) {
            ?>
            <span class="<?= adminEscape($class) ?>" aria-disabled="true">
                <?php if ($icon !== null): ?><?= adminIcon($icon) ?><?php endif; ?>
                <span><?= adminEscape($label) ?></span>
            </span>
            <?php
            return;
        }
        ?>
        <a class="<?= adminEscape($class) ?>" href="<?= adminEscape($href) ?>" aria-label="<?= adminEscape($accessibleLabel) ?>">
            <?php if ($icon !== null): ?><?= adminIcon($icon) ?><?php endif; ?>
            <span><?= adminEscape($label) ?></span>
        </a>
        <?php
        return;
    }

    $type = adminComponentVariant(
        $options['type'] ?? null,
        ['button', 'submit', 'reset'],
        'button'
    );
    ?>
    <button class="<?= adminEscape($class) ?>" type="<?= adminEscape($type) ?>" aria-label="<?= adminEscape($accessibleLabel) ?>" <?= $disabled ? 'disabled' : '' ?>>
        <?php if ($icon !== null): ?><?= adminIcon($icon) ?><?php endif; ?>
        <span><?= adminEscape($label) ?></span>
    </button>
    <?php
}

function adminRenderBadge(string $label, string $variant = 'neutral'): void
{
    $variant = adminComponentVariant(
        $variant,
        ['neutral', 'navy', 'green', 'warning', 'danger'],
        'neutral'
    );
    ?>
    <span class="admin-badge admin-badge--<?= adminEscape($variant) ?>"><?= adminEscape($label) ?></span>
    <?php
}

function adminRenderStatus(
    string $label,
    string $variant = 'neutral',
    ?string $accessibleLabel = null
): void {
    $variant = adminComponentVariant(
        $variant,
        ['neutral', 'success', 'warning', 'danger'],
        'neutral'
    );
    ?>
    <span class="admin-status admin-status--<?= adminEscape($variant) ?>" aria-label="<?= adminEscape($accessibleLabel ?? $label) ?>">
        <span class="admin-status__dot" aria-hidden="true"></span>
        <span><?= adminEscape($label) ?></span>
    </span>
    <?php
}

function adminRenderCardStart(array $options = []): void
{
    $variant = adminComponentVariant(
        $options['variant'] ?? null,
        ['default', 'subtle', 'success'],
        'default'
    );
    $title = is_string($options['title'] ?? null) ? $options['title'] : '';
    $description = is_string($options['description'] ?? null)
        ? $options['description']
        : '';
    ?>
    <section class="admin-card admin-card--<?= adminEscape($variant) ?>">
        <?php if ($title !== '' || $description !== ''): ?>
            <header class="admin-card__header">
                <?php if ($title !== ''): ?><h2><?= adminEscape($title) ?></h2><?php endif; ?>
                <?php if ($description !== ''): ?><p><?= adminEscape($description) ?></p><?php endif; ?>
            </header>
        <?php endif; ?>
        <div class="admin-card__body">
    <?php
}

function adminRenderCardEnd(): void
{
    ?>
        </div>
    </section>
    <?php
}

function adminRenderEmptyState(array $options): void
{
    $title = is_string($options['title'] ?? null) ? $options['title'] : '';
    $description = is_string($options['description'] ?? null)
        ? $options['description']
        : '';
    $icon = is_string($options['icon'] ?? null) ? $options['icon'] : 'content';
    ?>
    <section class="admin-empty-state">
        <span class="admin-empty-state__icon"><?= adminIcon($icon) ?></span>
        <h2><?= adminEscape($title) ?></h2>
        <?php if ($description !== ''): ?><p><?= adminEscape($description) ?></p><?php endif; ?>
        <?php if (is_array($options['action'] ?? null)): ?>
            <div class="admin-empty-state__action"><?php adminRenderButton($options['action']); ?></div>
        <?php endif; ?>
    </section>
    <?php
}

function adminRenderToolbar(array $options): void
{
    $title = is_string($options['title'] ?? null) ? $options['title'] : '';
    $description = is_string($options['description'] ?? null)
        ? $options['description']
        : '';
    $actions = is_array($options['actions'] ?? null) ? $options['actions'] : [];
    ?>
    <div class="admin-toolbar">
        <div class="admin-toolbar__heading">
            <?php if ($title !== ''): ?><h2><?= adminEscape($title) ?></h2><?php endif; ?>
            <?php if ($description !== ''): ?><p><?= adminEscape($description) ?></p><?php endif; ?>
        </div>
        <?php if ($actions !== []): ?>
            <div class="admin-toolbar__actions">
                <?php foreach ($actions as $action): ?>
                    <?php if (is_array($action)) adminRenderButton($action); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

function adminRenderStatCard(array $options): void
{
    $label = is_string($options['label'] ?? null) ? $options['label'] : '';
    $value = is_scalar($options['value'] ?? null)
        ? (string)$options['value']
        : '';
    $detail = is_string($options['detail'] ?? null) ? $options['detail'] : '';
    $icon = is_string($options['icon'] ?? null) ? $options['icon'] : 'content';
    $variant = adminComponentVariant(
        $options['variant'] ?? null,
        ['navy', 'green', 'neutral'],
        'navy'
    );
    ?>
    <article class="admin-stat-card admin-stat-card--<?= adminEscape($variant) ?>">
        <div class="admin-stat-card__topline">
            <span class="admin-stat-card__icon"><?= adminIcon($icon) ?></span>
            <span class="admin-stat-card__label"><?= adminEscape($label) ?></span>
        </div>
        <p class="admin-stat-card__value"><?= adminEscape($value) ?></p>
        <?php if ($detail !== ''): ?><p class="admin-stat-card__detail"><?= adminEscape($detail) ?></p><?php endif; ?>
    </article>
    <?php
}

function adminRenderTableStart(array $headers, array $options = []): void
{
    $caption = is_string($options['caption'] ?? null)
        ? $options['caption']
        : '';
    ?>
    <div class="admin-table-wrapper">
        <table class="admin-table">
            <?php if ($caption !== ''): ?><caption><?= adminEscape($caption) ?></caption><?php endif; ?>
            <thead>
                <tr>
                    <?php foreach ($headers as $header): ?>
                        <th scope="col"><?= adminEscape(is_scalar($header) ? (string)$header : '') ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
    <?php
}

function adminRenderTableEnd(): void
{
    ?>
            </tbody>
        </table>
    </div>
    <?php
}

function adminRenderPagination(array $options): void
{
    $current = max(1, (int)($options['current'] ?? 1));
    $total = max(1, (int)($options['total'] ?? 1));
    $baseUrl = adminComponentSafeHref(
        $options['base_url'] ?? '/admin/dashboard/',
        '/admin/dashboard/'
    );
    $label = is_string($options['label'] ?? null)
        ? $options['label']
        : adminComponentText('pagination', $options['language'] ?? null);
    $previousLabel = is_string($options['previous_label'] ?? null)
        ? $options['previous_label']
        : adminComponentText('previous', $options['language'] ?? null);
    $nextLabel = is_string($options['next_label'] ?? null)
        ? $options['next_label']
        : adminComponentText('next', $options['language'] ?? null);
    $summary = is_string($options['summary'] ?? null)
        ? $options['summary']
        : '';
    $visiblePages = [1, $total];

    for ($page = max(1, $current - 2); $page <= min($total, $current + 2); $page++) {
        $visiblePages[] = $page;
    }

    $visiblePages = array_values(array_unique($visiblePages));
    sort($visiblePages, SORT_NUMERIC);
    $pageUrl = static function (int $page) use ($baseUrl): string {
        $separator = str_contains($baseUrl, '?') ? '&' : '?';

        return $baseUrl . $separator . http_build_query(
            ['page' => $page],
            '',
            '&',
            PHP_QUERY_RFC3986
        );
    };
    ?>
    <div class="admin-pagination-wrap">
        <?php if ($summary !== ''): ?>
            <p class="admin-pagination-summary" aria-live="polite"><?= adminEscape($summary) ?></p>
        <?php endif; ?>
        <?php if ($total > 1): ?>
            <nav class="admin-pagination" aria-label="<?= adminEscape($label) ?>">
                <ol>
                    <li>
                        <?php if ($current > 1): ?>
                            <a class="admin-pagination__direction" href="<?= adminEscape($pageUrl($current - 1)) ?>"><?= adminEscape($previousLabel) ?></a>
                        <?php else: ?>
                            <span class="admin-pagination__direction is-disabled" aria-disabled="true"><?= adminEscape($previousLabel) ?></span>
                        <?php endif; ?>
                    </li>
                    <?php $previousPage = null; ?>
                    <?php foreach ($visiblePages as $page): ?>
                        <?php if ($previousPage !== null && $page > $previousPage + 1): ?>
                            <li><span class="admin-pagination__ellipsis" aria-hidden="true">…</span></li>
                        <?php endif; ?>
                        <li><a href="<?= adminEscape($pageUrl($page)) ?>" <?= $page === $current ? 'aria-current="page"' : '' ?>><?= adminEscape((string)$page) ?></a></li>
                        <?php $previousPage = $page; ?>
                    <?php endforeach; ?>
                    <li>
                        <?php if ($current < $total): ?>
                            <a class="admin-pagination__direction" href="<?= adminEscape($pageUrl($current + 1)) ?>"><?= adminEscape($nextLabel) ?></a>
                        <?php else: ?>
                            <span class="admin-pagination__direction is-disabled" aria-disabled="true"><?= adminEscape($nextLabel) ?></span>
                        <?php endif; ?>
                    </li>
                </ol>
            </nav>
        <?php endif; ?>
    </div>
    <?php
}

function adminRenderModalShell(array $options, callable $content): void
{
    $id = is_string($options['id'] ?? null) &&
        preg_match('/^[a-zA-Z][a-zA-Z0-9_-]*$/', $options['id']) === 1
        ? $options['id']
        : 'admin-modal';
    $title = is_string($options['title'] ?? null) ? $options['title'] : '';
    $closeLabel = is_string($options['close_label'] ?? null)
        ? $options['close_label']
        : adminComponentText('close', $options['language'] ?? null);
    ?>
    <div class="admin-modal" id="<?= adminEscape($id) ?>" hidden>
        <section class="admin-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="<?= adminEscape($id) ?>-title">
            <header class="admin-modal__header">
                <h2 id="<?= adminEscape($id) ?>-title"><?= adminEscape($title) ?></h2>
                <button class="admin-icon-button" type="button" aria-label="<?= adminEscape($closeLabel) ?>">
                    <?= adminIcon('close') ?>
                </button>
            </header>
            <div class="admin-modal__body"><?php $content(); ?></div>
        </section>
    </div>
    <?php
}
