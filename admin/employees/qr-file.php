<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/employees.qr.service.php';

header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store, max-age=0');
header("Content-Security-Policy: default-src 'none'; sandbox; frame-ancestors 'none'");

$method = adminRequestMethod();
if (!in_array($method, ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

$download = ($_GET['download'] ?? null) === '1';
adminRequirePermission(
    $adminDatabase,
    $download ? 'employee_qr.download' : 'employee_qr.view'
);

$employeeId = adminEmployeeQrPositiveId($_GET['id'] ?? null);
$formatValue = $_GET['format'] ?? null;
$format = is_string($formatValue) ? strtolower($formatValue) : '';
if ($employeeId === null || !in_array($format, ['png', 'svg'], true)) {
    adminEmployeeQrFileNotFound();
}

$employee = adminEmployeesRepositoryQrEmployeeById($adminDatabase, $employeeId);
$qr = adminEmployeesRepositoryCurrentQr($adminDatabase, $employeeId);
$file = $employee !== null && $qr !== null
    ? adminEmployeeQrAsset($employeeId, $format)
    : '';

if ($file === '') {
    adminEmployeeQrFileNotFound();
}

$checksum = hash_file('sha256', $file);
$fileSize = filesize($file);
if (!is_string($checksum) || !is_int($fileSize)) {
    adminEmployeeQrFileNotFound();
}

$filename = adminEmployeeQrDownloadFilename($employee, $format);
$etag = '"' . $checksum . '"';
header('Content-Type: ' . ($format === 'svg' ? 'image/svg+xml; charset=UTF-8' : 'image/png'));
header('Content-Disposition: ' . hsd_employee_qr_content_disposition($filename, $download));
header('Cache-Control: private, no-cache, must-revalidate, max-age=0');
header('Vary: Cookie');
header('ETag: ' . $etag);
header('Content-Length: ' . $fileSize);

if ($method === 'GET') {
    readfile($file);
}

exit;

function adminEmployeeQrFileNotFound(): never
{
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    header('Cache-Control: private, no-store, max-age=0');
    header('X-Robots-Tag: noindex, nofollow');
    echo 'Not found';
    exit;
}
