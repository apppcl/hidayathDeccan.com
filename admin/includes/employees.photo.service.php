<?php

declare(strict_types=1);

const ADMIN_EMPLOYEE_PHOTO_MAX_BYTES = 5 * 1024 * 1024;
const ADMIN_EMPLOYEE_PHOTO_PROFILE_SIZE = 1200;
const ADMIN_EMPLOYEE_PHOTO_THUMBNAIL_SIZE = 360;

function adminEmployeePhotoUploadPresent(array $upload): bool
{
    return ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
}

function adminEmployeePhotoStage(array $upload): array
{
    $error = $upload['error'] ?? UPLOAD_ERR_NO_FILE;

    if ($error !== UPLOAD_ERR_OK) {
        throw new RuntimeException('upload_failed');
    }

    $temporaryPath = $upload['tmp_name'] ?? null;
    $size = $upload['size'] ?? null;

    if (
        !is_string($temporaryPath) ||
        $temporaryPath === '' ||
        !is_uploaded_file($temporaryPath) ||
        !is_int($size) ||
        $size < 1 ||
        $size > ADMIN_EMPLOYEE_PHOTO_MAX_BYTES
    ) {
        throw new RuntimeException('upload_invalid');
    }

    if (!class_exists('finfo') || !function_exists('imagecreatefromstring')) {
        throw new RuntimeException('image_processing_unavailable');
    }

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $fileInfo->file($temporaryPath);
    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];

    if (!is_string($mime) || !in_array($mime, $allowedMimeTypes, true)) {
        throw new RuntimeException('upload_type');
    }

    $dimensions = @getimagesize($temporaryPath);
    $contents = @file_get_contents($temporaryPath);

    if (
        !is_array($dimensions) ||
        (int)($dimensions[0] ?? 0) < 1 ||
        (int)($dimensions[1] ?? 0) < 1 ||
        !is_string($contents) ||
        $contents === ''
    ) {
        throw new RuntimeException('upload_decode');
    }

    $source = @imagecreatefromstring($contents);

    if ($source === false) {
        throw new RuntimeException('upload_decode');
    }

    try {
        if ($mime === 'image/jpeg') {
            $source = adminEmployeePhotoApplyOrientation(
                $source,
                $temporaryPath
            );
        }

        $root = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'uploads'
            . DIRECTORY_SEPARATOR . 'employee-cards'
            . DIRECTORY_SEPARATOR . 'employees';
        adminEmployeePhotoEnsureDirectory($root);
        $stagingDirectory = $root . DIRECTORY_SEPARATOR . '.staging-'
            . bin2hex(random_bytes(12));
        adminEmployeePhotoEnsureDirectory($stagingDirectory);

        try {
            adminEmployeePhotoWriteVariant(
                $source,
                $stagingDirectory . DIRECTORY_SEPARATOR . 'profile.webp',
                ADMIN_EMPLOYEE_PHOTO_PROFILE_SIZE
            );
            adminEmployeePhotoWriteVariant(
                $source,
                $stagingDirectory . DIRECTORY_SEPARATOR . 'thumbnail.webp',
                ADMIN_EMPLOYEE_PHOTO_THUMBNAIL_SIZE
            );
        } catch (Throwable $exception) {
            adminEmployeePhotoRemoveStagingDirectory($stagingDirectory);
            throw $exception;
        }
    } finally {
        imagedestroy($source);
    }

    return [
        'directory' => $stagingDirectory,
        'profile' => $stagingDirectory . DIRECTORY_SEPARATOR . 'profile.webp',
        'thumbnail' => $stagingDirectory . DIRECTORY_SEPARATOR . 'thumbnail.webp',
    ];
}

function adminEmployeePhotoApplyOrientation(
    GdImage $image,
    string $sourcePath
): GdImage {
    if (!function_exists('exif_read_data')) {
        return $image;
    }

    $exif = @exif_read_data($sourcePath);
    $orientation = is_array($exif) ? (int)($exif['Orientation'] ?? 1) : 1;
    $flipMode = match ($orientation) {
        2, 5, 7 => IMG_FLIP_HORIZONTAL,
        4 => IMG_FLIP_VERTICAL,
        default => null,
    };

    if ($flipMode !== null && function_exists('imageflip')) {
        imageflip($image, $flipMode);
    }

    $rotated = match ($orientation) {
        3 => @imagerotate($image, 180, 0),
        5, 6 => @imagerotate($image, -90, 0),
        7, 8 => @imagerotate($image, 90, 0),
        default => false,
    };

    if ($rotated === false) {
        return $image;
    }

    imagedestroy($image);

    return $rotated;
}

