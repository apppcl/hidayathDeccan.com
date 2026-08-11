<?php

declare(strict_types=1);

const ADMIN_HOME_BUSINESS_DIVISION_MEDIA_MAX_BYTES =
    5 * 1024 * 1024;

const ADMIN_HOME_BUSINESS_DIVISION_MEDIA_PUBLIC_ROOT =
    '/assets/images/divisions';

function adminHomeBusinessDivisionMediaUploadPresent(
    array $upload
): bool {
    return isset($upload['error'])
        && (int)$upload['error'] !== UPLOAD_ERR_NO_FILE;
}

function adminHomeBusinessDivisionMediaTargetPublicPath(
    string $slug
): string {
    if (
        preg_match(
            '/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
            $slug
        ) !== 1
    ) {
        throw new RuntimeException(
            'invalid_division'
        );
    }

    return
        ADMIN_HOME_BUSINESS_DIVISION_MEDIA_PUBLIC_ROOT .
        '/' .
        $slug .
        '.webp';
}

function adminHomeBusinessDivisionMediaResolveTargetPath(
    string $publicPath
): string {
    $publicPath =
        '/' .
        ltrim(
            str_replace('\\', '/', $publicPath),
            '/'
        );

    $requiredPrefix =
        ADMIN_HOME_BUSINESS_DIVISION_MEDIA_PUBLIC_ROOT .
        '/';

    if (
        !str_starts_with(
            $publicPath,
            $requiredPrefix
        )
    ) {
        throw new RuntimeException(
            'invalid_media_path'
        );
    }

    $relativePath =
        ltrim($publicPath, '/');

    $absolutePath =
        dirname(__DIR__, 2) .
        DIRECTORY_SEPARATOR .
        str_replace(
            '/',
            DIRECTORY_SEPARATOR,
            $relativePath
        );

    return $absolutePath;
}

function adminHomeBusinessDivisionMediaEnsureDirectory(
    string $directory
): void {
    if (is_dir($directory)) {
        return;
    }

    if (
        !mkdir(
            $directory,
            0755,
            true
        ) &&
        !is_dir($directory)
    ) {
        throw new RuntimeException(
            'media_directory_failed'
        );
    }
}

function adminHomeBusinessDivisionMediaApplyOrientation(
    GdImage $image,
    string $temporaryPath,
    string $mime
): GdImage {
    if (
        $mime !== 'image/jpeg' ||
        !function_exists('exif_read_data')
    ) {
        return $image;
    }

    $exif =
        @exif_read_data(
            $temporaryPath
        );

    $orientation =
        is_array($exif)
            ? (int)($exif['Orientation'] ?? 1)
            : 1;

    $rotated = null;

    if ($orientation === 3) {
        $rotated =
            imagerotate(
                $image,
                180,
                0
            );
    } elseif ($orientation === 6) {
        $rotated =
            imagerotate(
                $image,
                -90,
                0
            );
    } elseif ($orientation === 8) {
        $rotated =
            imagerotate(
                $image,
                90,
                0
            );
    }

    if ($rotated instanceof GdImage) {
        imagedestroy($image);

        return $rotated;
    }

    return $image;
}

function adminHomeBusinessDivisionMediaWriteWebp(
    GdImage $image,
    string $destination
): void {
    if (
        !function_exists('imagewebp') ||
        !imagewebp(
            $image,
            $destination,
            86
        )
    ) {
        throw new RuntimeException(
            'media_encode_failed'
        );
    }

    @chmod(
        $destination,
        0644
    );
}

