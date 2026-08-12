<?php

declare(strict_types=1);

$configPath = '/home/deccanpl/private/hidayathdeccan/google.php';

if (!is_file($configPath)) {
    return [
        'GOOGLE_PLACES_API_KEY' => '',
        'GOOGLE_MAPS_EMBED_API_KEY' => '',
        'cache_directory' => '/home/deccanpl/private/hidayathdeccan/cache/google-places',
    ];
}

$privateConfig = require $configPath;

return is_array($privateConfig) ? $privateConfig : [];
