<?php

declare(strict_types=1);

const ADMIN_HERO_MEDIA_MAX_BYTES = 5 * 1024 * 1024;
const ADMIN_HERO_MEDIA_PUBLIC_ROOT = '/assets/images/hero-slides-webp';

function adminHomeHeroMediaUploadPresent(array $upload): bool
{
    return ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
}

function adminHomeHeroMediaStage(array $upload): array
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
        $size > ADMIN_HERO_MEDIA_MAX_BYTES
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
            $source = adminHomeHeroMediaApplyOrientation($source, $temporaryPath);
        }

        $root = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'uploads'
            . DIRECTORY_SEPARATOR . 'hero-slides-webp';
        adminHomeHeroMediaEnsureDirectory($root);
        $stagingDirectory = $root . DIRECTORY_SEPARATOR . '.staging-'
            . bin2hex(random_bytes(12));
        adminHomeHeroMediaEnsureDirectory($stagingDirectory);

        try {
            $stagedFile = $stagingDirectory . DIRECTORY_SEPARATOR . 'replacement.webp';
            adminHomeHeroMediaWriteWebp($source, $stagedFile);
        } catch (Throwable $exception) {
            adminHomeHeroMediaRemoveStagingDirectory($stagingDirectory);
            throw $exception;
        }
    } finally {
        imagedestroy($source);
    }

    return [
        'directory' => $stagingDirectory,
        'file' => $stagingDirectory . DIRECTORY_SEPARATOR . 'replacement.webp',
    ];
}

function adminHomeHeroMediaApplyOrientation(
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

function adminHomeHeroMediaWriteWebp(GdImage $source, string $destination): void
{
    if (!function_exists('imagewebp')) {
        throw new RuntimeException('image_processing_unavailable');
    }

    $width = imagesx($source);
    $height = imagesy($source);
    $canvas = imagecreatetruecolor($width, $height);

    if ($canvas === false) {
        throw new RuntimeException('image_processing_failed');
    }

    try {
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefilledrectangle($canvas, 0, 0, $width, $height, $transparent);

        if (
            !imagecopyresampled(
                $canvas,
                $source,
                0,
                0,
                0,
                0,
                $width,
                $height,
                $width,
                $height
            ) || !imagewebp($canvas, $destination, 85)
        ) {
            throw new RuntimeException('image_processing_failed');
        }
    } finally {
        imagedestroy($canvas);
    }
}

function adminHomeHeroMediaEnsureDirectory(string $directory): void
{
    if (is_dir($directory)) {
        return;
    }

    if (!mkdir($directory, 0750, true) && !is_dir($directory)) {
        throw new RuntimeException('upload_storage');
    }
}

function adminHomeHeroMediaResolveTargetPath(string $publicPath): string
{
    $normalizedPath = str_replace('\\', '/', trim((string)$publicPath));

    if ($normalizedPath === '') {
        throw new RuntimeException('upload_storage');
    }

    if (
        str_contains($normalizedPath, '..') ||
        !str_starts_with($normalizedPath, ADMIN_HERO_MEDIA_PUBLIC_ROOT . '/')
    ) {
        throw new RuntimeException('upload_storage');
    }

    $relativePath = ltrim($normalizedPath, '/');
    $root = dirname(__DIR__, 2);
    $absolutePath = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

    if (str_contains($absolutePath, '\\..')) {
        throw new RuntimeException('upload_storage');
    }

    $directory = dirname($absolutePath);
    adminHomeHeroMediaEnsureDirectory($directory);

    return $absolutePath;
}

function adminHomeHeroMediaPublicPath(string $absolutePath): string
{
    $root = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR;
    $normalizedAbsolute = str_replace('\\', '/', $absolutePath);
    $normalizedRoot = str_replace('\\', '/', $root);

    if (!str_starts_with($normalizedAbsolute, $normalizedRoot)) {
        throw new RuntimeException('upload_storage');
    }

    $relativePath = substr($normalizedAbsolute, strlen($normalizedRoot));

    return '/' . str_replace('/', '/', $relativePath);
}

function adminHomeHeroMediaPromote(array $staged, string $targetPath): array
{
    $directory = dirname($targetPath);
    adminHomeHeroMediaEnsureDirectory($directory);

    $backups = [];
    $promoted = [];

    try {
        if (is_file($targetPath)) {
            $backup = $targetPath . '.backup-' . bin2hex(random_bytes(8));

            if (!rename($targetPath, $backup)) {
                throw new RuntimeException('upload_storage');
            }

            $backups[$targetPath] = $backup;
        }

        if (!rename($staged['file'], $targetPath)) {
            throw new RuntimeException('upload_storage');
        }

        $promoted[] = $targetPath;
    } catch (Throwable $exception) {
        adminHomeHeroMediaRollbackPromotion($promoted, $backups);
        adminHomeHeroMediaRemoveStagingDirectory($staged['directory']);
        throw $exception;
    }

    adminHomeHeroMediaRemoveStagingDirectory($staged['directory']);

    return ['promoted' => $promoted, 'backups' => $backups];
}

function adminHomeHeroMediaRollbackPromotion(array $promoted, array $backups): void
{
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

function adminHomeHeroMediaFinalizePromotion(array $backups): void
{
    foreach ($backups as $backup) {
        if (is_string($backup) && is_file($backup)) {
            @unlink($backup);
        }
    }
}

function adminHomeHeroMediaRemoveStagingDirectory(string $directory): void
{
    $path = $directory . DIRECTORY_SEPARATOR . 'replacement.webp';

    if (is_file($path)) {
        @unlink($path);
    }

    if (is_dir($directory)) {
        @rmdir($directory);
    }
}

function adminHomeHeroMediaPreviewUrl(array $asset): string
{
    $path = trim((string)($asset['file_path'] ?? ''));

    if ($path === '') {
        return '';
    }

    $version = trim((string)($asset['updated_at'] ?? ''));

    if ($version === '') {
        return $path;
    }

    $separator = str_contains($path, '?') ? '&' : '?';

    return $path . $separator . 'v=' . rawurlencode($version);
}
