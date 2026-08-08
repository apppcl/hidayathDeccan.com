<?php

declare(strict_types=1);

require_once __DIR__ . '/home.statistics.service.php';

function adminHomeStatisticsController(
    PDO $pdo,
    array $administrator,
    string $language
): array {
    $view = adminHomeStatisticsBuildView(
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

    $view['forms'] = [];

    if (
        !adminIsPostRequest()
        || ($_POST['statistics_action'] ?? '') !==
            'save_statistic'
    ) {
        return $view;
    }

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

    $sectionId =
        (int)($view['section']['id'] ?? 0);

    $itemId = filter_var(
        $_POST['item_id'] ?? null,
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 1,
            ],
        ]
    );

    if (!is_int($itemId)) {
        http_response_code(404);

        return $view;
    }

    $item =
        adminHomeStatisticsRepositoryFindItem(
            $pdo,
            $sectionId,
            $itemId
        );

    if ($item === null) {
        http_response_code(404);

        return $view;
    }

    /*
     * Require the existing settings contract to be readable
     * before permitting an update. This prevents a malformed
     * production record from being silently overwritten.
     */
    adminHomeStatisticsDecodeSettings(
        $item['settings_json'] ?? null
    );

    $translations =
        adminHomeStatisticsRepositoryTranslations(
            $pdo,
            $itemId
        );

    if (
        !isset(
            $translations['en'],
            $translations['ar']
        )
    ) {
        throw new RuntimeException(
            'Statistics translation set is incomplete.'
        );
    }

    $existingStatus =
        (string)($item['status'] ?? 'DRAFT');

    $validated =
        adminHomeStatisticsValidateForm(
            $_POST,
            $existingStatus,
            (bool)$view['can_publish']
        );

    $view['forms'][$itemId] = [
        'values' => $validated['values'],
        'errors' => $validated['errors'],
    ];

    if ($validated['errors'] !== []) {
        return $view;
    }

    /*
     * Re-check any transition involving PUBLISHED at the
     * controller boundary. The service already validates this,
     * but authorization must never depend on UI/service state
     * alone.
     */
    $nextStatus =
        (string)$validated['record']['status'];

    $publishTransition =
        $nextStatus !== $existingStatus
        && (
            $nextStatus === 'PUBLISHED'
            || $existingStatus === 'PUBLISHED'
        );

    if (
        $publishTransition
        && !$view['can_publish']
    ) {
        $view['forms'][$itemId]['errors']['status'] =
            'publish_permission_required';

        return $view;
    }

    $administratorId =
        (int)($administrator['id'] ?? 0);

    if ($administratorId < 1) {
        throw new RuntimeException(
            'Administrator identity is unavailable.'
        );
    }

    try {
        $pdo->beginTransaction();

        /*
         * Re-fetch inside the transaction so the write remains
         * scoped to the trusted Home Statistics item.
         */
        $trustedItem =
            adminHomeStatisticsRepositoryFindItem(
                $pdo,
                $sectionId,
                $itemId
            );

        if ($trustedItem === null) {
            throw new RuntimeException(
                'Statistics item disappeared during update.'
            );
        }

        adminHomeStatisticsDecodeSettings(
            $trustedItem['settings_json'] ?? null
        );

        $trustedTranslations =
            adminHomeStatisticsRepositoryTranslations(
                $pdo,
                $itemId
            );

        if (
            !isset(
                $trustedTranslations['en'],
                $trustedTranslations['ar']
            )
        ) {
            throw new RuntimeException(
                'Statistics translation set changed during update.'
            );
        }

        adminHomeStatisticsRepositoryUpdateItem(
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
            adminHomeStatisticsRepositoryUpdateTranslation(
                $pdo,
                $itemId,
                $languageCode,
                (string)$validated[
                    'translations'
                ][$languageCode]['label']
            );
        }

        $pdo->commit();

        adminFlashSet(
            'success',
            adminHomeStatisticsTranslations(
                $language
            )['updated']
        );

        adminRedirect(
            '/admin/home/statistics/?lang=' .
            rawurlencode($language) .
            '#statistic-' .
            $itemId,
            303
        );
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log(
            'Admin Statistics save failed: ' .
            $exception->getMessage()
        );

        $view['forms'][$itemId]['errors']['_form'] =
            'save_failed';
    }

    return $view;
}
