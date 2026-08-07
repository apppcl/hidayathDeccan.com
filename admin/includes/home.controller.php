<?php

declare(strict_types=1);

require_once __DIR__ . '/home.service.php';

function adminHomeController(
    PDO $pdo,
    string $language
): array {
    return adminHomeBuildViewModel(
        $pdo,
        $language
    );
}