function adminHomeBusinessDivisionMediaStage(
    array $upload
): array {
    $error =
        (int)($upload['error'] ?? UPLOAD_ERR_NO_FILE);

    if ($error !== UPLOAD_ERR_OK) {
        throw new RuntimeException(
            'invalid_upload'
        );
    }

    $temporaryPath =
        (string)($upload['tmp_name'] ?? '');

    $size =
        (int)($upload['size'] ?? 0);

    if (
        $temporaryPath === '' ||
        !is_uploaded_file($temporaryPath)
    ) {
        throw new RuntimeException(
            'invalid_upload'
        );
    }

    if (
        $size < 1 ||
        $size >
            ADMIN_HOME_BUSINESS_DIVISION_MEDIA_MAX_BYTES
    ) {
        throw new RuntimeException(
            'media_size'
        );
    }

    if (!extension_loaded('fileinfo')) {
        throw new RuntimeException(
            'media_validation_unavailable'
        );
    }

    $fileInfo =
        new finfo(FILEINFO_MIME_TYPE);

    $mime =
        (string)$fileInfo->file(
            $temporaryPath
        );

    if (
        !in_array(
            $mime,
            [
                'image/jpeg',
                'image/png',
                'image/webp',
            ],
            true
        )
    ) {
        throw new RuntimeException(
            'media_type'
        );
    }

    if (!extension_loaded('gd')) {
        throw new RuntimeException(
            'media_processing_unavailable'
        );
    }

    $imageData =
        @file_get_contents(
            $temporaryPath
        );

    if ($imageData === false) {
        throw new RuntimeException(
            'invalid_upload'
        );
    }

    $source =
        @imagecreatefromstring(
            $imageData
        );

    if (!$source instanceof GdImage) {
        throw new RuntimeException(
            'media_decode_failed'
        );
    }

    try {
        $source =
            adminHomeBusinessDivisionMediaApplyOrientation(
                $source,
                $temporaryPath,
                $mime
            );

        $width = imagesx($source);
        $height = imagesy($source);

        if ($width < 300 || $height < 200) {
            throw new RuntimeException(
                'media_dimensions'
            );
        }

        $stagingRoot =
            sys_get_temp_dir() .
            DIRECTORY_SEPARATOR .
            'hdc-business-divisions';

        adminHomeBusinessDivisionMediaEnsureDirectory(
            $stagingRoot
        );

        $stagingDirectory =
            $stagingRoot .
            DIRECTORY_SEPARATOR .
            bin2hex(
                random_bytes(16)
            );

        adminHomeBusinessDivisionMediaEnsureDirectory(
            $stagingDirectory
        );

        $stagedFile =
            $stagingDirectory .
            DIRECTORY_SEPARATOR .
            'image.webp';

        adminHomeBusinessDivisionMediaWriteWebp(
            $source,
            $stagedFile
        );

        return [
            'directory' =>
                $stagingDirectory,
            'file' =>
                $stagedFile,
            'width' =>
                $width,
            'height' =>
                $height,
        ];
    } finally {
        if ($source instanceof GdImage) {
            imagedestroy($source);
        }
    }
}

function adminHomeBusinessDivisionMediaPromote(
    array $staged,
    string $targetPath
): array {
    $stagedFile =
        (string)($staged['file'] ?? '');

    if (
        $stagedFile === '' ||
        !is_file($stagedFile)
    ) {
        throw new RuntimeException(
            'media_stage_missing'
        );
    }

    $directory =
        dirname($targetPath);

    adminHomeBusinessDivisionMediaEnsureDirectory(
        $directory
    );

    $backup = null;

    if (is_file($targetPath)) {
        $backup =
            $targetPath .
            '.backup-' .
            bin2hex(
                random_bytes(8)
            );

        if (!rename($targetPath, $backup)) {
            throw new RuntimeException(
                'media_backup_failed'
            );
        }
    }

    try {
        if (!rename($stagedFile, $targetPath)) {
            throw new RuntimeException(
                'media_promote_failed'
            );
        }

        @chmod(
            $targetPath,
            0644
        );

        return [
            'promoted' =>
                $targetPath,
            'backup' =>
                $backup,
        ];
    } catch (Throwable $exception) {
        if (
            $backup !== null &&
            is_file($backup) &&
            !is_file($targetPath)
        ) {
            @rename(
                $backup,
                $targetPath
            );
        }

        throw $exception;
    } finally {
        adminHomeBusinessDivisionMediaRemoveStagingDirectory(
            (string)($staged['directory'] ?? '')
        );
    }
}

function adminHomeBusinessDivisionMediaRollbackPromotion(
    ?array $promotion
): void {
    if (!is_array($promotion)) {
        return;
    }

    $promoted =
        (string)($promotion['promoted'] ?? '');

    $backup =
        $promotion['backup'] ?? null;

    if (
        $promoted !== '' &&
        is_file($promoted)
    ) {
        @unlink($promoted);
    }

    if (
        is_string($backup) &&
        $backup !== '' &&
        is_file($backup)
    ) {
        @rename(
            $backup,
            $promoted
        );
    }
}

function adminHomeBusinessDivisionMediaFinalizePromotion(
    ?array $promotion
): void {
    if (!is_array($promotion)) {
        return;
    }

    $backup =
        $promotion['backup'] ?? null;

    if (
        is_string($backup) &&
        $backup !== '' &&
        is_file($backup)
    ) {
        @unlink($backup);
    }
}

function adminHomeBusinessDivisionMediaRemoveStagingDirectory(
    string $directory
): void {
    if (
        $directory === '' ||
        !is_dir($directory)
    ) {
        return;
    }

    $files =
        scandir($directory);

    if (is_array($files)) {
        foreach ($files as $file) {
            if (
                $file === '.' ||
                $file === '..'
            ) {
                continue;
            }

            $path =
                $directory .
                DIRECTORY_SEPARATOR .
                $file;

            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    @rmdir($directory);
}

function adminHomeBusinessDivisionMediaPreviewUrl(
    ?array $media
): string {
    if (!is_array($media)) {
        return '';
    }

    $path =
        (string)($media['file_path'] ?? '');

    if (
        !str_starts_with(
            $path,
            ADMIN_HOME_BUSINESS_DIVISION_MEDIA_PUBLIC_ROOT .
            '/'
        )
    ) {
        return '';
    }

    $version =
        (string)(
            $media['updated_at'] ??
            ''
        );

    return
        $path .
        '?v=' .
        rawurlencode(
            substr(
                hash('sha256', $version),
                0,
                12
            )
        );
}