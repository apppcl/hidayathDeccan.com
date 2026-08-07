<?php

declare(strict_types=1);

require_once __DIR__ . '/home.hero.service.php';
require_once __DIR__ . '/home.hero.media.service.php';

function adminHomeHeroController(
    PDO $pdo,
    array $administrator,
    string $language
): array {
    $view =
        adminHomeHeroBuildViewModel(
            $pdo,
            $language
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

    $view['section_form'] = [
        'values' =>
            adminHomeHeroSectionFormValues(
                $view['translations'] ?? []
            ),
        'errors' => [],
    ];
    $view['scene_forms'] =
        adminHomeHeroSceneForms(
            $view['scenes'] ?? []
        );

    if (
        adminIsPostRequest() &&
        ($_POST['hero_action'] ?? '') ===
            'save_section'
    ) {
        if (!$view['can_edit']) {
            http_response_code(403);

            echo 'You do not have permission to edit website content.';
            exit;
        }

        adminRequireValidCsrf();

        if (($view['found'] ?? false) !== true) {
            http_response_code(404);

            return $view;
        }

        $validated =
            adminHomeHeroSectionFormValidate(
                $_POST
            );

        $view['section_form'] = [
            'values' => $validated['values'],
            'errors' => $validated['errors'],
        ];

        if ($validated['errors'] === []) {
            try {
                $pdo->beginTransaction();

                $sectionId =
                    (int)$view['section']['id'];

                $administratorId =
                    (int)$administrator['id'];

                foreach (
                    ['en', 'ar']
                    as $languageCode
                ) {
                    adminHomeHeroRepositoryUpdateSectionTranslation(
                        $pdo,
                        $sectionId,
                        $languageCode,
                        $validated['records'][$languageCode],
                        $administratorId
                    );
                }

                $pdo->commit();

                adminFlashSet(
                    'success',
                    adminHomeHeroTranslations(
                        $language
                    )['section_updated']
                );

                adminRedirect(
                    '/admin/home/hero/?lang=' .
                    rawurlencode($language),
                    303
                );
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log(
                    'Admin Hero section save failed: ' .
                    $exception->getMessage()
                );

                $view['section_form']['errors']['_form'] =
                    'save_failed';
            }
        }
    }


    if (
        adminIsPostRequest() &&
        ($_POST['hero_action'] ?? '') ===
            'save_media'
    ) {
        if (!$view['can_edit']) {
            http_response_code(403);

            echo 'You do not have permission to edit website content.';
            exit;
        }

        adminRequireValidCsrf();

        if (($view['found'] ?? false) !== true) {
            http_response_code(404);

            return $view;
        }

        $sceneId = filter_var(
            $_POST['scene_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $mediaId = filter_var(
            $_POST['media_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $existingScene = is_int($sceneId)
            ? adminHomeHeroSceneFindInView($view['scenes'] ?? [], $sceneId)
            : null;
        $existingMedia = null;

        if ($existingScene !== null && is_int($mediaId)) {
            foreach (($existingScene['media'] ?? []) as $asset) {
                if ((int)($asset['id'] ?? 0) === $mediaId) {
                    $existingMedia = $asset;
                    break;
                }
            }
        }

        $validated = adminHomeHeroMediaFormValidate($_POST, $existingMedia ?? []);
        $view['scene_forms'][$sceneId ?? 0]['media_forms'][$mediaId ?? 0] = [
            'values' => $validated['values'],
            'errors' => $validated['errors'],
        ];

        if ($validated['errors'] === []) {
            $replacementUpload = is_array($_FILES['replacement_image'] ?? null)
                ? $_FILES['replacement_image']
                : [];
            $stagedMedia = null;
            $promotion = null;
            $hasUpload = adminHomeHeroMediaUploadPresent($replacementUpload);
            $canReplaceImage = $view['can_edit'] && adminHasPermission($pdo, 'media.manage');

            if ($hasUpload && !$canReplaceImage) {
                $view['scene_forms'][$sceneId ?? 0]['media_forms'][$mediaId ?? 0]['errors']['_form'] = 'media_manage_required';
            } elseif ($hasUpload) {
                try {
                    $stagedMedia = adminHomeHeroMediaStage($replacementUpload);
                } catch (RuntimeException $exception) {
                    $view['scene_forms'][$sceneId ?? 0]['media_forms'][$mediaId ?? 0]['errors']['_form'] = $exception->getMessage();
                }
            }

            if ($validated['errors'] === [] && ($view['scene_forms'][$sceneId ?? 0]['media_forms'][$mediaId ?? 0]['errors']['_form'] ?? null) === null) {
                try {
                    $pdo->beginTransaction();
                    $sectionId = (int)$view['section']['id'];
                    $administratorId = (int)$administrator['id'];
                    $trustedMedia = adminHomeHeroRepositoryFindMediaForScene($pdo, $sectionId, $sceneId, $mediaId);

                    if ($trustedMedia === null) {
                        throw new RuntimeException('invalid_scene');
                    }

                    $targetPath = adminHomeHeroMediaResolveTargetPath((string)($trustedMedia['file_path'] ?? ''));
                    $nextFilePath = adminHomeHeroMediaPublicPath($targetPath);
                    $metadata = [
                        'alt_text_en' => $validated['values']['alt_text_en'],
                        'alt_text_ar' => $validated['values']['alt_text_ar'],
                        'file_path' => $nextFilePath,
                    ];

                    if ($stagedMedia !== null) {
                        $promotion = adminHomeHeroMediaPromote($stagedMedia, $targetPath);
                    }

                    adminHomeHeroRepositoryUpdateMediaMetadata(
                        $pdo,
                        $sectionId,
                        $sceneId,
                        $mediaId,
                        [
                            'file_path' => $nextFilePath,
                            'alt_text_en' => $validated['values']['alt_text_en'],
                            'alt_text_ar' => $validated['values']['alt_text_ar'],
                        ],
                        $administratorId
                    );

                    $pdo->commit();

                    if ($promotion !== null) {
                        adminHomeHeroMediaFinalizePromotion($promotion['backups']);
                    }

                    adminFlashSet('success', adminHomeHeroTranslations($language)['media_updated']);
                    adminRedirect('/admin/home/hero/?lang=' . rawurlencode($language) . '#scene-' . $sceneId, 303);
                } catch (Throwable $exception) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }

                    if ($promotion !== null) {
                        adminHomeHeroMediaRollbackPromotion($promotion['promoted'], $promotion['backups']);
                    } elseif ($stagedMedia !== null) {
                        adminHomeHeroMediaRemoveStagingDirectory($stagedMedia['directory']);
                    }

                    error_log('Admin Hero media save failed: ' . $exception->getMessage());
                    $view['scene_forms'][$sceneId ?? 0]['media_forms'][$mediaId ?? 0]['errors']['_form'] = 'save_failed';
                }
            }
        }
    }

    if (
        adminIsPostRequest() &&
        ($_POST['hero_action'] ?? '') ===
            'save_scene'
    ) {
        if (!$view['can_edit']) {
            http_response_code(403);

            echo 'You do not have permission to edit website content.';
            exit;
        }

        adminRequireValidCsrf();

        if (($view['found'] ?? false) !== true) {
            http_response_code(404);

            return $view;
        }

        $sceneId =
            filter_var(
                $_POST['scene_id'] ?? null,
                FILTER_VALIDATE_INT,
                [
                    'options' => [
                        'min_range' => 1,
                    ],
                ]
            );

        $existingScene =
            is_int($sceneId)
                ? adminHomeHeroSceneFindInView(
                    $view['scenes'] ?? [],
                    $sceneId
                )
                : null;

        if ($existingScene === null) {
            http_response_code(404);

            return $view;
        }

        $validated =
            adminHomeHeroSceneFormValidate(
                $_POST,
                $existingScene,
                (bool)$view['can_publish']
            );

        $view['scene_forms'][$sceneId] = [
            'values' => $validated['values'],
            'errors' => $validated['errors'],
        ];

        if ($validated['errors'] === []) {
            try {
                $pdo->beginTransaction();

                $sectionId =
                    (int)$view['section']['id'];

                $administratorId =
                    (int)$administrator['id'];

                adminHomeHeroRepositoryUpdateScene(
                    $pdo,
                    $sectionId,
                    $sceneId,
                    $validated['record'],
                    $administratorId
                );

                foreach (
                    ['en', 'ar']
                    as $languageCode
                ) {
                    adminHomeHeroRepositoryUpdateSceneTranslation(
                        $pdo,
                        $sceneId,
                        $languageCode,
                        $validated['translations'][$languageCode]
                    );
                }

                $pdo->commit();

                adminFlashSet(
                    'success',
                    adminHomeHeroTranslations(
                        $language
                    )['scene_updated']
                );

                adminRedirect(
                    '/admin/home/hero/?lang=' .
                    rawurlencode($language) .
                    '#scene-' .
                    $sceneId,
                    303
                );
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log(
                    'Admin Hero scene save failed: ' .
                    $exception->getMessage()
                );

                $view['scene_forms'][$sceneId]['errors']['_form'] =
                    'scene_save_failed';
            }
        }
    }
    return $view;
}
