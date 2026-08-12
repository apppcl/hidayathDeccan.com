<?php

declare(strict_types=1);

function adminHomeCtaErrorText(string $code, array $text): string
{
    return match ($code) {
        'required' => $text['required'],
        'too_long' => $text['too_long'],
        'invalid' => $text['invalid'],
        'publish_permission_required' => $text['publish_permission_required'],
        default => $text['save_failed'],
    };
}

function adminHomeCtaRenderError(
    array $errors,
    string $field,
    array $text
): void {
    if (!isset($errors[$field])) {
        return;
    }
    ?>
    <p class="cta-admin__error">
        <?= adminEscape(
            adminHomeCtaErrorText(
                (string)$errors[$field],
                $text
            )
        ) ?>
    </p>
    <?php
}

function adminHomeCtaRenderLanguageFields(
    string $languageCode,
    array $values,
    array $errors,
    array $text,
    bool $canEdit
): void {
    $isArabic = $languageCode === 'ar';

    $fields = [
        'kicker' => [
            'label' => $text['kicker'],
            'type' => 'text',
            'maxlength' => 255,
        ],
        'heading' => [
            'label' => $text['heading'],
            'type' => 'text',
            'maxlength' => 500,
        ],
        'description' => [
            'label' => $text['body'],
            'type' => 'textarea',
            'maxlength' => 2000,
        ],
        'primary_label' => [
            'label' => $text['primary_cta_label'],
            'type' => 'text',
            'maxlength' => 255,
        ],
        'primary_url' => [
            'label' => $text['primary_cta_url'],
            'type' => 'text',
            'maxlength' => 500,
        ],
        'secondary_label' => [
            'label' => $text['secondary_cta_label'],
            'type' => 'text',
            'maxlength' => 255,
        ],
        'secondary_url' => [
            'label' => $text['secondary_cta_url'],
            'type' => 'text',
            'maxlength' => 500,
        ],
    ];
    ?>
    <section
        class="cta-admin__language"
        dir="<?= $isArabic ? 'rtl' : 'ltr' ?>"
    >
        <header class="cta-admin__language-header">
            <div>
                <strong>
                    <?= adminEscape(
                        $isArabic
                            ? $text['arabic']
                            : $text['english']
                    ) ?>
                </strong>
                <span>
                    <?= adminEscape(strtoupper($languageCode)) ?>
                </span>
            </div>
        </header>

        <?php foreach ($fields as $field => $configuration): ?>
            <?php
            $id = 'cta-' . $languageCode . '-' . $field;
            $hasError = isset($errors[$field]);
            ?>
            <div class="cta-admin__field">
                <label for="<?= adminEscape($id) ?>">
                    <?= adminEscape(
                        (string)$configuration['label']
                    ) ?>
                </label>

                <?php if ($configuration['type'] === 'textarea'): ?>
                    <textarea
                        id="<?= adminEscape($id) ?>"
                        name="translation[<?= adminEscape($languageCode) ?>][<?= adminEscape($field) ?>]"
                        rows="5"
                        maxlength="<?= (int)$configuration['maxlength'] ?>"
                        <?= $canEdit ? '' : 'disabled' ?>
                        <?= $hasError ? 'aria-invalid="true"' : '' ?>
                        required
                    ><?= adminEscape(
                        (string)($values[$field] ?? '')
                    ) ?></textarea>
                <?php else: ?>
                    <input
                        id="<?= adminEscape($id) ?>"
                        type="text"
                        name="translation[<?= adminEscape($languageCode) ?>][<?= adminEscape($field) ?>]"
                        value="<?= adminEscape(
                            (string)($values[$field] ?? '')
                        ) ?>"
                        maxlength="<?= (int)$configuration['maxlength'] ?>"
                        <?= $canEdit ? '' : 'disabled' ?>
                        <?= $hasError ? 'aria-invalid="true"' : '' ?>
                        required
                    >
                <?php endif; ?>

                <?php
                adminHomeCtaRenderError(
                    $errors,
                    $field,
                    $text
                );
                ?>
            </div>
        <?php endforeach; ?>
    </section>
    <?php
}

