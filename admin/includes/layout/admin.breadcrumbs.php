<?php

declare(strict_types=1);

function adminRenderBreadcrumbs(
    array $items,
    string $label,
    string $language
): void
{
    if ($items === []) {
        return;
    }
    ?>
    <nav class="breadcrumbs" aria-label="<?= adminEscape($label) ?>">
        <ol>
            <?php foreach ($items as $index => $item): ?>
                <?php
                $isLast = $index === array_key_last($items);
                $itemLabel = is_string($item['label'] ?? null)
                    ? $item['label']
                    : '';
                $itemUrl = isset($item['url'])
                    ? adminShellSafePath($item['url'])
                    : null;
                ?>
                <li>
                    <?php if (!$isLast && $itemUrl !== null): ?>
                        <a href="<?= adminEscape(adminShellLanguageUrl($language, $itemUrl)) ?>"><?= adminEscape($itemLabel) ?></a>
                    <?php else: ?>
                        <span <?= $isLast ? 'aria-current="page"' : '' ?>><?= adminEscape($itemLabel) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </nav>
    <?php
}
