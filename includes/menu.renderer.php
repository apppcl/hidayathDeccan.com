<?php

declare(strict_types=1);

function websiteEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function websiteMenuUrl(array $item): ?string
{
    $linkType = strtoupper((string) ($item['link_type'] ?? 'NONE'));
    $url = trim((string) ($item['url'] ?? ''));

    if ($linkType === 'NONE' || $url === '') {
        return null;
    }

    if ($linkType === 'EXTERNAL') {
        $validatedUrl = filter_var($url, FILTER_VALIDATE_URL);

        if (
            !is_string($validatedUrl)
            || !preg_match('#^https?://#i', $validatedUrl)
        ) {
            return null;
        }

        return $validatedUrl;
    }

    if ($linkType === 'ANCHOR') {
        if (
            str_starts_with($url, '#')
            || preg_match('#^/[A-Za-z0-9/_\-.]*#[A-Za-z0-9_\-:.]+$#', $url)
        ) {
            return $url;
        }

        return null;
    }

    if (
        $linkType === 'INTERNAL'
        && preg_match('#^/[A-Za-z0-9/_\-.]*(?:\?[A-Za-z0-9_%&=+\-.]*)?(?:#[A-Za-z0-9_\-:.]+)?$#', $url)
    ) {
        return $url;
    }

    return null;
}

function websiteMenuLocalizedUrl(
    string $url,
    string $languageCode
): string {
    if (
        $languageCode === 'en'
        || !str_starts_with($url, '/')
        || str_contains($url, 'lang=')
    ) {
        return $url;
    }

    $fragment = '';
    $fragmentPosition = strpos($url, '#');

    if ($fragmentPosition !== false) {
        $fragment = substr($url, $fragmentPosition);
        $url = substr($url, 0, $fragmentPosition);
    }

    $separator = str_contains($url, '?') ? '&' : '?';

    return $url
        . $separator
        . 'lang='
        . rawurlencode($languageCode)
        . $fragment;
}

function websiteMenuVisibilityClass(array $item): string
{
    $desktop = !empty($item['show_in_header']);
    $mobile = !empty($item['show_in_mobile']);

    if ($desktop && !$mobile) {
        return ' menu-desktop-only';
    }

    if (!$desktop && $mobile) {
        return ' menu-mobile-only';
    }

    if (!$desktop && !$mobile) {
        return ' menu-hidden';
    }

    return '';
}

/**
 * @param array<int, array<string, mixed>> $items
 */
function websiteRenderPrimaryMenu(
    array $items,
    string $currentPage,
    string $languageCode
): string {
    return websiteRenderMenuLevel(
        $items,
        $currentPage,
        $languageCode,
        1
    );
}

/**
 * @param array<int, array<string, mixed>> $items
 */
function websiteRenderMenuLevel(
    array $items,
    string $currentPage,
    string $languageCode,
    int $depth
): string {
    if ($items === [] || $depth > 4) {
        return '';
    }

    $listClass = $depth === 1
        ? 'navigation-menu'
        : 'navigation-submenu navigation-submenu-level-' . $depth;

    $html = '<ul class="' . websiteEscape($listClass) . '">';

    foreach ($items as $item) {
        $children = is_array($item['children'] ?? null)
            ? $item['children']
            : [];

        $hasChildren = $children !== [] && $depth < 4;
        $itemKey = (string) ($item['item_key'] ?? '');
        $label = (string) ($item['label'] ?? $itemKey);
        $ariaLabel = (string) ($item['aria_label'] ?? $label);
        $routeKey = (string) ($item['route_key'] ?? '');
        $target = ($item['target'] ?? '_self') === '_blank'
            ? '_blank'
            : '_self';

        $behavior = strtoupper(
            (string) ($item['menu_behavior'] ?? 'LINK')
        );

        $itemClasses = [
            'navigation-item',
            'navigation-item-depth-' . $depth,
            'menu-behavior-' . strtolower($behavior),
        ];

        if ($hasChildren) {
            $itemClasses[] = 'has-children';
        }

        if ($routeKey !== '' && $routeKey === $currentPage) {
            $itemClasses[] = 'is-current';
        }

        $visibilityClass = trim(websiteMenuVisibilityClass($item));

        if ($visibilityClass !== '') {
            $itemClasses[] = $visibilityClass;
        }

        $html .= '<li class="' .
            websiteEscape(implode(' ', $itemClasses)) .
            '" data-menu-depth="' .
            $depth .
            '">';

        $url = websiteMenuUrl($item);

        if ($url !== null) {
            $url = websiteMenuLocalizedUrl($url, $languageCode);
        }

        $linkAttributes = '';

        if ($target === '_blank') {
            $linkAttributes .= ' target="_blank" rel="noopener noreferrer"';
        }

        if ($routeKey !== '' && $routeKey === $currentPage) {
            $linkAttributes .= ' aria-current="page"';
        }

        if ($url !== null) {
            $html .= '<a class="navigation-link" href="' .
                websiteEscape($url) .
                '" aria-label="' .
                websiteEscape($ariaLabel) .
                '"' .
                $linkAttributes .
                '>';

            $html .= '<span>' . websiteEscape($label) . '</span>';

            if ($hasChildren) {
                $html .= websiteMenuChevron();
            }

            $html .= '</a>';
        } else {
            $html .= '<span class="navigation-link navigation-label" aria-label="' .
                websiteEscape($ariaLabel) .
                '">';

            $html .= '<span>' . websiteEscape($label) . '</span>';

            if ($hasChildren) {
                $html .= websiteMenuChevron();
            }

            $html .= '</span>';
        }

        if ($hasChildren) {
            $toggleLabel = $languageCode === 'ar'
                ? 'فتح قائمة ' . $label
                : 'Open ' . $label . ' menu';

            $html .= '<button class="submenu-toggle" type="button" ' .
                'aria-expanded="false" aria-label="' .
                websiteEscape($toggleLabel) .
                '">';

            $html .= websiteMenuChevron();
            $html .= '</button>';

            $html .= websiteRenderMenuLevel(
                $children,
                $currentPage,
                $languageCode,
                $depth + 1
            );
        }

        $html .= '</li>';
    }

    $html .= '</ul>';

    return $html;
}

function websiteMenuChevron(): string
{
    return <<<'HTML'
<svg class="menu-chevron" aria-hidden="true" viewBox="0 0 12 8">
    <path d="M1 1.5 6 6.5 11 1.5"></path>
</svg>
HTML;
}