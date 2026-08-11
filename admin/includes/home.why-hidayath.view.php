<?php

declare(strict_types=1);

function adminHomeWhyHidayathStatusText(string $status, array $text): string
{
    return match ($status) {
        'PUBLISHED' => $text['published'],
        'INACTIVE' => $text['inactive'],
        default => $text['draft'],
    };
}

function adminHomeWhyHidayathErrorText(string $code, array $text): string
{
    return match ($code) {
        'required' => $text['required'],
        'too_long' => $text['too_long'],
        'invalid' => $text['invalid'],
        'publish_permission_required' => $text['publish_permission_required'],
        default => $text['save_failed'],
    };
}

function adminHomeWhyHidayathRenderError(
    array $errors,
    string $field,
    array $text
): void {
    if (!isset($errors[$field])) {
        return;
    }
    ?>
    <p class="why-admin-error">
        <?= adminEscape(
            adminHomeWhyHidayathErrorText((string)$errors[$field], $text)
        ) ?>
    </p>
    <?php
}

function adminHomeWhyHidayathRenderSectionLanguage(
    string $languageCode,
    array $values,
    array $errors,
    array $text,
    bool $canEdit
): void {
    $isArabic = $languageCode === 'ar';
    $languageLabel = $isArabic ? $text['arabic'] : $text['english'];
    $fields = [
        'kicker' => ['label' => $text['kicker'], 'textarea' => false],
        'headline' => ['label' => $text['headline'], 'textarea' => false],
        'introduction' => ['label' => $text['introduction'], 'textarea' => true],
        'visual_eyebrow' => ['label' => $text['visual_eyebrow'], 'textarea' => false],
        'visual_label' => ['label' => $text['visual_label'], 'textarea' => false],
    ];
    ?>
    <section class="why-admin-language" dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">
        <header class="why-admin-language__header">
            <strong><?= adminEscape($languageLabel) ?></strong>
            <span><?= adminEscape(strtoupper($languageCode)) ?></span>
        </header>

        <?php foreach ($fields as $field => $configuration): ?>
            <?php $fieldId = 'why-section-' . $languageCode . '-' . $field; ?>
            <div class="why-admin-field">
                <label for="<?= adminEscape($fieldId) ?>">
                    <?= adminEscape((string)$configuration['label']) ?>
                </label>

                <?php if ($configuration['textarea']): ?>
                    <textarea
                        id="<?= adminEscape($fieldId) ?>"
                        name="section[<?= adminEscape($languageCode) ?>][<?= adminEscape($field) ?>]"
                        rows="5"
                        <?= $canEdit ? '' : 'disabled' ?>
                        <?= isset($errors[$field]) ? 'aria-invalid="true"' : '' ?>
                        required
                    ><?= adminEscape((string)($values[$field] ?? '')) ?></textarea>
                <?php else: ?>
                    <input
                        id="<?= adminEscape($fieldId) ?>"
                        type="text"
                        name="section[<?= adminEscape($languageCode) ?>][<?= adminEscape($field) ?>]"
                        value="<?= adminEscape((string)($values[$field] ?? '')) ?>"
                        <?= $canEdit ? '' : 'disabled' ?>
                        <?= isset($errors[$field]) ? 'aria-invalid="true"' : '' ?>
                        required
                    >
                <?php endif; ?>

                <?php adminHomeWhyHidayathRenderError($errors, $field, $text); ?>
            </div>
        <?php endforeach; ?>
    </section>
    <?php
}

function adminHomeWhyHidayathRenderStrengthLanguage(
    int $itemId,
    string $languageCode,
    array $values,
    array $errors,
    array $text,
    bool $canEdit
): void {
    $isArabic = $languageCode === 'ar';
    ?>
    <section class="why-admin-language" dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">
        <header class="why-admin-language__header">
            <strong><?= adminEscape($isArabic ? $text['arabic'] : $text['english']) ?></strong>
            <span><?= adminEscape(strtoupper($languageCode)) ?></span>
        </header>

        <div class="why-admin-field">
            <label for="why-strength-<?= $itemId ?>-<?= $languageCode ?>-title">
                <?= adminEscape($text['title']) ?>
            </label>
            <input
                id="why-strength-<?= $itemId ?>-<?= $languageCode ?>-title"
                type="text"
                name="translation[<?= adminEscape($languageCode) ?>][title]"
                value="<?= adminEscape((string)($values['title'] ?? '')) ?>"
                <?= $canEdit ? '' : 'disabled' ?>
                <?= isset($errors['title']) ? 'aria-invalid="true"' : '' ?>
                required
            >
            <?php adminHomeWhyHidayathRenderError($errors, 'title', $text); ?>
        </div>

        <div class="why-admin-field">
            <label for="why-strength-<?= $itemId ?>-<?= $languageCode ?>-description">
                <?= adminEscape($text['description']) ?>
            </label>
            <textarea
                id="why-strength-<?= $itemId ?>-<?= $languageCode ?>-description"
                name="translation[<?= adminEscape($languageCode) ?>][description]"
                rows="5"
                <?= $canEdit ? '' : 'disabled' ?>
                <?= isset($errors['description']) ? 'aria-invalid="true"' : '' ?>
                required
            ><?= adminEscape((string)($values['description'] ?? '')) ?></textarea>
            <?php adminHomeWhyHidayathRenderError($errors, 'description', $text); ?>
        </div>
    </section>
    <?php
}

