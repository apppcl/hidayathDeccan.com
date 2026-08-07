<?php

declare(strict_types=1);

function adminEmployeeFormError(array $form, string $field): ?string
{
    $key = $form['errors'][$field] ?? null;

    return is_string($key) ? ($form['text'][$key] ?? null) : null;
}

function adminEmployeeFormFieldAttributes(
    array $form,
    string $field,
    bool $required = false
): string {
    $attributes = [];

    if ($required) {
        $attributes[] = 'required';
        $attributes[] = 'aria-required="true"';
    }

    if (isset($form['errors'][$field])) {
        $attributes[] = 'aria-invalid="true"';
        $attributes[] = 'aria-describedby="error-' . adminEscape($field) . '"';
    }

    return implode(' ', $attributes);
}

function adminRenderEmployeeTextField(
    array $form,
    string $field,
    string $type = 'text',
    ?int $maxlength = null,
    bool $required = false,
    string $direction = 'auto',
    bool $disabled = false
): void {
    $error = adminEmployeeFormError($form, $field);
    ?>
    <div class="admin-field">
        <label for="<?= adminEscape($field) ?>">
            <?= adminEscape($form['text'][$field]) ?>
            <?php if ($required): ?><span class="employee-required" aria-hidden="true">*</span><span class="visually-hidden"> (<?= adminEscape($form['text']['required']) ?>)</span><?php endif; ?>
        </label>
        <input id="<?= adminEscape($field) ?>" name="<?= adminEscape($field) ?>" type="<?= adminEscape($type) ?>" value="<?= adminEscape($form['values'][$field]) ?>" dir="<?= adminEscape($direction) ?>" <?= $maxlength !== null ? 'maxlength="' . $maxlength . '"' : '' ?> <?= $disabled ? 'disabled' : '' ?> <?= adminEmployeeFormFieldAttributes($form, $field, $required) ?>>
        <?php if ($error !== null): ?><p class="admin-field__error" id="error-<?= adminEscape($field) ?>"><?= adminEscape($error) ?></p><?php endif; ?>
    </div>
    <?php
}

function adminRenderEmployeeTextarea(
    array $form,
    string $field,
    string $direction = 'auto',
    ?int $maxlength = null
): void {
    $error = adminEmployeeFormError($form, $field);
    ?>
    <div class="admin-field employee-form-field--wide">
        <label for="<?= adminEscape($field) ?>"><?= adminEscape($form['text'][$field]) ?></label>
        <textarea id="<?= adminEscape($field) ?>" name="<?= adminEscape($field) ?>" dir="<?= adminEscape($direction) ?>" <?= $maxlength !== null ? 'maxlength="' . $maxlength . '"' : '' ?> <?= adminEmployeeFormFieldAttributes($form, $field) ?>><?= adminEscape($form['values'][$field]) ?></textarea>
        <?php if ($error !== null): ?><p class="admin-field__error" id="error-<?= adminEscape($field) ?>"><?= adminEscape($error) ?></p><?php endif; ?>
    </div>
    <?php
}

