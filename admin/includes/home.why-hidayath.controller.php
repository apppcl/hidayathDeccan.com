<?php

declare(strict_types=1);

require_once __DIR__ . '/home.why-hidayath.service.php';

function adminHomeWhyHidayathController(
    PDO $pdo,
    array $administrator,
    string $language
): array {
    $view = adminHomeWhyHidayathBuildView($pdo);
    $view['can_edit'] = adminHasPermission($pdo, 'website.edit');
    $view['can_publish'] = adminHasPermission($pdo, 'website.publish');
    $view['section_form'] = [
        'values' => adminHomeWhyHidayathSectionFormValues($view['translations'] ?? []),
        'errors' => [],
    ];
    $view['item_forms'] = [];

    if (!adminIsPostRequest()) {
        return $view;
    }

    $action = is_string($_POST['why_action'] ?? null)
        ? $_POST['why_action']
        : '';

    if (!in_array($action, ['save_section', 'save_strength'], true)) {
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

    $sectionId = (int)($view['section']['id'] ?? 0);
    $administratorId = (int)($administrator['id'] ?? 0);
    if ($sectionId < 1 || $administratorId < 1) {
        throw new RuntimeException('Why CMS identity is unavailable.');
    }

    if ($action === 'save_section') {
        $validated = adminHomeWhyHidayathValidateSection($_POST);
        $view['section_form'] = [
            'values' => $validated['values'],
            'errors' => $validated['errors'],
        ];

        if ($validated['errors'] !== []) {
            return $view;
        }

        try {
            $pdo->beginTransaction();
            $trustedSection = adminHomeWhyHidayathRepositorySection($pdo);
            if ($trustedSection === null || (int)$trustedSection['id'] !== $sectionId) {
                throw new RuntimeException('Why section changed during update.');
            }

            $trustedTranslations =
                adminHomeWhyHidayathRepositorySectionTranslations($pdo, $sectionId);
            if (!isset($trustedTranslations['en'], $trustedTranslations['ar'])) {
                throw new RuntimeException('Why section translations are incomplete.');
            }

            foreach (['en', 'ar'] as $languageCode) {
                adminHomeWhyHidayathRepositoryUpdateSectionTranslation(
                    $pdo,
                    $sectionId,
                    $languageCode,
                    $validated['records'][$languageCode]
                );
            }
            adminHomeWhyHidayathRepositoryTouchSection(
                $pdo,
                $sectionId,
                $administratorId
            );
            $pdo->commit();

            adminFlashSet(
                'success',
                adminHomeWhyHidayathTranslations($language)['section_updated']
            );
            adminRedirect(
                '/admin/home/why-hidayath/?lang=' . rawurlencode($language) . '#section-content',
                303
            );
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Admin Why section save failed: ' . $exception->getMessage());
            $view['section_form']['errors']['_form'] = 'save_failed';
        }

        return $view;
    }

    $itemId = filter_var(
        $_POST['item_id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );
    if (!is_int($itemId)) {
        http_response_code(404);
        return $view;
    }

    $existingItem = adminHomeWhyHidayathRepositoryFindItem(
        $pdo,
        $sectionId,
        $itemId
    );
    if (
        $existingItem === null
        || !in_array(
            (string)$existingItem['item_key'],
            adminHomeWhyHidayathAllowedKeys(),
            true
        )
    ) {
        http_response_code(404);
        return $view;
    }

    $validated = adminHomeWhyHidayathValidateItem(
        $_POST,
        $existingItem,
        (bool)$view['can_publish']
    );
    $view['item_forms'][$itemId] = [
        'values' => $validated['values'],
        'errors' => $validated['errors'],
    ];

    if ($validated['errors'] !== []) {
        return $view;
    }

    try {
        $pdo->beginTransaction();
        $trustedItem = adminHomeWhyHidayathRepositoryFindItem(
            $pdo,
            $sectionId,
            $itemId
        );
        if (
            $trustedItem === null
            || (string)$trustedItem['item_key'] !== (string)$existingItem['item_key']
            || !in_array(
                (string)$trustedItem['item_key'],
                adminHomeWhyHidayathAllowedKeys(),
                true
            )
        ) {
            throw new RuntimeException('Why strength changed during update.');
        }

        $trustedTranslations =
            adminHomeWhyHidayathRepositoryItemTranslations($pdo, $itemId);
        if (!isset($trustedTranslations['en'], $trustedTranslations['ar'])) {
            throw new RuntimeException('Why strength translations are incomplete.');
        }

        adminHomeWhyHidayathRepositoryUpdateItem(
            $pdo,
            $sectionId,
            $itemId,
            $validated['record'],
            $administratorId
        );
        foreach (['en', 'ar'] as $languageCode) {
            adminHomeWhyHidayathRepositoryUpdateItemTranslation(
                $pdo,
                $itemId,
                $languageCode,
                $validated['translations'][$languageCode]
            );
        }
        $pdo->commit();

        adminFlashSet(
            'success',
            adminHomeWhyHidayathTranslations($language)['strength_updated']
        );
        adminRedirect(
            '/admin/home/why-hidayath/?lang=' . rawurlencode($language) . '#strength-' . $itemId,
            303
        );
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Admin Why strength save failed: ' . $exception->getMessage());
        $view['item_forms'][$itemId]['errors']['_form'] = 'save_failed';
    }

    return $view;
}
