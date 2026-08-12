<?php

declare(strict_types=1);

function adminHomeTeamStatusText(string $status, array $text): string
{
    return match ($status) {
        'PUBLISHED' => $text['published'],
        'INACTIVE' => $text['inactive'],
        default => $text['draft'],
    };
}

function adminHomeTeamStatusVariant(string $status): string
{
    return match ($status) {
        'PUBLISHED' => 'success',
        'DRAFT' => 'warning',
        default => 'neutral',
    };
}

function adminHomeTeamErrorText(string $code, array $text): string
{
    return match ($code) {
        'required' => $text['required'],
        'too_long' => $text['too_long'],
        'invalid' => $text['invalid'],
        'publish_permission_required' => $text['publish_permission_required'],
        default => $text['save_failed'],
    };
}

function adminHomeTeamRenderError(
    array $errors,
    string $field,
    array $text
): void {
    if (!isset($errors[$field])) {
        return;
    }
    ?>
    <p class="team-admin-error">
        <?= adminEscape(adminHomeTeamErrorText((string)$errors[$field], $text)) ?>
    </p>
    <?php
}

function adminHomeTeamRenderLanguageFields(
    string $languageCode,
    array $values,
    array $errors,
    array $text,
    bool $canEdit
): void {
    $isArabic = $languageCode === 'ar';
    ?>
    <section class="team-admin-language" dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">
        <header class="team-admin-language__header">
            <strong><?= adminEscape($isArabic ? $text['arabic'] : $text['english']) ?></strong>
            <span><?= adminEscape(strtoupper($languageCode)) ?></span>
        </header>

        <?php foreach (
            [
                'kicker' => ['label' => $text['kicker'], 'textarea' => false],
                'heading' => ['label' => $text['heading'], 'textarea' => false],
                'description' => ['label' => $text['description'], 'textarea' => true],
            ] as $field => $configuration
        ): ?>
            <?php $fieldId = 'team-' . $languageCode . '-' . $field; ?>
            <div class="team-admin-field">
                <label for="<?= adminEscape($fieldId) ?>">
                    <?= adminEscape((string)$configuration['label']) ?>
                </label>
                <?php if ($configuration['textarea']): ?>
                    <textarea
                        id="<?= adminEscape($fieldId) ?>"
                        name="translations[<?= adminEscape($languageCode) ?>][<?= adminEscape($field) ?>]"
                        rows="5"
                        maxlength="500"
                        required
                        <?= $canEdit ? '' : 'disabled' ?>
                        <?= isset($errors[$field]) ? 'aria-invalid="true"' : '' ?>
                    ><?= adminEscape((string)($values[$field] ?? '')) ?></textarea>
                <?php else: ?>
                    <input
                        id="<?= adminEscape($fieldId) ?>"
                        type="text"
                        name="translations[<?= adminEscape($languageCode) ?>][<?= adminEscape($field) ?>]"
                        value="<?= adminEscape((string)($values[$field] ?? '')) ?>"
                        maxlength="<?= $field === 'kicker' ? '255' : '500' ?>"
                        required
                        <?= $canEdit ? '' : 'disabled' ?>
                        <?= isset($errors[$field]) ? 'aria-invalid="true"' : '' ?>
                    >
                <?php endif; ?>
                <?php adminHomeTeamRenderError($errors, $field, $text); ?>
            </div>
        <?php endforeach; ?>
    </section>
    <?php
}

