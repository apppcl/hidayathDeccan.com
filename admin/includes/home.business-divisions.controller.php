<?php

declare(strict_types=1);

require_once __DIR__ . '/home.business-divisions.service.php';
require_once __DIR__ . '/home.business-divisions.media.service.php';

function adminHomeBusinessDivisionsController(
    PDO $pdo,
    array $administrator,
    string $language
): array {
    $view =
        adminHomeBusinessDivisionsBuildView(
            $pdo
        );

    $view['can_edit'] =
        adminHasPermission(
            $pdo,
            'website.edit'
        );

    $view['can_publish'] =
        adminHasPermission(
            $pdo,
            'website.publish'
        );

    $view['can_manage_media'] =
        adminHasPermission(
            $pdo,
            'media.manage'
        );

    $view['forms'] = [];

    if (
        !adminIsPostRequest() ||
        ($_POST['business_division_action'] ?? '') !==
            'save_division'
    ) {
        return $view;
    }

    if (!$view['can_edit']) {
        http_response_code(403);

        echo
            'You do not have permission to edit website content.';

        exit;
    }

    adminRequireValidCsrf();

    if (($view['found'] ?? false) !== true) {
        http_response_code(404);

        return $view;
    }

    $section =
        is_array($view['section'] ?? null)
            ? $view['section']
            : [];

    $sectionId =
        (int)($section['id'] ?? 0);

    $pageId =
        (int)($section['page_id'] ?? 0);

    $itemId =
        filter_var(
            $_POST['item_id'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                ],
            ]
        );

    if (
        $sectionId < 1 ||
        $pageId < 1 ||
        !is_int($itemId)
    ) {
        http_response_code(404);

        return $view;
    }

    $existingItem =
        adminHomeBusinessDivisionsRepositoryFindItem(
            $pdo,
            $sectionId,
            $itemId
        );

    if ($existingItem === null) {
        http_response_code(404);

        return $view;
    }

    $validated =
        adminHomeBusinessDivisionsValidateForm(
            $_POST,
            $existingItem,
            (bool)$view['can_publish']
        );

    $view['forms'][$itemId] = [
        'values' =>
            $validated['values'],
        'errors' =>
            $validated['errors'],
    ];

    $replacementUpload =
        isset($_FILES['replacement_image']) &&
        is_array($_FILES['replacement_image'])
            ? $_FILES['replacement_image']
            : [];

    $hasUpload =
        adminHomeBusinessDivisionMediaUploadPresent(
            $replacementUpload
        );

    $stagedMedia = null;
    $promotion = null;

    if (
        $hasUpload &&
        !(bool)$view['can_manage_media']
    ) {
        $view['forms'][$itemId]['errors']['_form'] =
            'media_manage_required';
    }

    if (
        $hasUpload &&
        (bool)$view['can_manage_media']
    ) {
        try {
            $stagedMedia =
                adminHomeBusinessDivisionMediaStage(
                    $replacementUpload
                );
        } catch (RuntimeException $exception) {
            $view['forms'][$itemId]['errors']['_form'] =
                $exception->getMessage();
        }
    }

    if (
        $view['forms'][$itemId]['errors'] !== []
    ) {
        if ($stagedMedia !== null) {
            adminHomeBusinessDivisionMediaRemoveStagingDirectory(
                (string)$stagedMedia['directory']
            );
        }

        return $view;
    }

    $administratorId =
        (int)($administrator['id'] ?? 0);

    if ($administratorId < 1) {
        $view['forms'][$itemId]['errors']['_form'] =
            'save_failed';

        if ($stagedMedia !== null) {
            adminHomeBusinessDivisionMediaRemoveStagingDirectory(
                (string)$stagedMedia['directory']
            );
        }

        return $view;
    }

    try {
        $pdo->beginTransaction();

        /*
         * Re-fetch inside the transaction.
         * The POST item id is never trusted for the write.
         */
        $trustedItem =
            adminHomeBusinessDivisionsRepositoryFindItem(
                $pdo,
                $sectionId,
                $itemId
            );

        if ($trustedItem === null) {
            throw new RuntimeException(
                'invalid_division'
            );
        }

        $trustedSlug =
            adminHomeBusinessDivisionsSlug(
                $trustedItem
            );

        if ($trustedSlug === '') {
            throw new RuntimeException(
                'invalid_division'
            );
        }

        adminHomeBusinessDivisionsRepositoryUpdateItem(
            $pdo,
            $sectionId,
            $itemId,
            $validated['record'],
            $administratorId
        );

        foreach (
            ['en', 'ar']
            as $languageCode
        ) {
            adminHomeBusinessDivisionsRepositoryUpdateTranslation(
                $pdo,
                $itemId,
                $languageCode,
                $validated['translations'][$languageCode]
            );
        }

        $trustedMedia =
            adminHomeBusinessDivisionsRepositoryFindMedia(
                $pdo,
                $sectionId,
                $itemId
            );

        $altTextEn =
            $validated['translations']['en']['alt_text'];

        $altTextAr =
            $validated['translations']['ar']['alt_text'];

        /*
         * Existing media always receives updated alt text.
         */
        if ($trustedMedia !== null) {
            $mediaFilePath =
                (string)($trustedMedia['file_path'] ?? '');

            if ($hasUpload) {
                $mediaFilePath =
                    adminHomeBusinessDivisionMediaTargetPublicPath(
                        $trustedSlug
                    );

                $targetPath =
                    adminHomeBusinessDivisionMediaResolveTargetPath(
                        $mediaFilePath
                    );

                $promotion =
                    adminHomeBusinessDivisionMediaPromote(
                        $stagedMedia,
                        $targetPath
                    );

                $stagedMedia = null;
            }

            adminHomeBusinessDivisionsRepositoryUpdateMedia(
                $pdo,
                $sectionId,
                $itemId,
                (int)$trustedMedia['id'],
                [
                    'file_path' =>
                        $mediaFilePath,
                    'alt_text_en' =>
                        $altTextEn,
                    'alt_text_ar' =>
                        $altTextAr,
                ]
            );
        } elseif ($hasUpload) {
            /*
             * This path is used by the two seeded divisions that
             * currently have no website_page_media row.
             */
            $mediaFilePath =
                adminHomeBusinessDivisionMediaTargetPublicPath(
                    $trustedSlug
                );

            $targetPath =
                adminHomeBusinessDivisionMediaResolveTargetPath(
                    $mediaFilePath
                );

            $promotion =
                adminHomeBusinessDivisionMediaPromote(
                    $stagedMedia,
                    $targetPath
                );

            $stagedMedia = null;

            adminHomeBusinessDivisionsRepositoryInsertMedia(
                $pdo,
                $pageId,
                $sectionId,
                $itemId,
                [
                    'file_path' =>
                        $mediaFilePath,
                    'alt_text_en' =>
                        $altTextEn,
                    'alt_text_ar' =>
                        $altTextAr,
                ]
            );
        }

        $pdo->commit();

        if ($promotion !== null) {
            adminHomeBusinessDivisionMediaFinalizePromotion(
                $promotion
            );
        }

        adminFlashSet(
            'success',
            adminHomeBusinessDivisionsTranslations(
                $language
            )['division_updated']
        );

        adminRedirect(
            '/admin/home/business-divisions/?lang=' .
            rawurlencode($language) .
            '#division-' .
            $itemId,
            303
        );
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        if ($promotion !== null) {
            adminHomeBusinessDivisionMediaRollbackPromotion(
                $promotion
            );
        } elseif ($stagedMedia !== null) {
            adminHomeBusinessDivisionMediaRemoveStagingDirectory(
                (string)$stagedMedia['directory']
            );
        }

        error_log(
            'Admin Business Divisions save failed: ' .
            $exception->getMessage()
        );

        $view['forms'][$itemId]['errors']['_form'] =
            'save_failed';
    }

    return $view;
}