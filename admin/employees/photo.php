<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/employees.service.php';

header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store, max-age=0');
header("Content-Security-Policy: default-src 'none'; frame-ancestors 'none'");

adminRequirePermission($adminDatabase, 'employees.view');

$method = adminRequestMethod();

if (!in_array($method, ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

$employeeId = adminEmployeesPositiveInteger(
    is_string($_GET['id'] ?? null) ? $_GET['id'] : null
);

if ($employeeId === null) {
    adminEmployeePhotoSendNotFound();
}

$employee = adminEmployeesRepositoryPhotoById($adminDatabase, $employeeId);
$photoFile = is_array($employee)
    ? adminEmployeePhotoFilePath($employee)
    : null;

if ($photoFile === null) {
    adminEmployeePhotoSendNotFound();
}

$checksum = hash_file('sha256', $photoFile);
$fileSize = filesize($photoFile);

if (!is_string($checksum) || !is_int($fileSize)) {
    adminEmployeePhotoSendNotFound();
}

$etag = '"' . $checksum . '"';
$ifNoneMatch = $_SERVER['HTTP_IF_NONE_MATCH'] ?? null;

header('Content-Type: image/webp');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-cache, must-revalidate, max-age=0');
header('Vary: Cookie');
header('ETag: ' . $etag);

if (
    is_string($ifNoneMatch) &&
    adminEmployeePhotoEtagMatches($ifNoneMatch, $etag)
) {
    http_response_code(304);
    exit;
}

header('Content-Length: ' . $fileSize);

if ($method === 'GET') {
    readfile($photoFile);
}

exit;

function adminEmployeePhotoEtagMatches(
    string $requestHeader,
    string $etag
): bool {
    foreach (explode(',', $requestHeader) as $candidate) {
        $candidate = trim($candidate);

        if ($candidate === '*' || $candidate === $etag) {
            return true;
        }

        if (str_starts_with($candidate, 'W/')) {
            $candidate = trim(substr($candidate, 2));

            if ($candidate === $etag) {
                return true;
            }
        }
    }

    return false;
}

function adminEmployeePhotoSendNotFound(): never
{
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    header('Cache-Control: private, no-store, max-age=0');
    header('X-Content-Type-Options: nosniff');
    header('X-Robots-Tag: noindex, nofollow');
    echo 'Not found';
    exit;
}
