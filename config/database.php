<?php

declare(strict_types=1);

$configPath = '/home/deccanpl/private/hidayathdeccan/database.php';

if (!is_file($configPath)) {
    throw new RuntimeException('Private database configuration file is missing.');
}

return require $configPath;