function adminHomeCtaRenderView(
    array $view,
    array $text,
    string $language
): void {
    $section = is_array($view['section'] ?? null)
        ? $view['section']
        : [];

    $form = is_array($view['form'] ?? null)
        ? $view['form']
        : [];

    $values = is_array($form['values'] ?? null)
        ? $form['values']
        : [];

    $errors = is_array($form['errors'] ?? null)
        ? $form['errors']
        : [];

    $summary = is_array($view['summary'] ?? null)
        ? $view['summary']
        : [];

    $canEdit = (bool)($view['can_edit'] ?? false);
    $canPublish = (bool)($view['can_publish'] ?? false);

    $status = (string)(
        $values['status']
        ?? $section['status']
        ?? 'DRAFT'
    );

    $enabled = (int)(
        $values['is_enabled']
        ?? $section['is_enabled']
        ?? 0
    ) === 1;

    $socialFields = [
        'linkedin_url',
        'x_url',
        'instagram_url',
        'facebook_url',
        'youtube_url',
    ];
    ?>
    <div class="cta-admin">

        <header class="home-cms-hero cta-admin__hero">
            <div class="home-cms-hero__content">
                <p class="home-cms-hero__eyebrow">
                    <?= adminEscape($text['home_cms']) ?>
                </p>

                <div class="home-cms-hero__title-row">
                    <h2>
                        <?= adminEscape($text['page_title']) ?>
                    </h2>

                    <?php
                    adminRenderBadge(
                        $status === 'PUBLISHED'
                            ? $text['published']
                            : (
                                $status === 'INACTIVE'
                                    ? $text['inactive']
                                    : $text['draft']
                            ),
                        $status === 'PUBLISHED'
                            ? 'success'
                            : (
                                $status === 'DRAFT'
                                    ? 'warning'
                                    : 'neutral'
                            )
                    );

                    adminRenderBadge(
                        $enabled
                            ? $text['enabled']
                            : $text['disabled'],
                        $enabled
                            ? 'success'
                            : 'neutral'
                    );
                    ?>
                </div>

                <p class="home-cms-hero__intro">
                    <?= adminEscape(
                        $text['page_description']
                    ) ?>
                </p>
            </div>

            <div class="cta-admin__actions">
                <a
                    class="admin-button"
                    href="/admin/home/?lang=<?= rawurlencode($language) ?>"
                >
                    <?= adminEscape($text['back_home']) ?>
                </a>

                <a
                    class="admin-button admin-button--primary"
                    href="/?lang=<?= rawurlencode($language) ?>#call-to-action"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <?= adminEscape($text['view_section']) ?>
                </a>
            </div>
        </header>

        <section
            class="cta-admin__summary"
            aria-label="<?= adminEscape($text['page_title']) ?>"
        >
            <article>
                <span>
                    <?= adminEscape($text['translations']) ?>
                </span>
                <strong>
                    <?= (int)($summary['translations'] ?? 0) ?>
                </strong>
            </article>

            <article>
                <span>
                    <?= adminEscape($text['contact_channels']) ?>
                </span>
                <strong>
                    <?= (int)($summary['contact_channels'] ?? 0) ?>
                </strong>
            </article>

            <article>
                <span>
                    <?= adminEscape($text['social_channels']) ?>
                </span>
                <strong>
                    <?= (int)($summary['social_channels'] ?? 0) ?>
                </strong>
            </article>

            <article>
                <span>
                    <?= adminEscape($text['status']) ?>
                </span>
                <strong>
                    <?= adminEscape($status) ?>
                </strong>
            </article>
        </section>

        <form
            class="cta-admin__panel"
            method="post"
            action="/admin/home/call-to-action/?lang=<?= rawurlencode($language) ?>#section-content"
            id="section-content"
        >
            <?= adminCsrfField() ?>

            <input
                type="hidden"
                name="cta_action"
                value="save_section"
            >

            <?php
            adminHomeCtaRenderError(
                $errors,
                '_form',
                $text
            );
            ?>

            <header class="cta-admin__panel-header">
                <div>
                    <span>
                        <?= adminEscape($text['translations']) ?>
                    </span>
                    <h3>
                        <?= adminEscape($text['section_content']) ?>
                    </h3>
                    <p>
                        <?= adminEscape(
                            $text['section_description']
                        ) ?>
                    </p>
                </div>

                <?php if (!$canEdit): ?>
                    <strong class="cta-admin__readonly">
                        <?= adminEscape($text['read_only']) ?>
                    </strong>
                <?php elseif (!$canPublish): ?>
                    <strong class="cta-admin__readonly">
                        <?= adminEscape(
                            $text['publish_read_only']
                        ) ?>
                    </strong>
                <?php endif; ?>
            </header>

            <div class="cta-admin__language-grid">
                <?php foreach (['en', 'ar'] as $languageCode): ?>
                    <?php
                    adminHomeCtaRenderLanguageFields(
                        $languageCode,
                        is_array(
                            $values[$languageCode]
                                ?? null
                        )
                            ? $values[$languageCode]
                            : [],
                        is_array(
                            $errors['translation'][$languageCode]
                                ?? null
                        )
                            ? $errors['translation'][$languageCode]
                            : [],
                        $text,
                        $canEdit
                    );
                    ?>
                <?php endforeach; ?>
            </div>

            <section class="cta-admin__configuration">
                <header class="cta-admin__section-heading">
                    <span>
                        <?= adminEscape($text['communication']) ?>
                    </span>
                    <h3>
                        <?= adminEscape($text['contact_channels']) ?>
                    </h3>
                    <p>
                        <?= adminEscape(
                            $text['contact_description']
                        ) ?>
                    </p>
                </header>

                <div class="cta-admin__field-grid">
                    <div class="cta-admin__field">
                        <label for="cta-phone">
                            <?= adminEscape($text['phone']) ?>
                        </label>

                        <input
                            id="cta-phone"
                            type="tel"
                            name="phone"
                            value="<?= adminEscape(
                                (string)($values['phone'] ?? '')
                            ) ?>"
                            maxlength="50"
                            dir="ltr"
                            <?= $canEdit ? '' : 'disabled' ?>
                        >

                        <small>
                            <?= adminEscape(
                                $text['phone_hint']
                            ) ?>
                        </small>

                        <?php
                        adminHomeCtaRenderError(
                            $errors,
                            'phone',
                            $text
                        );
                        ?>
                    </div>

                    <div class="cta-admin__field">
                        <label for="cta-whatsapp">
                            <?= adminEscape($text['whatsapp']) ?>
                        </label>

                        <input
                            id="cta-whatsapp"
                            type="tel"
                            name="whatsapp"
                            value="<?= adminEscape(
                                (string)($values['whatsapp'] ?? '')
                            ) ?>"
                            maxlength="50"
                            dir="ltr"
                            <?= $canEdit ? '' : 'disabled' ?>
                        >

                        <small>
                            <?= adminEscape(
                                $text['whatsapp_hint']
                            ) ?>
                        </small>

                        <?php
                        adminHomeCtaRenderError(
                            $errors,
                            'whatsapp',
                            $text
                        );
                        ?>
                    </div>
                </div>
            </section>

            <section class="cta-admin__configuration">
                <header class="cta-admin__section-heading">
                    <span>
                        <?= adminEscape($text['social_media']) ?>
                    </span>
                    <h3>
                        <?= adminEscape($text['social_channels']) ?>
                    </h3>
                    <p>
                        <?= adminEscape(
                            $text['social_description']
                        ) ?>
                    </p>
                </header>

                <div class="cta-admin__field-grid">
                    <?php foreach ($socialFields as $field): ?>
                        <div class="cta-admin__field">
                            <label for="cta-<?= adminEscape($field) ?>">
                                <?= adminEscape($text[$field]) ?>
                            </label>

                            <input
                                id="cta-<?= adminEscape($field) ?>"
                                type="url"
                                name="<?= adminEscape($field) ?>"
                                value="<?= adminEscape(
                                    (string)($values[$field] ?? '')
                                ) ?>"
                                maxlength="500"
                                dir="ltr"
                                placeholder="https://"
                                <?= $canEdit ? '' : 'disabled' ?>
                            >

                            <?php
                            adminHomeCtaRenderError(
                                $errors,
                                $field,
                                $text
                            );
                            ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="cta-admin__configuration">
                <header class="cta-admin__section-heading">
                    <span>
                        <?= adminEscape($text['publication']) ?>
                    </span>
                    <h3>
                        <?= adminEscape($text['visibility']) ?>
                    </h3>
                    <p>
                        <?= adminEscape(
                            $text['publication_description']
                        ) ?>
                    </p>
                </header>

                <div class="cta-admin__field-grid">
                    <div class="cta-admin__field">
                        <label for="cta-status">
                            <?= adminEscape($text['status']) ?>
                        </label>

                        <select
                            id="cta-status"
                            name="status"
                            <?= $canEdit && $canPublish
                                ? ''
                                : 'disabled' ?>
                        >
                            <?php foreach (
                                [
                                    'DRAFT' => $text['draft'],
                                    'PUBLISHED' => $text['published'],
                                    'INACTIVE' => $text['inactive'],
                                ] as $value => $label
                            ): ?>
                                <option
                                    value="<?= adminEscape($value) ?>"
                                    <?= $status === $value
                                        ? 'selected'
                                        : '' ?>
                                >
                                    <?= adminEscape($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <?php
                        adminHomeCtaRenderError(
                            $errors,
                            'status',
                            $text
                        );
                        ?>
                    </div>

                    <div class="cta-admin__field">
                        <span class="cta-admin__field-label">
                            <?= adminEscape($text['enabled']) ?>
                        </span>

                        <label
                            class="admin-switch cta-admin__switch"
                            for="cta-enabled"
                        >
                            <input
                                id="cta-enabled"
                                type="checkbox"
                                name="is_enabled"
                                value="1"
                                <?= $enabled ? 'checked' : '' ?>
                                <?= $canEdit && $canPublish
                                    ? ''
                                    : 'disabled' ?>
                            >

                            <span
                                class="admin-switch__track"
                                aria-hidden="true"
                            ></span>

                            <span>
                                <?= adminEscape(
                                    $text['enabled_description']
                                ) ?>
                            </span>
                        </label>
                    </div>
                </div>

                <?php if (!$canPublish): ?>
                    <p class="cta-admin__note">
                        <?= adminEscape(
                            $text['publish_permission_required']
                        ) ?>
                    </p>
                <?php endif; ?>
            </section>

            <?php if ($canEdit): ?>
                <footer class="cta-admin__form-footer">
                    <div>
                        <strong>
                            <?= adminEscape($text['save_title']) ?>
                        </strong>
                        <span>
                            <?= adminEscape($text['save_description']) ?>
                        </span>
                    </div>

                    <button
                        class="admin-button admin-button--primary"
                        type="submit"
                    >
                        <?= adminEscape($text['save']) ?>
                    </button>
                </footer>
            <?php endif; ?>
        </form>
    </div>
    <?php
}


