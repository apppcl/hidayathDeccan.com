<?php

declare(strict_types=1);

function adminHomeBusinessDivisionsStatusText(
    string $status,
    array $text
): string {
    return match ($status) {
        'PUBLISHED' => $text['published'],
        'INACTIVE' => $text['inactive'],
        default => $text['draft'],
    };
}

function adminHomeBusinessDivisionsErrorText(
    string $code,
    array $text
): string {
    return match ($code) {
        'required' =>
            'This field is required.',
        'too_long' =>
            'This value is too long.',
        'invalid_url' =>
            'Use a valid internal URL beginning with /.',
        'invalid' =>
            'This value is invalid.',
        'publish_permission_required' =>
            $text['publish_permission_required'],
        'media_manage_required' =>
            $text['media_manage_required'],
        'invalid_division' =>
            $text['invalid_division'],
        'invalid_upload' =>
            'The uploaded image is invalid.',
        'media_size' =>
            'Image must not exceed 5 MB.',
        'media_type' =>
            'Only JPEG, PNG and WebP images are allowed.',
        'media_dimensions' =>
            'Image must be at least 300 × 200 pixels.',
        'media_validation_unavailable',
        'media_processing_unavailable',
        'media_decode_failed',
        'media_encode_failed',
        'media_directory_failed',
        'media_stage_missing',
        'media_backup_failed',
        'media_promote_failed',
        'invalid_media_path' =>
            'The image could not be processed securely.',
        default =>
            $text['save_failed'],
    };
}

function adminHomeBusinessDivisionsRenderError(
    array $errors,
    string $key,
    array $text
): void {
    if (!isset($errors[$key])) {
        return;
    }

    ?>
    <p class="business-division-editor__error">
        <?= adminEscape(
            adminHomeBusinessDivisionsErrorText(
                (string)$errors[$key],
                $text
            )
        ) ?>
    </p>
    <?php
}

function adminHomeBusinessDivisionsRenderLanguageFields(
    int $itemId,
    string $languageCode,
    array $values,
    array $errors,
    array $text,
    bool $canEdit
): void {
    $isArabic = $languageCode === 'ar';
    $prefix = $isArabic ? 'ar' : 'en';
    ?>
    <section
        class="business-division-language"
        dir="<?= $isArabic ? 'rtl' : 'ltr' ?>"
    >
        <header class="business-division-language__header">
            <strong>
                <?= adminEscape(
                    $isArabic
                        ? $text['arabic']
                        : $text['english']
                ) ?>
            </strong>

            <span><?= strtoupper($prefix) ?></span>
        </header>

        <div class="business-division-field">
            <label for="division-<?= $itemId ?>-title-<?= $prefix ?>">
                <?= adminEscape($text['title']) ?>
            </label>

            <input
                id="division-<?= $itemId ?>-title-<?= $prefix ?>"
                type="text"
                name="title_<?= $prefix ?>"
                maxlength="500"
                value="<?= adminEscape((string)($values['title'] ?? '')) ?>"
                <?= $canEdit ? '' : 'disabled' ?>
                required
            >

            <?php
            adminHomeBusinessDivisionsRenderError(
                $errors,
                "title_{$prefix}",
                $text
            );
            ?>
        </div>

        <div class="business-division-field">
            <label for="division-<?= $itemId ?>-description-<?= $prefix ?>">
                <?= adminEscape($text['description']) ?>
            </label>

            <textarea
                id="division-<?= $itemId ?>-description-<?= $prefix ?>"
                name="description_<?= $prefix ?>"
                rows="4"
                maxlength="5000"
                <?= $canEdit ? '' : 'disabled' ?>
                required
            ><?= adminEscape((string)($values['description'] ?? '')) ?></textarea>

            <?php
            adminHomeBusinessDivisionsRenderError(
                $errors,
                "description_{$prefix}",
                $text
            );
            ?>
        </div>

        <div class="business-division-field-grid">
            <div class="business-division-field">
                <label for="division-<?= $itemId ?>-button-label-<?= $prefix ?>">
                    <?= adminEscape($text['button_label']) ?>
                </label>

                <input
                    id="division-<?= $itemId ?>-button-label-<?= $prefix ?>"
                    type="text"
                    name="button_label_<?= $prefix ?>"
                    maxlength="255"
                    value="<?= adminEscape((string)($values['button_label'] ?? '')) ?>"
                    <?= $canEdit ? '' : 'disabled' ?>
                    required
                >

                <?php
                adminHomeBusinessDivisionsRenderError(
                    $errors,
                    "button_label_{$prefix}",
                    $text
                );
                ?>
            </div>

            <div class="business-division-field">
                <label for="division-<?= $itemId ?>-button-url-<?= $prefix ?>">
                    <?= adminEscape($text['button_url']) ?>
                </label>

                <input
                    id="division-<?= $itemId ?>-button-url-<?= $prefix ?>"
                    type="text"
                    name="button_url_<?= $prefix ?>"
                    maxlength="500"
                    value="<?= adminEscape((string)($values['button_url'] ?? '')) ?>"
                    <?= $canEdit ? '' : 'disabled' ?>
                    required
                >

                <?php
                adminHomeBusinessDivisionsRenderError(
                    $errors,
                    "button_url_{$prefix}",
                    $text
                );
                ?>
            </div>
        </div>

        <div class="business-division-field">
            <label for="division-<?= $itemId ?>-alt-<?= $prefix ?>">
                <?= adminEscape($text['alt_text']) ?>
            </label>

            <input
                id="division-<?= $itemId ?>-alt-<?= $prefix ?>"
                type="text"
                name="alt_text_<?= $prefix ?>"
                maxlength="500"
                value="<?= adminEscape((string)($values['alt_text'] ?? '')) ?>"
                <?= $canEdit ? '' : 'disabled' ?>
                required
            >

            <?php
            adminHomeBusinessDivisionsRenderError(
                $errors,
                "alt_text_{$prefix}",
                $text
            );
            ?>
        </div>
    </section>
    <?php
}

