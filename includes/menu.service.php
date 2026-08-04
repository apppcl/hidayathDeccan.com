<?php

declare(strict_types=1);

require_once __DIR__ . '/menu.repository.php';

function websiteLanguage(): string
{
    $requestedLanguage = $_GET['lang'] ?? 'en';

    if (!is_string($requestedLanguage)) {
        return 'en';
    }

    $requestedLanguage = strtolower(trim($requestedLanguage));

    return in_array($requestedLanguage, ['en', 'ar'], true)
        ? $requestedLanguage
        : 'en';
}

function websiteDirection(string $languageCode): string
{
    return $languageCode === 'ar' ? 'rtl' : 'ltr';
}

function websiteLanguageUrl(string $languageCode): string
{
    $languageCode = in_array($languageCode, ['en', 'ar'], true)
        ? $languageCode
        : 'en';

    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $parts = parse_url($requestUri);

    $path = isset($parts['path']) && is_string($parts['path'])
        ? $parts['path']
        : '/';

    $query = [];

    if (isset($parts['query']) && is_string($parts['query'])) {
        parse_str($parts['query'], $query);
    }

    $query['lang'] = $languageCode;

    $queryString = http_build_query(
        $query,
        '',
        '&',
        PHP_QUERY_RFC3986
    );

    return $path . ($queryString !== '' ? '?' . $queryString : '');
}

/**
 * @param array<int, array<string, mixed>> $rows
 *
 * @return array<int, array<string, mixed>>
 */
function websiteBuildMenuTree(array $rows, int $maximumDepth = 4): array
{
    $maximumDepth = max(1, min(4, $maximumDepth));

    $itemsById = [];
    $childrenByParent = [];

    foreach ($rows as $row) {
        $id = (int) ($row['id'] ?? 0);

        if ($id <= 0) {
            continue;
        }

        $parentId = isset($row['parent_id'])
            ? (int) $row['parent_id']
            : null;

        if ($parentId !== null && $parentId <= 0) {
            $parentId = null;
        }

        $row['id'] = $id;
        $row['parent_id'] = $parentId;
        $row['display_order'] = (int) ($row['display_order'] ?? 0);
        $row['show_in_header'] = (bool) ($row['show_in_header'] ?? false);
        $row['show_in_mobile'] = (bool) ($row['show_in_mobile'] ?? false);
        $row['show_in_footer'] = (bool) ($row['show_in_footer'] ?? false);
        $row['children'] = [];

        $itemsById[$id] = $row;
        $parentKey = $parentId === null ? 0 : $parentId;
        $childrenByParent[$parentKey][] = $id;
    }

    foreach ($childrenByParent as &$childIds) {
        usort(
            $childIds,
            static function (int $leftId, int $rightId) use ($itemsById): int {
                $left = $itemsById[$leftId];
                $right = $itemsById[$rightId];

                $orderComparison = $left['display_order'] <=> $right['display_order'];

                return $orderComparison !== 0
                    ? $orderComparison
                    : $leftId <=> $rightId;
            }
        );
    }
    unset($childIds);

    $buildBranch = static function (
        int $parentId,
        int $depth,
        array $visited
    ) use (
        &$buildBranch,
        $maximumDepth,
        $itemsById,
        $childrenByParent
    ): array {
        if ($depth > $maximumDepth) {
            return [];
        }

        $branch = [];

        foreach ($childrenByParent[$parentId] ?? [] as $itemId) {
            if (isset($visited[$itemId])) {
                error_log(
                    sprintf(
                        'Website menu cycle detected at item ID %d.',
                        $itemId
                    )
                );
                continue;
            }

            $item = $itemsById[$itemId];
            $nextVisited = $visited;
            $nextVisited[$itemId] = true;

            if ($depth < $maximumDepth) {
                $item['children'] = $buildBranch(
                    $itemId,
                    $depth + 1,
                    $nextVisited
                );
            }

            $branch[] = $item;
        }

        return $branch;
    };

    return $buildBranch(0, 1, []);
}

/**
 * @return array<int, array<string, mixed>>
 */
function websiteLoadMenuTree(
    string $menuCode,
    string $languageCode,
    int $maximumDepth = 4
): array {
    try {
        $rows = websiteMenuRows($menuCode, $languageCode);
        $tree = websiteBuildMenuTree($rows, $maximumDepth);

        if ($tree === []) {
            throw new RuntimeException(
                sprintf('Active menu "%s" returned no items.', $menuCode)
            );
        }

        return $tree;
    } catch (Throwable $exception) {
        error_log(
            sprintf(
                'Website menu load failure [%s]: %s',
                $menuCode,
                $exception->getMessage()
            )
        );

        return websiteFallbackMenu($languageCode);
    }
}

/**
 * @return array<int, array<string, mixed>>
 */
function websiteFallbackMenu(string $languageCode): array
{
    $labels = $languageCode === 'ar'
        ? [
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'businesses' => 'قطاعات الأعمال',
            'solutions' => 'الحلول',
            'projects' => 'المشاريع',
            'careers' => 'الوظائف',
            'contact' => 'اتصل بنا',
        ]
        : [
            'home' => 'Home',
            'about' => 'About',
            'businesses' => 'Businesses',
            'solutions' => 'Solutions',
            'projects' => 'Projects',
            'careers' => 'Careers',
            'contact' => 'Contact',
        ];

    $urls = [
        'home' => '/',
        'about' => '/about',
        'businesses' => '/businesses',
        'solutions' => '/solutions',
        'projects' => '/projects',
        'careers' => '/careers',
        'contact' => '/contact',
    ];

    $fallback = [];
    $order = 10;

    foreach ($labels as $key => $label) {
        $fallback[] = [
            'id' => 0,
            'parent_id' => null,
            'item_key' => $key,
            'link_type' => 'INTERNAL',
            'url' => $urls[$key],
            'route_key' => $key,
            'icon_key' => null,
            'target' => '_self',
            'menu_behavior' => 'LINK',
            'display_order' => $order,
            'show_in_header' => true,
            'show_in_mobile' => true,
            'show_in_footer' => true,
            'label' => $label,
            'aria_label' => $label,
            'description' => null,
            'children' => [],
        ];

        $order += 10;
    }

    return $fallback;
}