<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/session.php';

adminStartSession();

require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/login.service.php';
require_once __DIR__ . '/remember.service.php';

$adminDatabase = websiteDatabase();