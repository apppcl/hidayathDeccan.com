<?php

declare(strict_types=1);

require_once __DIR__ . '/home.location-reviews.service.php';

function adminHomeLocationReviewsController(PDO $pdo, array $administrator, string $language): array
{
    $view = adminHomeLocationReviewsBuildView($pdo);
    $view['can_edit'] = adminHasPermission($pdo, 'website.edit');
    $view['can_publish'] = adminHasPermission($pdo, 'website.publish');
    $view['form'] = [
        'values' => adminHomeLocationReviewsFormValues(
            is_array($view['section'] ?? null) ? $view['section'] : [],
            is_array($view['translations'] ?? null) ? $view['translations'] : []
        ),
        'errors' => [],
    ];

    if (!adminIsPostRequest() || ($_POST['location_reviews_action'] ?? '') !== 'save_section') {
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

    $section = $view['section'];
    $sectionId = (int)($section['id'] ?? 0);
    $administratorId = (int)($administrator['id'] ?? 0);
    if ($sectionId < 1 || $administratorId < 1) {
        throw new RuntimeException('Location Reviews CMS identity is unavailable.');
    }

    $validated = adminHomeLocationReviewsValidate($_POST, $section, (bool)$view['can_publish']);
    $view['form'] = ['values' => $validated['values'], 'errors' => $validated['errors']];
    if ($validated['errors'] !== []) {
        return $view;
    }

    try {
        $pdo->beginTransaction();
        $trusted = adminHomeLocationReviewsRepositorySection($pdo, true);
        if ($trusted === null || (int)$trusted['id'] !== $sectionId) {
            throw new RuntimeException('Location Reviews section changed during update.');
        }
        if (!$view['can_publish'] && (
            (int)$trusted['is_enabled'] !== (int)$section['is_enabled']
            || (string)$trusted['status'] !== (string)$section['status']
        )) {
            throw new RuntimeException('Location Reviews publication state changed during update.');
        }
        $translations = adminHomeLocationReviewsRepositoryTranslations($pdo, $sectionId);
        if (!isset($translations['en'], $translations['ar'])) {
            throw new RuntimeException('Location Reviews translations are incomplete.');
        }
        foreach (['en', 'ar'] as $languageCode) {
            adminHomeLocationReviewsRepositoryUpdateTranslation(
                $pdo,
                $sectionId,
                $languageCode,
                $validated['translations'][$languageCode]
            );
        }
        adminHomeLocationReviewsRepositoryUpdateSection(
            $pdo,
            $sectionId,
            $validated['section'],
            $administratorId
        );
        $pdo->commit();
        adminFlashSet('success', adminHomeLocationReviewsTranslations($language)['updated']);
        adminRedirect('/admin/home/location-reviews/?lang=' . rawurlencode($language), 303);
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Admin Location Reviews save failed: ' . $exception->getMessage());
        $view['form']['errors']['_form'] = 'save_failed';
    }

    return $view;
}