function adminRenderEmployeeForm(array $form, string $language): void
{
    $text = $form['text'];
    $title = $form['mode'] === 'create' ? $text['create_title'] : $text['edit_title'];
    $intro = $form['mode'] === 'create' ? $text['create_intro'] : $text['edit_intro'];
    $action = $form['mode'] === 'create'
        ? '/admin/employees/create.php?lang=' . rawurlencode($language)
        : '/admin/employees/edit.php?id=' . (int)$form['employee_id'] . '&amp;lang=' . rawurlencode($language);
    ?>
    <header class="employee-page-header employee-form-header">
        <div>
            <p class="employee-page-header__eyebrow"><?= adminEscape($text['identity']) ?></p>
            <h2><?= adminEscape($title) ?></h2>
            <p><?= adminEscape($intro) ?></p>
        </div>
        <a class="admin-button admin-button--ghost" href="/admin/employees/?lang=<?= adminEscape($language) ?>"><?= adminEscape($text['cancel']) ?></a>
    </header>

    <?php if ($form['errors'] !== []): ?>
        <section class="admin-alert admin-alert--danger employee-error-summary" role="alert" aria-labelledby="employee-error-heading">
            <div>
                <h3 id="employee-error-heading"><?= adminEscape($text['validation_heading']) ?></h3>
                <ul>
                    <?php foreach ($form['errors'] as $field => $errorKey): ?>
                        <li>
                            <?php if ($field !== '_form'): ?><a href="#<?= adminEscape($field) ?>"><?= adminEscape($text[$field] ?? $field) ?>:</a><?php endif; ?>
                            <?= adminEscape($text[$errorKey] ?? $text['save_failed']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
    <?php endif; ?>

    <form class="employee-form" method="post" action="<?= $action ?>" enctype="multipart/form-data" novalidate>
        <?= adminCsrfField() ?>

        <section class="employee-form-section" aria-labelledby="employee-identity-heading">
            <header><h3 id="employee-identity-heading"><?= adminEscape($text['identity']) ?></h3></header>
            <div class="employee-form-grid">
                <?php adminRenderEmployeeTextField($form, 'employee_code', 'text', 50, true, 'ltr'); ?>
                <?php adminRenderEmployeeTextField($form, 'public_slug', 'text', 190, true, 'ltr'); ?>
                <?php adminRenderEmployeeTextField($form, 'first_name_en', 'text', 100, true, 'ltr'); ?>
                <?php adminRenderEmployeeTextField($form, 'middle_name_en', 'text', 100, false, 'ltr'); ?>
                <?php adminRenderEmployeeTextField($form, 'last_name_en', 'text', 100, false, 'ltr'); ?>
                <?php adminRenderEmployeeTextField($form, 'display_name_en', 'text', 190, true, 'ltr'); ?>
                <?php adminRenderEmployeeTextField($form, 'display_name_ar', 'text', 190, false, 'rtl'); ?>
            </div>
        </section>

        <section class="employee-form-section" aria-labelledby="employee-organization-heading">
            <header><h3 id="employee-organization-heading"><?= adminEscape($text['organization']) ?></h3></header>
            <div class="employee-form-grid">
                <?php foreach (['department_id' => 'departments', 'designation_id' => 'designations'] as $field => $collection): ?>
                    <?php $error = adminEmployeeFormError($form, $field); ?>
                    <div class="admin-field">
                        <label for="<?= adminEscape($field) ?>"><?= adminEscape($text[$field]) ?></label>
                        <select id="<?= adminEscape($field) ?>" name="<?= adminEscape($field) ?>" <?= adminEmployeeFormFieldAttributes($form, $field) ?>>
                            <option value=""><?= adminEscape($text['choose_option']) ?></option>
                            <?php foreach ($form[$collection] as $option): ?>
                                <?php $name = adminEmployeeLocalizedValue($option, 'name', $language); ?>
                                <option value="<?= (int)$option['id'] ?>" <?= (string)$form['values'][$field] === (string)$option['id'] ? 'selected' : '' ?>><?= adminEscape($name) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($error !== null): ?><p class="admin-field__error" id="error-<?= adminEscape($field) ?>"><?= adminEscape($error) ?></p><?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <?php $managerError = adminEmployeeFormError($form, 'manager_employee_id'); ?>
                <div class="admin-field">
                    <label for="manager_employee_id"><?= adminEscape($text['manager_employee_id']) ?></label>
                    <select id="manager_employee_id" name="manager_employee_id" <?= adminEmployeeFormFieldAttributes($form, 'manager_employee_id') ?>>
                        <option value=""><?= adminEscape($text['no_manager']) ?></option>
                        <?php foreach ($form['managers'] as $manager): ?>
                            <?php $managerName = adminEmployeeLocalizedValue($manager, 'display_name', $language); ?>
                            <option value="<?= (int)$manager['id'] ?>" <?= (string)$form['values']['manager_employee_id'] === (string)$manager['id'] ? 'selected' : '' ?>><?= adminEscape($managerName . ' (' . $manager['employee_code'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($managerError !== null): ?><p class="admin-field__error" id="error-manager_employee_id"><?= adminEscape($managerError) ?></p><?php endif; ?>
                </div>

                <?php adminRenderEmployeeTextField($form, 'branch_name_en', 'text', 150, false, 'ltr'); ?>
                <?php adminRenderEmployeeTextField($form, 'branch_name_ar', 'text', 150, false, 'rtl'); ?>
            </div>
        </section>

        <section class="employee-form-section" aria-labelledby="employee-contact-heading">
            <header><h3 id="employee-contact-heading"><?= adminEscape($text['contact']) ?></h3></header>
            <div class="employee-form-grid">
                <?php adminRenderEmployeeTextField($form, 'work_email', 'email', 190, false, 'ltr'); ?>
                <?php adminRenderEmployeeTextField($form, 'mobile', 'tel', 50, false, 'ltr'); ?>
                <?php adminRenderEmployeeTextField($form, 'office_phone', 'tel', 50, false, 'ltr'); ?>
                <?php adminRenderEmployeeTextField($form, 'extension_number', 'text', 30, false, 'ltr'); ?>
                <?php adminRenderEmployeeTextField($form, 'whatsapp_number', 'tel', 50, false, 'ltr'); ?>
                <?php adminRenderEmployeeTextarea($form, 'office_address_en', 'ltr', 2000); ?>
                <?php adminRenderEmployeeTextarea($form, 'office_address_ar', 'rtl', 2000); ?>
            </div>
        </section>

        <section class="employee-form-section" aria-labelledby="employee-public-heading">
            <header><h3 id="employee-public-heading"><?= adminEscape($text['public_profile']) ?></h3></header>
            <div class="employee-form-grid">
                <?php foreach (['map_url', 'linkedin_url', 'facebook_url', 'instagram_url', 'x_url', 'website_url'] as $urlField): ?>
                    <?php adminRenderEmployeeTextField($form, $urlField, 'url', 500, false, 'ltr'); ?>
                <?php endforeach; ?>
                <?php adminRenderEmployeeTextarea($form, 'bio_en', 'ltr', 10000); ?>
                <?php adminRenderEmployeeTextarea($form, 'bio_ar', 'rtl', 10000); ?>
            </div>
        </section>

        <section class="employee-form-section" aria-labelledby="employee-photo-heading">
            <header><h3 id="employee-photo-heading"><?= adminEscape($text['photo']) ?></h3></header>
            <div class="employee-photo-field">
                <?php $currentPhoto = adminEmployeeSafePhotoUrl($form['existing']); ?>
                <?php if ($currentPhoto !== null): ?><img src="<?= adminEscape($currentPhoto) ?>" alt="<?= adminEscape($text['current_photo']) ?>" class="employee-form-photo"><?php endif; ?>
                <div class="admin-field">
                    <label for="photo"><?= adminEscape($text['photo']) ?></label>
                    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" <?= adminEmployeeFormFieldAttributes($form, 'photo') ?>>
                    <p class="admin-field__hint"><?= adminEscape($text['photo_hint']) ?></p>
                    <?php if (($photoError = adminEmployeeFormError($form, 'photo')) !== null): ?><p class="admin-field__error" id="error-photo"><?= adminEscape($photoError) ?></p><?php endif; ?>
                </div>
            </div>
        </section>

        <section class="employee-form-section" aria-labelledby="employee-visibility-heading">
            <header><h3 id="employee-visibility-heading"><?= adminEscape($text['visibility']) ?></h3></header>
            <?php if (!$form['can_publish']): ?><p class="employee-form-permission-note"><?= adminEscape($text['publish_permission_hint']) ?></p><?php endif; ?>
            <div class="employee-form-grid">
                <?php adminRenderEmployeeTextField($form, 'display_order', 'number', null, false, 'ltr'); ?>
                <?php adminRenderEmployeeTextField($form, 'homepage_display_order', 'number', null, false, 'ltr', !$form['can_publish']); ?>
                <div class="admin-field">
                    <label for="status"><?= adminEscape($text['status']) ?></label>
                    <select id="status" name="status" <?= !$form['can_publish'] ? 'disabled' : '' ?> <?= adminEmployeeFormFieldAttributes($form, 'status') ?>>
                        <?php foreach ($form['statuses'] as $status): ?>
                            <option value="<?= adminEscape($status) ?>" <?= $form['values']['status'] === $status ? 'selected' : '' ?>><?= adminEscape($status) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php adminRenderEmployeeTextField($form, 'published_at', 'datetime-local', null, false, 'ltr', !$form['can_publish']); ?>
                <?php foreach (['is_public', 'show_on_homepage'] as $booleanField): ?>
                    <div class="admin-field employee-switch-field">
                        <label class="admin-switch" for="<?= adminEscape($booleanField) ?>">
                            <input id="<?= adminEscape($booleanField) ?>" name="<?= adminEscape($booleanField) ?>" type="checkbox" value="1" <?= $form['values'][$booleanField] === '1' ? 'checked' : '' ?> <?= !$form['can_publish'] ? 'disabled' : '' ?>>
                            <span class="admin-switch__track" aria-hidden="true"></span>
                            <span><?= adminEscape($text[$booleanField]) ?></span>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <footer class="employee-form-actions">
            <button class="admin-button admin-button--primary" type="submit" name="save_action" value="list"><?= adminEscape($text['save']) ?></button>
            <button class="admin-button admin-button--secondary" type="submit" name="save_action" value="continue"><?= adminEscape($text['save_continue']) ?></button>
            <a class="admin-button admin-button--ghost" href="/admin/employees/?lang=<?= adminEscape($language) ?>"><?= adminEscape($text['cancel']) ?></a>
        </footer>
    </form>
    <?php
}