function adminHomeBusinessDivisionsRenderView(
    array $view,
    array $text,
    string $language
): void {
    $canEdit =
        (bool)($view['can_edit'] ?? false);

    $canPublish =
        (bool)($view['can_publish'] ?? false);

    $canManageMedia =
        (bool)($view['can_manage_media'] ?? false);

    $summary =
        is_array($view['summary'] ?? null)
            ? $view['summary']
            : [];

    $forms =
        is_array($view['forms'] ?? null)
            ? $view['forms']
            : [];

    ?>
    <div class="business-divisions-admin">

        <header class="home-cms-hero business-divisions-admin__hero">
            <div class="home-cms-hero__content">
                <p class="home-cms-hero__eyebrow">
                    Home CMS
                </p>

                <div class="home-cms-hero__title-row">
                    <h2><?= adminEscape($text['page_title']) ?></h2>
                </div>

                <p class="home-cms-hero__intro">
                    <?= adminEscape($text['page_description']) ?>
                </p>
            </div>
        </header>

        <section class="business-divisions-summary">
            <article>
                <span><?= adminEscape($text['items']) ?></span>
                <strong><?= (int)($summary['items'] ?? 0) ?></strong>
            </article>

            <article>
                <span><?= adminEscape($text['published']) ?></span>
                <strong><?= (int)($summary['published'] ?? 0) ?></strong>
            </article>

            <article>
                <span><?= adminEscape($text['enabled']) ?></span>
                <strong><?= (int)($summary['enabled'] ?? 0) ?></strong>
            </article>

            <article>
                <span><?= adminEscape($text['image']) ?></span>
                <strong><?= (int)($summary['media'] ?? 0) ?>/<?= (int)($summary['items'] ?? 0) ?></strong>
            </article>
        </section>

        <div class="business-divisions-editor-list">
        <?php foreach (($view['items'] ?? []) as $item): ?>
            <?php
            $itemId = (int)($item['id'] ?? 0);

            $form =
                is_array($forms[$itemId] ?? null)
                    ? $forms[$itemId]
                    : [
                        'values' =>
                            adminHomeBusinessDivisionsItemFormValues($item),
                        'errors' => [],
                    ];

            $values =
                is_array($form['values'] ?? null)
                    ? $form['values']
                    : [];

            $errors =
                is_array($form['errors'] ?? null)
                    ? $form['errors']
                    : [];

            $media =
                is_array($item['media'] ?? null)
                    ? $item['media']
                    : null;

            $preview =
                adminHomeBusinessDivisionMediaPreviewUrl($media);

            $slug =
                (string)($item['slug'] ?? '');

            $status =
                (string)($values['status'] ?? 'DRAFT');

            $title =
                (string)(
                    $values['en']['title'] ??
                    $item['item_key'] ??
                    ''
                );
            ?>

            <article
                class="business-division-editor"
                id="division-<?= $itemId ?>"
            >
                <form
                    method="post"
                    enctype="multipart/form-data"
                    action="/admin/home/business-divisions/?lang=<?= rawurlencode($language) ?>#division-<?= $itemId ?>"
                >
                    <?= adminCsrfField() ?>

                    <input
                        type="hidden"
                        name="business_division_action"
                        value="save_division"
                    >

                    <input
                        type="hidden"
                        name="item_id"
                        value="<?= $itemId ?>"
                    >

                    <header class="business-division-editor__header">
                        <div>
                            <span class="business-division-editor__order">
                                <?= str_pad(
                                    (string)(
                                        (int)($item['display_order'] ?? 0) / 10
                                    ),
                                    2,
                                    '0',
                                    STR_PAD_LEFT
                                ) ?>
                            </span>

                            <div>
                                <h3><?= adminEscape($title) ?></h3>
                                <p>/businesses/<?= adminEscape($slug) ?></p>
                            </div>
                        </div>

                        <span class="business-division-editor__status">
                            <?= adminEscape(
                                adminHomeBusinessDivisionsStatusText(
                                    $status,
                                    $text
                                )
                            ) ?>
                        </span>
                    </header>

                    <?php
                    adminHomeBusinessDivisionsRenderError(
                        $errors,
                        '_form',
                        $text
                    );
                    ?>

                    <div class="business-division-editor__layout">

                        <aside class="business-division-media">
                            <div class="business-division-media__preview">
                                <?php if ($preview !== ''): ?>
                                    <img
                                        src="<?= adminEscape($preview) ?>"
                                        alt=""
                                        loading="lazy"
                                        decoding="async"
                                    >
                                <?php else: ?>
                                    <div class="business-division-media__missing">
                                        <strong>
                                            <?= adminEscape($text['media_missing']) ?>
                                        </strong>

                                        <small>
                                            <?= adminEscape($slug . '.webp') ?>
                                        </small>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="business-division-field">
                                <label for="division-<?= $itemId ?>-image">
                                    <?= adminEscape(
                                        $preview !== ''
                                            ? $text['replace_image']
                                            : $text['upload_image']
                                    ) ?>
                                </label>

                                <input
                                    id="division-<?= $itemId ?>-image"
                                    type="file"
                                    name="replacement_image"
                                    accept="image/jpeg,image/png,image/webp"
                                    <?= (
                                        $canEdit &&
                                        $canManageMedia
                                    ) ? '' : 'disabled' ?>
                                >

                                <small>
                                    JPEG, PNG or WebP · 5 MB max · minimum 300 × 200
                                </small>
                            </div>
                        </aside>

                        <div class="business-division-editor__content">
                            <div class="business-division-language-grid">
                                <?php
                                adminHomeBusinessDivisionsRenderLanguageFields(
                                    $itemId,
                                    'en',
                                    is_array($values['en'] ?? null)
                                        ? $values['en']
                                        : [],
                                    $errors,
                                    $text,
                                    $canEdit
                                );

                                adminHomeBusinessDivisionsRenderLanguageFields(
                                    $itemId,
                                    'ar',
                                    is_array($values['ar'] ?? null)
                                        ? $values['ar']
                                        : [],
                                    $errors,
                                    $text,
                                    $canEdit
                                );
                                ?>
                            </div>

                            <div class="business-division-settings">
                                <div class="business-division-field">
                                    <label for="division-<?= $itemId ?>-order">
                                        <?= adminEscape($text['display_order']) ?>
                                    </label>

                                    <input
                                        id="division-<?= $itemId ?>-order"
                                        type="number"
                                        name="display_order"
                                        min="0"
                                        max="100000"
                                        value="<?= (int)($values['display_order'] ?? 0) ?>"
                                        <?= $canEdit ? '' : 'disabled' ?>
                                        required
                                    >

                                    <?php
                                    adminHomeBusinessDivisionsRenderError(
                                        $errors,
                                        'display_order',
                                        $text
                                    );
                                    ?>
                                </div>

                                <div class="business-division-field">
                                    <label for="division-<?= $itemId ?>-status">
                                        <?= adminEscape($text['status']) ?>
                                    </label>

                                    <select
                                        id="division-<?= $itemId ?>-status"
                                        name="status"
                                        <?= $canEdit ? '' : 'disabled' ?>
                                    >
                                        <?php foreach (
                                            adminHomeBusinessDivisionsAllowedStatuses()
                                            as $statusOption
                                        ): ?>
                                            <option
                                                value="<?= adminEscape($statusOption) ?>"
                                                <?= $status === $statusOption ? 'selected' : '' ?>
                                                <?= (
                                                    $statusOption === 'PUBLISHED' &&
                                                    $status !== 'PUBLISHED' &&
                                                    !$canPublish
                                                ) ? 'disabled' : '' ?>
                                            >
                                                <?= adminEscape(
                                                    adminHomeBusinessDivisionsStatusText(
                                                        $statusOption,
                                                        $text
                                                    )
                                                ) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <?php
                                    adminHomeBusinessDivisionsRenderError(
                                        $errors,
                                        'status',
                                        $text
                                    );
                                    ?>
                                </div>

                                <label class="business-division-enabled">
                                    <input
                                        type="checkbox"
                                        name="is_enabled"
                                        value="1"
                                        <?= (int)($values['is_enabled'] ?? 0) === 1
                                            ? 'checked'
                                            : '' ?>
                                        <?= $canEdit ? '' : 'disabled' ?>
                                    >

                                    <span>
                                        <?= adminEscape($text['enabled']) ?>
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <footer class="business-division-editor__footer">
                        <?php if ($canEdit): ?>
                            <button
                                class="admin-button admin-button-primary"
                                type="submit"
                            >
                                <?= adminEscape($text['save_division']) ?>
                            </button>
                        <?php endif; ?>
                    </footer>
                </form>
            </article>
        <?php endforeach; ?>
        </div>
    </div>
    <?php
}