function adminHomeWhyHidayathRenderView(
    array $view,
    array $text,
    string $language
): void {
    $canEdit = (bool)($view['can_edit'] ?? false);
    $canPublish = (bool)($view['can_publish'] ?? false);
    $summary = is_array($view['summary'] ?? null) ? $view['summary'] : [];
    $sectionForm = is_array($view['section_form'] ?? null)
        ? $view['section_form']
        : ['values' => [], 'errors' => []];
    $sectionValues = is_array($sectionForm['values'] ?? null)
        ? $sectionForm['values']
        : [];
    $sectionErrors = is_array($sectionForm['errors'] ?? null)
        ? $sectionForm['errors']
        : [];
    $itemForms = is_array($view['item_forms'] ?? null)
        ? $view['item_forms']
        : [];
    ?>
    <div class="why-admin">
        <header class="home-cms-hero why-admin__hero">
            <div class="home-cms-hero__content">
                <p class="home-cms-hero__eyebrow">Home CMS</p>
                <div class="home-cms-hero__title-row">
                    <h2><?= adminEscape($text['page_title']) ?></h2>
                </div>
                <p class="home-cms-hero__intro">
                    <?= adminEscape($text['page_description']) ?>
                </p>
            </div>
            <div class="why-admin__actions">
                <a class="admin-button" href="/admin/home/?lang=<?= rawurlencode($language) ?>">
                    <?= adminEscape(adminHomeTranslations($language)['home']) ?>
                </a>
                <a class="admin-button" href="/?lang=<?= rawurlencode($language) ?>#why-hidayath">
                    <?= adminEscape($text['page_title']) ?>
                </a>
            </div>
        </header>

        <section class="why-admin-summary" aria-label="<?= adminEscape($text['page_title']) ?>">
            <?php foreach (
                [
                    'translations' => 'translations',
                    'strengths' => 'strengths',
                    'enabled' => 'enabled',
                    'published' => 'published',
                ] as $summaryKey => $labelKey
            ): ?>
                <article>
                    <span><?= adminEscape($text[$labelKey]) ?></span>
                    <strong><?= (int)($summary[$summaryKey] ?? 0) ?></strong>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="why-admin-panel" id="section-content">
            <header class="why-admin-panel__header">
                <div>
                    <span><?= adminEscape($text['translations']) ?></span>
                    <h3><?= adminEscape($text['section_content']) ?></h3>
                    <p><?= adminEscape($text['section_description']) ?></p>
                </div>
                <?php if (!$canEdit): ?>
                    <strong class="why-admin-readonly"><?= adminEscape($text['read_only']) ?></strong>
                <?php endif; ?>
            </header>

            <form method="post" action="/admin/home/why-hidayath/?lang=<?= rawurlencode($language) ?>#section-content">
                <?= adminCsrfField() ?>
                <input type="hidden" name="why_action" value="save_section">

                <?php adminHomeWhyHidayathRenderError($sectionErrors, '_form', $text); ?>

                <div class="why-admin-language-grid">
                    <?php foreach (['en', 'ar'] as $languageCode): ?>
                        <?php
                        adminHomeWhyHidayathRenderSectionLanguage(
                            $languageCode,
                            is_array($sectionValues[$languageCode] ?? null)
                                ? $sectionValues[$languageCode]
                                : [],
                            is_array($sectionErrors[$languageCode] ?? null)
                                ? $sectionErrors[$languageCode]
                                : [],
                            $text,
                            $canEdit
                        );
                        ?>
                    <?php endforeach; ?>
                </div>

                <?php if ($canEdit): ?>
                    <footer class="why-admin-form-footer">
                        <button class="admin-button admin-button-primary" type="submit">
                            <?= adminEscape($text['save_section']) ?>
                        </button>
                    </footer>
                <?php endif; ?>
            </form>
        </section>

        <section class="why-admin-strengths">
            <header class="why-admin-strengths__header">
                <span><?= adminEscape($text['strengths']) ?></span>
                <h3><?= adminEscape($text['strengths']) ?></h3>
                <p><?= adminEscape($text['strengths_description']) ?></p>
            </header>

            <div class="why-admin-strength-list">
                <?php foreach (($view['items'] ?? []) as $item): ?>
                    <?php
                    $itemId = (int)($item['id'] ?? 0);
                    $form = is_array($itemForms[$itemId] ?? null)
                        ? $itemForms[$itemId]
                        : [
                            'values' => adminHomeWhyHidayathItemFormValues($item),
                            'errors' => [],
                        ];
                    $values = is_array($form['values'] ?? null) ? $form['values'] : [];
                    $errors = is_array($form['errors'] ?? null) ? $form['errors'] : [];
                    $status = (string)($values['status'] ?? 'DRAFT');
                    $itemKey = (string)($item['item_key'] ?? '');
                    ?>
                    <article class="why-admin-strength" id="strength-<?= $itemId ?>">
                        <form method="post" action="/admin/home/why-hidayath/?lang=<?= rawurlencode($language) ?>#strength-<?= $itemId ?>">
                            <?= adminCsrfField() ?>
                            <input type="hidden" name="why_action" value="save_strength">
                            <input type="hidden" name="item_id" value="<?= $itemId ?>">

                            <header class="why-admin-strength__header">
                                <div>
                                    <span class="why-admin-strength__order">
                                        <?= str_pad((string)((int)($item['display_order'] ?? 0) / 10), 2, '0', STR_PAD_LEFT) ?>
                                    </span>
                                    <div>
                                        <h4><?= adminEscape((string)($values['en']['title'] ?? $itemKey)) ?></h4>
                                        <code><?= adminEscape($itemKey) ?></code>
                                    </div>
                                </div>
                                <strong><?= adminEscape(adminHomeWhyHidayathStatusText($status, $text)) ?></strong>
                            </header>

                            <?php adminHomeWhyHidayathRenderError($errors, '_form', $text); ?>

                            <div class="why-admin-key">
                                <span><?= adminEscape($text['item_key']) ?></span>
                                <code><?= adminEscape($itemKey) ?></code>
                            </div>

                            <div class="why-admin-language-grid">
                                <?php foreach (['en', 'ar'] as $languageCode): ?>
                                    <?php
                                    adminHomeWhyHidayathRenderStrengthLanguage(
                                        $itemId,
                                        $languageCode,
                                        is_array($values[$languageCode] ?? null)
                                            ? $values[$languageCode]
                                            : [],
                                        is_array($errors['translation'][$languageCode] ?? null)
                                            ? $errors['translation'][$languageCode]
                                            : [],
                                        $text,
                                        $canEdit
                                    );
                                    ?>
                                <?php endforeach; ?>
                            </div>

                            <div class="why-admin-settings">
                                <div class="why-admin-field">
                                    <label for="why-strength-<?= $itemId ?>-order">
                                        <?= adminEscape($text['display_order']) ?>
                                    </label>
                                    <input
                                        id="why-strength-<?= $itemId ?>-order"
                                        type="number"
                                        name="display_order"
                                        min="0"
                                        max="100000"
                                        value="<?= (int)($values['display_order'] ?? 0) ?>"
                                        <?= $canEdit ? '' : 'disabled' ?>
                                        required
                                    >
                                    <?php adminHomeWhyHidayathRenderError($errors, 'display_order', $text); ?>
                                </div>

                                <div class="why-admin-field">
                                    <label for="why-strength-<?= $itemId ?>-status">
                                        <?= adminEscape($text['status']) ?>
                                    </label>
                                    <select
                                        id="why-strength-<?= $itemId ?>-status"
                                        name="status"
                                        <?= $canEdit ? '' : 'disabled' ?>
                                    >
                                        <?php foreach (adminHomeWhyHidayathAllowedStatuses() as $statusOption): ?>
                                            <option
                                                value="<?= adminEscape($statusOption) ?>"
                                                <?= $status === $statusOption ? 'selected' : '' ?>
                                                <?= (
                                                    $statusOption === 'PUBLISHED'
                                                    && $status !== 'PUBLISHED'
                                                    && !$canPublish
                                                ) ? 'disabled' : '' ?>
                                            >
                                                <?= adminEscape(adminHomeWhyHidayathStatusText($statusOption, $text)) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php adminHomeWhyHidayathRenderError($errors, 'status', $text); ?>
                                </div>

                                <label class="why-admin-enabled">
                                    <input
                                        type="checkbox"
                                        name="is_enabled"
                                        value="1"
                                        <?= (int)($values['is_enabled'] ?? 0) === 1 ? 'checked' : '' ?>
                                        <?= $canEdit ? '' : 'disabled' ?>
                                    >
                                    <span><?= adminEscape($text['enabled']) ?></span>
                                </label>
                            </div>

                            <?php if ($canEdit): ?>
                                <footer class="why-admin-form-footer">
                                    <button class="admin-button admin-button-primary" type="submit">
                                        <?= adminEscape($text['save_strength']) ?>
                                    </button>
                                </footer>
                            <?php endif; ?>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    <?php
}
