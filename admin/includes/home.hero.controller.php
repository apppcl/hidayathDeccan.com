<?php

declare(strict_types=1);

require_once __DIR__ . '/home.hero.service.php';

function adminHomeHeroController(
    PDO $pdo,
    string $language
): array {
    return adminHomeHeroBuildViewModel(
        $pdo,
        $language
    );
}
