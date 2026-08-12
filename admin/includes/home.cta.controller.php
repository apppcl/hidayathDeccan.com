<?php

declare(strict_types=1);

require_once __DIR__ . '/home.cta.service.php';

function adminHomeCtaController(
    PDO $pdo,
    array $administrator,
    string $language
): array {
    $view = adminHomeCtaBuildView($pdo);

    $view['can_edit'] = adminHasPermission($pdo, 'website.edit');
    $view['can_publish'] = adminHasPermission($pdo, 'website.publish');

    $view['form'] = [
        'values' => adminHomeCtaFormValues(
            is_array($view['section'] ?? null)
                ? $view['section']
                : [],
            is_array($view['translations'] ?? null)
                ? $view['translations']
                : []
        ),
        'errors' => [],
    ];

    if (
        !adminIsPostRequest()
        || ($_POST['cta_action'] ?? '') !== 'save_section'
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

    $section = is_array($view['section'] ?? null)
        ? $view['section']
        : [];

    $sectionId = (int)($section['id'] ?? 0);
    $administratorId = (int)($administrator['id'] ?? 0);

    if ($sectionId < 1 || $administratorId < 1) {
        throw new RuntimeException('CTA CMS identity is unavailable.');
    }

    $validated = adminHomeCtaValidate(
        $_POST,
        $section,
        (bool)$view['can_publish']
    );

    $view['form'] = [
        'values' => $validated['values'],
        'errors' => $validated['errors'],
    ];

    if ($validated['errors'] !== []) {
        return $view;
    }

    try {
        $pdo->beginTransaction();

        $trusted = adminHomeCtaRepositorySection($pdo, true);

        if (
            $trusted === null
            || (int)$trusted['id'] !== $sectionId
        ) {
            throw new RuntimeException(
                'CTA section changed during update.'
            );
        }

        if (
            !$view['can_publish']
            && (
                (int)$trusted['is_enabled']
                    !== (int)$section['is_enabled']
                || (string)$trusted['status']
                    !== (string)$section['status']
            )
        ) {
            throw new RuntimeException(
                'CTA publication state changed during update.'
            );
        }

        $translations =
            adminHomeCtaRepositoryTranslations(
                $pdo,
                $sectionId
            );

        if (
            !isset(
                $translations['en'],
                $translations['ar']
            )
        ) {
            throw new RuntimeException(
                'CTA translations are incomplete.'
            );
        }

        foreach (['en', 'ar'] as $languageCode) {
            adminHomeCtaRepositoryUpdateTranslation(
                $pdo,
                $sectionId,
                $languageCode,
                $validated['translations'][$languageCode]
            );
        }

        adminHomeCtaRepositoryUpdateSection(
            $pdo,
            $sectionId,
            $validated['section'],
            $administratorId
        );

        $pdo->commit();

        adminFlashSet(
            'success',
            adminHomeCtaTranslations($language)['updated']
        );

        adminRedirect(
            '/admin/home/call-to-action/?lang='
                . rawurlencode($language),
            303
        );
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log(
            'Admin CTA save failed: '
            . $exception->getMessage()
        );

        $view['form']['errors']['_form'] = 'save_failed';
    }

    return $view;
}