function adminEmployeePhotoWriteVariant(
    GdImage $source,
    string $destination,
    int $maximumSize
): void {
    if (!function_exists('imagewebp')) {
        throw new RuntimeException('image_processing_unavailable');
    }

    $sourceWidth = imagesx($source);
    $sourceHeight = imagesy($source);
    $scale = min(1, $maximumSize / max($sourceWidth, $sourceHeight));
    $width = max(1, (int)round($sourceWidth * $scale));
    $height = max(1, (int)round($sourceHeight * $scale));
    $canvas = imagecreatetruecolor($width, $height);

    if ($canvas === false) {
        throw new RuntimeException('image_processing_failed');
    }

    try {
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefilledrectangle($canvas, 0, 0, $width, $height, $transparent);

        if (!imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            0,
            0,
            $width,
            $height,
            $sourceWidth,
            $sourceHeight
        ) || !imagewebp($canvas, $destination, 85)) {
            throw new RuntimeException('image_processing_failed');
        }
    } finally {
        imagedestroy($canvas);
    }
}

function adminEmployeePhotoEnsureDirectory(string $directory): void
{
    if (is_dir($directory)) {
        return;
    }

    if (!mkdir($directory, 0750, true) && !is_dir($directory)) {
        throw new RuntimeException('upload_storage');
    }
}

function adminEmployeePhotoPromote(array $staged, int $employeeId): array
{
    $root = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'uploads'
        . DIRECTORY_SEPARATOR . 'employee-cards'
        . DIRECTORY_SEPARATOR . 'employees';
    $targetDirectory = $root . DIRECTORY_SEPARATOR . $employeeId;
    adminEmployeePhotoEnsureDirectory($targetDirectory);
    $suffix = '.backup-' . bin2hex(random_bytes(8));
    $promoted = [];
    $backups = [];

    try {
        foreach (['profile.webp', 'thumbnail.webp'] as $filename) {
            $target = $targetDirectory . DIRECTORY_SEPARATOR . $filename;
            $source = $staged['directory'] . DIRECTORY_SEPARATOR . $filename;

            if (is_file($target)) {
                $backup = $target . $suffix;

                if (!rename($target, $backup)) {
                    throw new RuntimeException('upload_storage');
                }

                $backups[$target] = $backup;
            }

            if (!rename($source, $target)) {
                throw new RuntimeException('upload_storage');
            }

            $promoted[] = $target;
        }
    } catch (Throwable $exception) {
        adminEmployeePhotoRollbackPromotion($promoted, $backups);
        adminEmployeePhotoRemoveStagingDirectory($staged['directory']);
        throw $exception;
    }

    adminEmployeePhotoRemoveStagingDirectory($staged['directory']);

    return ['promoted' => $promoted, 'backups' => $backups];
}

function adminEmployeePhotoRollbackPromotion(
    array $promoted,
    array $backups
): void {
    foreach ($promoted as $path) {
        if (is_string($path) && is_file($path)) {
            @unlink($path);
        }
    }

    foreach ($backups as $target => $backup) {
        if (is_string($target) && is_string($backup) && is_file($backup)) {
            @rename($backup, $target);
        }
    }
}

function adminEmployeePhotoFinalizePromotion(array $backups): void
{
    foreach ($backups as $backup) {
        if (is_string($backup) && is_file($backup)) {
            @unlink($backup);
        }
    }
}

function adminEmployeePhotoRemoveStagingDirectory(string $directory): void
{
    foreach (['profile.webp', 'thumbnail.webp'] as $filename) {
        $path = $directory . DIRECTORY_SEPARATOR . $filename;

        if (is_file($path)) {
            @unlink($path);
        }
    }

    if (is_dir($directory)) {
        @rmdir($directory);
    }
}

function adminEmployeePhotoRelativePath(int $employeeId): string
{
    return '/uploads/employee-cards/employees/' . $employeeId . '/profile.webp';
}