function adminHomeTeamRenderView(
    array $view,
    array $text,
    string $language
): void {
    $section = is_array($view['section'] ?? null) ? $view['section'] : [];
    $form = is_array($view['form'] ?? null)
        ? $view['form']
        : ['values' => [], 'errors' => []];
    $values = is_array($form['values'] ?? null) ? $form['values'] : [];
    $errors = is_array($form['errors'] ?? null) ? $form['errors'] : [];
    $translationValues = is_array($values['translations'] ?? null)
        ? $values['translations']
        : [];
    $translationErrors = is_array($errors['translations'] ?? null)
        ? $errors['translations']
        : [];
    $summary = is_array($view['summary'] ?? null) ? $view['summary'] : [];
    $employees = is_array($view['employees'] ?? null) ? $view['employees'] : [];
    $canEdit = (bool)($view['can_edit'] ?? false);
    $canPublish = (bool)($view['can_publish'] ?? false);
    $canViewEmployees = (bool)($view['can_view_employees'] ?? false);
    $canManageEmployees = (bool)($view['can_manage_employees'] ?? false);
    $status = (string)($values['status'] ?? $section['status'] ?? 'DRAFT');
    $enabled = (int)($values['is_enabled'] ?? $section['is_enabled'] ?? 0) === 1;
    ?>
    <div class="team-admin">
        <header class="home-cms-hero team-admin__hero">
            <div class="home-cms-hero__content">
                <p class="home-cms-hero__eyebrow"><?= adminEscape($text['home_cms']) ?></p>
                <div class="home-cms-hero__title-row">
                    <h2><?= adminEscape($text['page_title']) ?></h2>
                    <?php adminRenderBadge(
                        adminHomeTeamStatusText($status, $text),
                        adminHomeTeamStatusVariant($status)
                    ); ?>
                    <?php adminRenderBadge(
                        $enabled ? $text['enabled'] : $text['disabled'],
                        $enabled ? 'success' : 'neutral'
                    ); ?>
                </div>
                <p class="home-cms-hero__intro"><?= adminEscape($text['page_description']) ?></p>
            </div>
            <div class="team-admin__actions">
                <a class="admin-button" href="/admin/home/?lang=<?= rawurlencode($language) ?>">
                    <?= adminEscape($text['back_home']) ?>
                </a>
                <a class="admin-button admin-button--primary" href="/?lang=<?= rawurlencode($language) ?>#team" target="_blank" rel="noopener noreferrer">
                    <?= adminEscape($text['view_section']) ?>
                </a>
            </div>
        </header>

        <section class="team-admin-summary" aria-label="<?= adminEscape($text['page_title']) ?>">
            <?php foreach (
                [
                    'eligible_employees' => $text['eligible_employees'],
                    'missing_arabic_names' => $text['missing_arabic_names'],
                    'missing_photos' => $text['missing_photos'],
                    'configured_limit' => $text['configured_limit'],
                ] as $summaryKey => $label
            ): ?>
                <?php $summaryValue = $summary[$summaryKey] ?? null; ?>
                <article>
                    <span><?= adminEscape($label) ?></span>
                    <strong>
                        <?php if ($summaryValue === null): ?>
                            —
                        <?php elseif ($summaryKey === 'configured_limit' && (int)$summaryValue === 0): ?>
                            <?= adminEscape($text['unlimited']) ?>
                        <?php else: ?>
                            <?= (int)$summaryValue ?>
                        <?php endif; ?>
                    </strong>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="team-admin-panel" id="section-content">
            <header class="team-admin-panel__header">
                <div>
                    <span><?= adminEscape($text['page_title']) ?></span>
                    <h3><?= adminEscape($text['section_content']) ?></h3>
                    <p><?= adminEscape($text['section_description']) ?></p>
                </div>
                <?php if (!$canEdit): ?>
                    <strong class="team-admin-readonly"><?= adminEscape($text['read_only']) ?></strong>
                <?php elseif (!$canPublish): ?>
                    <strong class="team-admin-readonly"><?= adminEscape($text['publish_read_only']) ?></strong>
                <?php endif; ?>
            </header>

            <form method="post" action="/admin/home/team/?lang=<?= rawurlencode($language) ?>#section-content">
                <?= adminCsrfField() ?>
                <input type="hidden" name="team_action" value="save_section">
                <?php adminHomeTeamRenderError($errors, '_form', $text); ?>

                <div class="team-admin-language-grid">
                    <?php foreach (['en', 'ar'] as $languageCode): ?>
                        <?php adminHomeTeamRenderLanguageFields(
                            $languageCode,
                            is_array($translationValues[$languageCode] ?? null)
                                ? $translationValues[$languageCode]
                                : [],
                            is_array($translationErrors[$languageCode] ?? null)
                                ? $translationErrors[$languageCode]
                                : [],
                            $text,
                            $canEdit
                        ); ?>
                    <?php endforeach; ?>
                </div>

                <div class="team-admin-settings">
                    <div>
                        <label class="team-admin-enabled" for="team-enabled">
                            <input
                                id="team-enabled"
                                type="checkbox"
                                name="is_enabled"
                                value="1"
                                <?= $enabled ? 'checked' : '' ?>
                                <?= $canEdit && $canPublish ? '' : 'disabled' ?>
                            >
                            <span><?= adminEscape($text['enabled']) ?></span>
                        </label>
                        <?php adminHomeTeamRenderError($errors, 'is_enabled', $text); ?>
                    </div>

                    <div class="team-admin-field">
                        <label for="team-status"><?= adminEscape($text['status']) ?></label>
                        <select
                            id="team-status"
                            name="status"
                            <?= $canEdit && $canPublish ? '' : 'disabled' ?>
                            <?= isset($errors['status']) ? 'aria-invalid="true"' : '' ?>
                        >
                            <?php foreach (['DRAFT', 'PUBLISHED', 'INACTIVE'] as $statusOption): ?>
                                <option value="<?= adminEscape($statusOption) ?>" <?= $status === $statusOption ? 'selected' : '' ?>>
                                    <?= adminEscape(adminHomeTeamStatusText($statusOption, $text)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php adminHomeTeamRenderError($errors, 'status', $text); ?>
                    </div>

                    <div class="team-admin-field">
                        <label for="team-display-limit"><?= adminEscape($text['display_limit']) ?></label>
                        <input
                            id="team-display-limit"
                            type="number"
                            name="display_limit"
                            value="<?= (int)($values['display_limit'] ?? 0) ?>"
                            min="0"
                            max="50"
                            step="1"
                            required
                            <?= $canEdit ? '' : 'disabled' ?>
                            <?= isset($errors['display_limit']) ? 'aria-invalid="true"' : '' ?>
                        >
                        <small><?= adminEscape($text['display_limit_hint']) ?></small>
                        <?php adminHomeTeamRenderError($errors, 'display_limit', $text); ?>
                    </div>

                    <div class="team-admin-field">
                        <label for="team-carousel-speed"><?= adminEscape($text['carousel_speed']) ?></label>
                        <select
                            id="team-carousel-speed"
                            name="carousel_speed"
                            <?= $canEdit ? '' : 'disabled' ?>
                            <?= isset($errors['carousel_speed']) ? 'aria-invalid="true"' : '' ?>
                        >
                            <?php foreach ([1, 2, 3, 4, 5] as $speedOption): ?>
                                <option value="<?= (int)$speedOption ?>" <?= ((int)($values['carousel_speed'] ?? 3) === $speedOption) ? 'selected' : '' ?>>
                                    <?= adminEscape($text['carousel_speed_' . (string)$speedOption]) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small><?= adminEscape($text['carousel_speed_hint']) ?></small>
                        <?php adminHomeTeamRenderError($errors, 'carousel_speed', $text); ?>
                    </div>
                </div>

                <?php if ($canEdit): ?>
                    <footer class="team-admin-form-footer">
                        <button class="admin-button admin-button--primary" type="submit">
                            <?= adminEscape($text['save']) ?>
                        </button>
                    </footer>
                <?php endif; ?>
            </form>
        </section>

        <section class="team-admin-panel">
            <header class="team-admin-panel__header">
                <div>
                    <span><?= adminEscape($text['eligible_employees']) ?></span>
                    <h3><?= adminEscape($text['employee_preview']) ?></h3>
                    <p><?= adminEscape($text['employee_preview_description']) ?></p>
                </div>
                <?php if ($canViewEmployees): ?>
                    <a class="admin-button" href="/admin/employees/?show_on_homepage=1&amp;lang=<?= rawurlencode($language) ?>">
                        <?= adminEscape($text['manage_employees']) ?>
                    </a>
                <?php endif; ?>
            </header>

            <?php if (!$canViewEmployees): ?>
                <p class="team-admin-notice"><?= adminEscape($text['employee_preview_denied']) ?></p>
            <?php elseif ($employees === []): ?>
                <p class="team-admin-notice"><?= adminEscape($text['no_employees']) ?></p>
            <?php else: ?>
                <div class="team-admin-employee-list">
                    <?php foreach ($employees as $employee): ?>
                        <?php
                        $name = adminEmployeeLocalizedValue($employee, 'display_name', $language);
                        $secondaryName = $language === 'ar'
                            ? trim((string)($employee['display_name_en'] ?? ''))
                            : trim((string)($employee['display_name_ar'] ?? ''));
                        $designation = adminEmployeeLocalizedValue($employee, 'designation_name', $language);
                        $department = adminEmployeeLocalizedValue($employee, 'department_name', $language);
                        $photoUrl = is_string($employee['photo_url'] ?? null)
                            ? $employee['photo_url']
                            : '';
                        $profileUrl = is_string($employee['profile_url'] ?? null)
                            ? $employee['profile_url']
                            : '';
                        ?>
                        <article class="team-admin-employee">
                            <div class="team-admin-employee__photo">
                                <?php if ($photoUrl !== ''): ?>
                                    <img src="<?= adminEscape($photoUrl) ?>" alt="<?= adminEscape($name) ?>" loading="lazy" decoding="async">
                                <?php else: ?>
                                    <span aria-hidden="true"><?= adminEscape(adminEmployeeInitials($name)) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="team-admin-employee__content">
                                <header>
                                    <div>
                                        <h4 dir="auto"><?= adminEscape($name) ?></h4>
                                        <?php if ($secondaryName !== '' && $secondaryName !== $name): ?>
                                            <p dir="auto"><?= adminEscape($secondaryName) ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <strong><?= adminEscape($text['homepage_order']) ?>: <?= (int)$employee['homepage_display_order'] ?></strong>
                                </header>
                                <dl>
                                    <div><dt><?= adminEscape($text['designation']) ?></dt><dd><?= adminEscape($designation !== '' ? $designation : $text['not_available']) ?></dd></div>
                                    <div><dt><?= adminEscape($text['department']) ?></dt><dd><?= adminEscape($department !== '' ? $department : $text['not_available']) ?></dd></div>
                                </dl>
                                <footer>
                                    <?php adminRenderBadge(
                                        $profileUrl !== '' ? $text['profile_available'] : $text['profile_unavailable'],
                                        $profileUrl !== '' ? 'success' : 'neutral'
                                    ); ?>
                                    <?php if ($profileUrl !== ''): ?>
                                        <a href="<?= adminEscape($profileUrl) ?>" target="_blank" rel="noopener noreferrer"><?= adminEscape($text['open_profile']) ?></a>
                                    <?php endif; ?>
                                    <?php if ($canManageEmployees): ?>
                                        <a href="/admin/employees/edit.php?id=<?= (int)$employee['id'] ?>&amp;lang=<?= rawurlencode($language) ?>"><?= adminEscape($text['edit_employee']) ?></a>
                                    <?php endif; ?>
                                </footer>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
    <?php
}
