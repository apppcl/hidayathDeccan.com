<?php

declare(strict_types=1);

require_once __DIR__ . '/home.team.service.php';

function adminHomeTeamController(
    PDO $pdo,
    array $administrator,
    string $language
): array {
    $canViewEmployees = adminHasPermission($pdo, 'employees.view');
    $view = adminHomeTeamBuildView($pdo, $canViewEmployees, $language);
    $view['can_edit'] = adminHasPermission($pdo, 'website.edit');
    $view['can_publish'] = adminHasPermission($pdo, 'website.publish');
    $view['can_view_employees'] = $canViewEmployees;
    $view['can_manage_employees'] = $canViewEmployees
        && adminHasPermission($pdo, 'employees.manage');
    $view['form'] = [
        'values' => adminHomeTeamFormValues(
            is_array($view['section'] ?? null) ? $view['section'] : [],
            is_array($view['translations'] ?? null) ? $view['translations'] : []
        ),
        'errors' => [],
    ];

    if (!adminIsPostRequest()) {
        return $view;
    }

    if (($_POST['team_action'] ?? '') !== 'save_section') {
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
        throw new RuntimeException('Team CMS identity is unavailable.');
    }

    $validated = adminHomeTeamValidate(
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
        $trustedSection = adminHomeTeamRepositorySection($pdo, true);
        if (
            $trustedSection === null
            || (int)$trustedSection['id'] !== $sectionId
        ) {
            throw new RuntimeException('Team section changed during update.');
        }
        if (
            !$view['can_publish']
            && (
                (int)$trustedSection['is_enabled'] !== (int)$section['is_enabled']
                || (string)$trustedSection['status'] !== (string)$section['status']
            )
        ) {
            throw new RuntimeException('Team publication state changed during update.');
        }

        $trustedTranslations = adminHomeTeamRepositoryTranslations(
            $pdo,
            $sectionId
        );
        if (!isset($trustedTranslations['en'], $trustedTranslations['ar'])) {
            throw new RuntimeException('Team section translations are incomplete.');
        }

        foreach (['en', 'ar'] as $languageCode) {
            adminHomeTeamRepositoryUpdateTranslation(
                $pdo,
                $sectionId,
                $languageCode,
                $validated['translations'][$languageCode]
            );
        }
        adminHomeTeamRepositoryUpdateSection(
            $pdo,
            $sectionId,
            $validated['section'],
            $administratorId
        );
        $pdo->commit();

        adminFlashSet(
            'success',
            adminHomeTeamTranslations($language)['updated']
        );
        adminRedirect(
            '/admin/home/team/?lang=' . rawurlencode($language),
            303
        );
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log('Admin Team section save failed: ' . $exception->getMessage());
        $view['form']['errors']['_form'] = 'save_failed';
    }

    return $view;
}
