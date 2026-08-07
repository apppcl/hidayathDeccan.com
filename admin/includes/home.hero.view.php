<?php

declare(strict_types=1);

function adminHomeHeroValue(
    mixed $value,
    string $fallback
): string {
    $value = trim((string)$value);

    return $value !== ''
        ? $value
        : $fallback;
}

function adminHomeHeroRenderSectionLanguage(
    array $translation,
    string $languageCode,
    array $text
): void {
    $isArabic = $languageCode === 'ar';
    $extra = $translation['extra'] ?? [];

    $businessLines =
        $extra['business_lines'] ?? [];

    $secondaryCta =
        $extra['secondary_cta'] ?? [];
    ?>

    <article
        class="hero-admin-language"
        dir="<?= $isArabic ? 'rtl' : 'ltr' ?>"
    >
        <header class="hero-admin-language__header">
            <span class="hero-admin-language__code">
                <?= adminEscape(strtoupper($languageCode)) ?>
            </span>

            <strong>
                <?= adminEscape(
                    $isArabic
                        ? $text['arabic']
                        : $text['english']
                ) ?>
            </strong>
        </header>

        <dl class="hero-admin-detail-list">
            <div>
                <dt><?= adminEscape($text['kicker']) ?></dt>
                <dd>
                    <?= adminEscape(
                        adminHomeHeroValue(
                            $translation['kicker'] ?? null,
                            $text['not_available']
                        )
                    ) ?>
                </dd>
            </div>

            <div>
                <dt><?= adminEscape($text['heading']) ?></dt>
                <dd>
                    <?= adminEscape(
                        adminHomeHeroValue(
                            $translation['heading'] ?? null,
                            $text['not_available']
                        )
                    ) ?>
                </dd>
            </div>

            <div>
                <dt><?= adminEscape($text['subheading']) ?></dt>
                <dd>
                    <?= adminEscape(
                        adminHomeHeroValue(
                            $translation['subheading'] ?? null,
                            $text['not_available']
                        )
                    ) ?>
                </dd>
            </div>

            <div>
                <dt><?= adminEscape($text['primary_cta']) ?></dt>
                <dd>
                    <?= adminEscape(
                        adminHomeHeroValue(
                            $translation['button_label'] ?? null,
                            $text['not_available']
                        )
                    ) ?>
                </dd>
            </div>

            <div>
                <dt><?= adminEscape($text['business_lines']) ?></dt>
                <dd>
                    <?php if (is_array($businessLines) && $businessLines !== []): ?>
                        <div class="hero-admin-tags">
                            <?php foreach ($businessLines as $line): ?>
                                <?php if (!is_array($line)) continue; ?>
                                <?php foreach ($line as $value): ?>
                                    <span>
                                        <?= adminEscape((string)$value) ?>
                                    </span>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <?= adminEscape($text['not_available']) ?>
                    <?php endif; ?>
                </dd>
            </div>

            <div>
                <dt><?= adminEscape($text['secondary_cta']) ?></dt>
                <dd>
                    <?= adminEscape(
                        adminHomeHeroValue(
                            $secondaryCta['label'] ?? null,
                            $text['not_available']
                        )
                    ) ?>
                </dd>
            </div>
        </dl>
    </article>
    <?php
}

function adminHomeHeroRenderSceneTranslationEditor(
    int $sceneId,
    string $languageCode,
    array $values,
    array $errors,
    array $text
): void {
    $isArabic = $languageCode === 'ar';

    $titleId =
        'hero-scene-' .
        $sceneId .
        '-' .
        $languageCode .
        '-title';

    $descriptionId =
        'hero-scene-' .
        $sceneId .
        '-' .
        $languageCode .
        '-description';

    $titleError =
        isset($errors['title']);

    $descriptionError =
        isset($errors['description']);
    ?>

    <section
        class="hero-scene-editor-language"
        dir="<?= $isArabic ? 'rtl' : 'ltr' ?>"
    >
        <header>
            <span class="hero-admin-language__code">
                <?= adminEscape(
                    strtoupper($languageCode)
                ) ?>
            </span>

            <div>
                <strong>
                    <?= adminEscape(
                        $isArabic
                            ? $text['arabic']
                            : $text['english']
                    ) ?>
                </strong>

                <small>
                    <?= adminEscape(
                        $text['edit_scene']
                    ) ?>
                </small>
            </div>
        </header>

        <div class="hero-scene-editor-language__fields">

            <div
                class="hero-editor-field<?= $titleError ? ' hero-editor-field--error' : '' ?>"
            >
                <label
                    for="<?= adminEscape($titleId) ?>"
                >
                    <?= adminEscape($text['title']) ?>
                </label>

                <input
                    id="<?= adminEscape($titleId) ?>"
                    type="text"
                    name="scene[<?= adminEscape($languageCode) ?>][title]"
                    value="<?= adminEscape(
                        (string)($values['title'] ?? '')
                    ) ?>"
                    <?= $titleError ? 'aria-invalid="true"' : '' ?>
                >

                <?php
                adminHomeHeroRenderFieldError(
                    $errors,
                    'title',
                    $text
                );
                ?>
            </div>

            <div
                class="hero-editor-field<?= $descriptionError ? ' hero-editor-field--error' : '' ?>"
            >
                <label
                    for="<?= adminEscape($descriptionId) ?>"
                >
                    <?= adminEscape(
                        $text['description']
                    ) ?>
                </label>

                <textarea
                    id="<?= adminEscape($descriptionId) ?>"
                    name="scene[<?= adminEscape($languageCode) ?>][description]"
                    rows="3"
                    <?= $descriptionError ? 'aria-invalid="true"' : '' ?>
                ><?= adminEscape(
                    (string)(
                        $values['description']
                        ?? ''
                    )
                ) ?></textarea>

                <?php
                adminHomeHeroRenderFieldError(
                    $errors,
                    'description',
                    $text
                );
                ?>
            </div>

        </div>
    </section>
    <?php
}

function adminHomeHeroRenderMediaCard(
    array $asset,
    array $form,
    array $text,
    bool $canEdit,
    bool $canManage,
    int $sceneId
): void {
    $mediaId = (int)($asset['id'] ?? 0);
    $mediaKey = (string)($asset['media_key'] ?? '');
    $values = is_array($form['values'] ?? null) ? $form['values'] : [];
    $errors = is_array($form['errors'] ?? null) ? $form['errors'] : [];
    $previewPath = adminHomeHeroMediaPreviewUrl($asset);
    ?>

    <form
        method="post"
        action=""
        enctype="multipart/form-data"
        class="hero-media-card"
    >
        <input type="hidden" name="_csrf" value="<?= adminEscape(adminCsrfToken()) ?>">
        <input type="hidden" name="hero_action" value="save_media">
        <input type="hidden" name="scene_id" value="<?= (int)$sceneId ?>">
        <input type="hidden" name="media_id" value="<?= $mediaId ?>">

        <div class="hero-media-card__preview">
            <?php if ($previewPath !== ''): ?>
                <img src="<?= adminEscape($previewPath) ?>" alt="" loading="lazy" decoding="async">
            <?php else: ?>
                <div class="hero-media-card__missing">
                    <?= adminIcon('image') ?>
                    <span><?= adminEscape($text['media_missing']) ?></span>
                </div>
            <?php endif; ?>
        </div>

        <div class="hero-media-card__body">
            <header class="hero-media-card__header">
                <strong><?= adminEscape($text[$mediaKey] ?? $mediaKey) ?></strong>
                <span><?= adminEscape((string)$asset['file_path']) ?></span>
            </header>

            <div class="hero-media-card__fields">
                <div class="hero-editor-field<?= isset($errors['alt_text_en']) ? ' hero-editor-field--error' : '' ?>">
                    <label for="hero-media-<?= $sceneId ?>-<?= $mediaId ?>-alt-en">
                        <?= adminEscape($text['alt_text_en']) ?>
                    </label>
                    <input
                        id="hero-media-<?= $sceneId ?>-<?= $mediaId ?>-alt-en"
                        type="text"
                        name="alt_text_en"
                        value="<?= adminEscape((string)($values['alt_text_en'] ?? $asset['alt_text_en'] ?? '')) ?>"
                        maxlength="500"
                    >
                    <?php adminHomeHeroRenderFieldError($errors, 'alt_text_en', $text); ?>
                </div>

                <div class="hero-editor-field<?= isset($errors['alt_text_ar']) ? ' hero-editor-field--error' : '' ?>">
                    <label for="hero-media-<?= $sceneId ?>-<?= $mediaId ?>-alt-ar">
                        <?= adminEscape($text['alt_text_ar']) ?>
                    </label>
                    <input
                        id="hero-media-<?= $sceneId ?>-<?= $mediaId ?>-alt-ar"
                        type="text"
                        name="alt_text_ar"
                        value="<?= adminEscape((string)($values['alt_text_ar'] ?? $asset['alt_text_ar'] ?? '')) ?>"
                        maxlength="500"
                        dir="rtl"
                    >
                    <?php adminHomeHeroRenderFieldError($errors, 'alt_text_ar', $text); ?>
                </div>
            </div>

            <?php if ($canManage): ?>
                <div class="hero-media-card__upload">
                    <label class="hero-media-card__file" for="hero-media-<?= $sceneId ?>-<?= $mediaId ?>-replace">
                        <span><?= adminEscape($text['replace_image']) ?></span>
                        <input
                            id="hero-media-<?= $sceneId ?>-<?= $mediaId ?>-replace"
                            type="file"
                            name="replacement_image"
                            accept="image/jpeg,image/png,image/webp"
                        >
                    </label>
                    <small><?= adminEscape($text['upload_hint']) ?></small>
                </div>
            <?php endif; ?>

            <?php if ($errors['_form'] ?? null): ?>
                <p class="hero-editor-field-error" role="alert">
                    <?= adminIcon('shield') ?>
                    <span><?= adminEscape(adminHomeHeroErrorMessage((string)$errors['_form'], $text)) ?></span>
                </p>
            <?php endif; ?>

            <footer class="hero-media-card__footer">
                <button type="submit" class="admin-button admin-button--primary" <?= $canEdit ? '' : 'disabled' ?>>
                    <?= adminIcon('check') ?>
                    <span><?= adminEscape($text['save_media']) ?></span>
                </button>
            </footer>
        </div>
    </form>
    <?php
}

function adminHomeHeroRenderSceneEditor(
    array $scene,
    array $form,
    array $text,
    bool $canPublish
): void {
    $values =
        is_array($form['values'] ?? null)
            ? $form['values']
            : [];

    $errors =
        is_array($form['errors'] ?? null)
            ? $form['errors']
            : [];

    $translations =
        is_array(
            $values['translations'] ?? null
        )
            ? $values['translations']
            : [];

    $sceneId =
        (int)($scene['id'] ?? 0);

    $existingStatus =
        (string)($scene['status'] ?? 'DRAFT');

    $selectedStatus =
        (string)(
            $values['status']
            ?? $existingStatus
        );

    $enabled =
        (string)(
            $values['is_enabled']
            ?? '0'
        ) === '1';

    $formError =
        $errors['_form'] ?? null;
    ?>

    <section class="hero-scene-editor">

        <header class="hero-scene-editor__header">
            <div>
                <span>CMS EDITOR</span>

                <strong>
                    <?= adminEscape(
                        $text['edit_scene']
                    ) ?>
                </strong>

                <p>
                    <?= adminEscape(
                        $text['scene_content_help']
                    ) ?>
                </p>
            </div>

            <?php if ($canPublish): ?>
                <span class="hero-scene-editor__permission">
                    <?= adminIcon('check') ?>
                    <?= adminEscape(
                        $text['status_published']
                    ) ?>
                </span>
            <?php endif; ?>
        </header>

        <?php if ($errors !== []): ?>
            <div
                class="hero-editor-validation"
                role="alert"
            >
                <?= adminIcon('shield') ?>

                <div>
                    <strong>
                        <?= adminEscape(
                            $text['validation_heading']
                        ) ?>
                    </strong>

                    <?php if (is_string($formError)): ?>
                        <p>
                            <?= adminEscape(
                                adminHomeHeroErrorMessage(
                                    $formError,
                                    $text
                                )
                            ) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <form
            method="post"
            action=""
            class="hero-scene-editor__form"
        >
            <input
                type="hidden"
                name="_csrf"
                value="<?= adminEscape(adminCsrfToken()) ?>"
            >

            <input
                type="hidden"
                name="hero_action"
                value="save_scene"
            >

            <input
                type="hidden"
                name="scene_id"
                value="<?= $sceneId ?>"
            >

            <div class="hero-scene-editor__controls">

                <div
                    class="hero-editor-field<?= isset($errors['display_order']) ? ' hero-editor-field--error' : '' ?>"
                >
                    <label
                        for="hero-scene-order-<?= $sceneId ?>"
                    >
                        <?= adminEscape(
                            $text['display_order']
                        ) ?>
                    </label>

                    <input
                        id="hero-scene-order-<?= $sceneId ?>"
                        type="number"
                        name="display_order"
                        min="1"
                        max="9999"
                        step="1"
                        value="<?= adminEscape(
                            (string)(
                                $values['display_order']
                                ?? $scene['display_order']
                            )
                        ) ?>"
                        <?= isset($errors['display_order']) ? 'aria-invalid="true"' : '' ?>
                    >

                    <?php
                    adminHomeHeroRenderFieldError(
                        $errors,
                        'display_order',
                        $text
                    );
                    ?>
                </div>

                <div
                    class="hero-editor-field<?= isset($errors['status']) ? ' hero-editor-field--error' : '' ?>"
                >
                    <label
                        for="hero-scene-status-<?= $sceneId ?>"
                    >
                        <?= adminEscape(
                            $text['scene_status']
                        ) ?>
                    </label>

                    <select
                        id="hero-scene-status-<?= $sceneId ?>"
                        name="status"
                        <?= isset($errors['status']) ? 'aria-invalid="true"' : '' ?>
                    >
                        <?php foreach (
                            [
                                'DRAFT' =>
                                    $text['status_draft'],
                                'PUBLISHED' =>
                                    $text['status_published'],
                                'INACTIVE' =>
                                    $text['status_inactive'],
                            ]
                            as $statusValue => $statusLabel
                        ): ?>
                            <?php
                            $transitionTouchesPublished =
                                $statusValue !==
                                    $existingStatus &&
                                (
                                    $statusValue ===
                                        'PUBLISHED' ||
                                    $existingStatus ===
                                        'PUBLISHED'
                                );

                            $disabled =
                                !$canPublish &&
                                $transitionTouchesPublished;
                            ?>

                            <option
                                value="<?= adminEscape($statusValue) ?>"
                                <?= $selectedStatus === $statusValue ? 'selected' : '' ?>
                                <?= $disabled ? 'disabled' : '' ?>
                            >
                                <?= adminEscape($statusLabel) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <?php
                    adminHomeHeroRenderFieldError(
                        $errors,
                        'status',
                        $text
                    );
                    ?>
                </div>

                <label class="hero-scene-editor-toggle">
                    <input
                        type="checkbox"
                        name="is_enabled"
                        value="1"
                        <?= $enabled ? 'checked' : '' ?>
                    >

                    <span class="hero-scene-editor-toggle__control"></span>

                    <span>
                        <strong>
                            <?= adminEscape(
                                $text['scene_enabled']
                            ) ?>
                        </strong>

                        <small>
                            <?= adminEscape(
                                $enabled
                                    ? $text['scene_enabled']
                                    : $text['scene_disabled']
                            ) ?>
                        </small>
                    </span>
                </label>

            </div>

            <div class="hero-scene-editor__languages">

                <?php foreach (['en', 'ar'] as $languageCode): ?>
                    <?php
                    adminHomeHeroRenderSceneTranslationEditor(
                        $sceneId,
                        $languageCode,
                        is_array(
                            $translations[$languageCode]
                            ?? null
                        )
                            ? $translations[$languageCode]
                            : [],
                        is_array(
                            $errors['translations'][$languageCode]
                            ?? null
                        )
                            ? $errors['translations'][$languageCode]
                            : [],
                        $text
                    );
                    ?>
                <?php endforeach; ?>

            </div>

            <footer class="hero-scene-editor__actions">
                <span>
                    <?= adminIcon('image') ?>
                    <?= adminEscape(
                        $text['media']
                    ) ?>
                   :
                    <?= count(
                        is_array($scene['media'] ?? null)
                            ? $scene['media']
                            : []
                    ) ?>
                </span>

                <button
                    type="submit"
                    class="admin-button admin-button--primary"
                >
                    <?= adminIcon('check') ?>

                    <span>
                        <?= adminEscape(
                            $text['save_scene']
                        ) ?>
                    </span>
                </button>
            </footer>

        </form>

    </section>
    <?php
}

function adminHomeHeroRenderScene(
    array $scene,
    array $text,
    array $form,
    bool $canEdit,
    bool $canPublish,
    bool $canManage
): void {
    $translations =
        $scene['translations'] ?? [];

    $media =
        $scene['media'] ?? [];

    $mediaByKey = [];

    foreach ($media as $asset) {
        $mediaByKey[
            (string)$asset['media_key']
        ] = $asset;
    }
    ?>

    <article
        class="hero-admin-scene"
        id="scene-<?= (int)$scene['id'] ?>"
    >

        <header class="hero-admin-scene__header">
            <div class="hero-admin-scene__identity">
                <span class="hero-admin-scene__order">
                    <?= adminEscape(
                        str_pad(
                            (string)$scene['display_order'],
                            2,
                            '0',
                            STR_PAD_LEFT
                        )
                    ) ?>
                </span>

                <div>
                    <span class="hero-admin-scene__eyebrow">
                        <?= adminEscape($text['scene']) ?>
                    </span>

                    <h3>
                        <?= adminEscape(
                            (string)$scene['item_key']
                        ) ?>
                    </h3>
                </div>
            </div>

            <div class="hero-admin-scene__badges">
                <?php
                adminRenderBadge(
                    (int)$scene['is_enabled'] === 1
                        ? $text['yes']
                        : $text['no'],
                    (int)$scene['is_enabled'] === 1
                        ? 'success'
                        : 'neutral'
                );

                adminRenderBadge(
                    (string)$scene['status_label'],
                    (string)$scene['status_variant']
                );
                ?>
            </div>
        </header>

        <div class="hero-admin-scene__content">

            <div class="hero-admin-scene__translations">

                <?php foreach (['en', 'ar'] as $languageCode): ?>
                    <?php
                    $translation =
                        $translations[$languageCode] ?? [];
                    ?>

                    <section
                        class="hero-admin-scene-language"
                        dir="<?= $languageCode === 'ar' ? 'rtl' : 'ltr' ?>"
                    >
                        <header>
                            <span>
                                <?= adminEscape(
                                    strtoupper($languageCode)
                                ) ?>
                            </span>

                            <strong>
                                <?= adminEscape(
                                    $languageCode === 'ar'
                                        ? $text['arabic']
                                        : $text['english']
                                ) ?>
                            </strong>
                        </header>

                        <div>
                            <span>
                                <?= adminEscape($text['title']) ?>
                            </span>

                            <strong>
                                <?= adminEscape(
                                    adminHomeHeroValue(
                                        $translation['title'] ?? null,
                                        $text['not_available']
                                    )
                                ) ?>
                            </strong>
                        </div>

                        <div>
                            <span>
                                <?= adminEscape(
                                    $text['description']
                                ) ?>
                            </span>

                            <p>
                                <?= adminEscape(
                                    adminHomeHeroValue(
                                        $translation['description']
                                            ?? null,
                                        $text['not_available']
                                    )
                                ) ?>
                            </p>
                        </div>
                    </section>

                <?php endforeach; ?>

            </div>

            <div class="hero-admin-media-grid">

                <?php foreach (['main', 'support_1', 'support_2'] as $mediaKey): ?>
                    <?php $asset = $mediaByKey[$mediaKey] ?? null; ?>

                    <?php if (is_array($asset)): ?>
                        <?php
                        $mediaForm = is_array(
                            ($form['media_forms'][$asset['id']] ?? null)
                        )
                            ? $form['media_forms'][$asset['id']]
                            : [];
                        ?>
                        <?php
                        adminHomeHeroRenderMediaCard(
                            $asset,
                            $mediaForm,
                            $text,
                            (bool)($canEdit ?? false),
                            $canManage,
                            (int)$scene['id']
                        );
                        ?>
                    <?php else: ?>
                        <figure class="hero-admin-media">
                            <div class="hero-admin-media__missing">
                                <?= adminIcon('image') ?>

                                <span>
                                    <?= adminEscape(
                                        $text['media_missing']
                                    ) ?>
                                </span>
                            </div>
                        </figure>
                    <?php endif; ?>
                <?php endforeach; ?>

            </div>

        </div>

        <?php if ($canEdit): ?>
            <?php
            adminHomeHeroRenderSceneEditor(
                $scene,
                $form,
                $text,
                $canPublish
            );
            ?>
        <?php endif; ?>

    </article>
    <?php
}

function adminHomeHeroErrorMessage(
    string $errorCode,
    array $text
): string {
    return match ($errorCode) {
        'required' =>
            $text['required_error'],
        'too_long' =>
            $text['too_long_error'],
        'invalid_url' =>
            $text['invalid_url_error'],
        'too_many_business_lines' =>
            $text['too_many_business_lines_error'],
        'business_line_too_long' =>
            $text['business_line_too_long_error'],
        'save_failed' =>
            $text['save_failed_error'],
        'invalid_order' =>
            $text['invalid_order_error'],
        'invalid_status' =>
            $text['invalid_status_error'],
        'invalid_scene' =>
            $text['invalid_scene_error'],
        'publish_permission_required' =>
            $text['publish_permission_error'],
        'scene_save_failed' =>
            $text['scene_save_failed_error'],
        'media_manage_required' =>
            $text['media_manage_required'],
        'upload_failed' =>
            $text['upload_failed_error'],
        'upload_invalid' =>
            $text['upload_invalid_error'],
        'upload_type' =>
            $text['upload_type_error'],
        'upload_decode' =>
            $text['upload_decode_error'],
        'image_processing_unavailable' =>
            $text['image_processing_unavailable_error'],
        'image_processing_failed' =>
            $text['image_processing_failed_error'],
        'upload_storage' =>
            $text['upload_storage_error'],
        default =>
            $text['save_failed_error'],
    };
}

function adminHomeHeroRenderFieldError(
    array $errors,
    string $field,
    array $text
): void {
    $errorCode =
        $errors[$field] ?? null;

    if (!is_string($errorCode)) {
        return;
    }
    ?>
    <p class="hero-editor-field-error">
        <?= adminIcon('shield') ?>
        <span>
            <?= adminEscape(
                adminHomeHeroErrorMessage(
                    $errorCode,
                    $text
                )
            ) ?>
        </span>
    </p>
    <?php
}

function adminHomeHeroRenderSectionEditorLanguage(
    string $languageCode,
    array $values,
    array $errors,
    array $text
): void {
    $isArabic = $languageCode === 'ar';

    $fields = [
        [
            'name' => 'kicker',
            'label' => $text['kicker'],
            'type' => 'text',
        ],
        [
            'name' => 'heading',
            'label' => $text['heading'],
            'type' => 'text',
        ],
        [
            'name' => 'subheading',
            'label' => $text['subheading'],
            'type' => 'text',
        ],
        [
            'name' => 'body',
            'label' => $text['body'],
            'type' => 'textarea',
        ],
        [
            'name' => 'button_label',
            'label' => $text['primary_cta'],
            'type' => 'text',
        ],
        [
            'name' => 'button_url',
            'label' => $text['primary_cta'] . ' URL',
            'type' => 'text',
        ],
        [
            'name' => 'business_lines_primary',
            'label' => $text['business_lines_primary'],
            'type' => 'textarea',
        ],
        [
            'name' => 'business_lines_secondary',
            'label' => $text['business_lines_secondary'],
            'type' => 'textarea',
        ],
        [
            'name' => 'secondary_cta_label',
            'label' => $text['secondary_cta'],
            'type' => 'text',
        ],
        [
            'name' => 'secondary_cta_url',
            'label' => $text['secondary_cta'] . ' URL',
            'type' => 'text',
        ],
    ];
    ?>

    <section
        class="hero-editor-language"
        dir="<?= $isArabic ? 'rtl' : 'ltr' ?>"
    >
        <header class="hero-editor-language__header">
            <span class="hero-admin-language__code">
                <?= adminEscape(
                    strtoupper($languageCode)
                ) ?>
            </span>

            <div>
                <strong>
                    <?= adminEscape(
                        $isArabic
                            ? $text['arabic']
                            : $text['english']
                    ) ?>
                </strong>

                <small>
                    <?= adminEscape(
                        $text['edit_section']
                    ) ?>
                </small>
            </div>
        </header>

        <div class="hero-editor-language__fields">

            <?php foreach ($fields as $field): ?>
                <?php
                $fieldName =
                    (string)$field['name'];

                $hasError =
                    isset($errors[$fieldName]);

                $inputId =
                    'hero-section-' .
                    $languageCode .
                    '-' .
                    str_replace(
                        '_',
                        '-',
                        $fieldName
                    );

                $inputName =
                    'section[' .
                    $languageCode .
                    '][' .
                    $fieldName .
                    ']';

                $value =
                    (string)(
                        $values[$fieldName]
                        ?? ''
                    );
                ?>

                <div
                    class="hero-editor-field<?= $hasError ? ' hero-editor-field--error' : '' ?>"
                >
                    <label for="<?= adminEscape($inputId) ?>">
                        <?= adminEscape(
                            (string)$field['label']
                        ) ?>
                    </label>

                    <?php if ($field['type'] === 'textarea'): ?>
                        <textarea
                            id="<?= adminEscape($inputId) ?>"
                            name="<?= adminEscape($inputName) ?>"
                            rows="<?= str_starts_with($fieldName, 'business_lines_') ? '2' : '3' ?>"
                            <?= $hasError ? 'aria-invalid="true"' : '' ?>
                        ><?= adminEscape($value) ?></textarea>
                    <?php else: ?>
                        <input
                            id="<?= adminEscape($inputId) ?>"
                            type="text"
                            name="<?= adminEscape($inputName) ?>"
                            value="<?= adminEscape($value) ?>"
                            <?= $hasError ? 'aria-invalid="true"' : '' ?>
                        >
                    <?php endif; ?>

                    <?php if (
                        str_starts_with(
                            $fieldName,
                            'business_lines_'
                        )
                    ): ?>
                        <small class="hero-editor-field-help">
                            <?= adminEscape(
                                $text['business_lines_help']
                            ) ?>
                        </small>
                    <?php endif; ?>

                    <?php
                    adminHomeHeroRenderFieldError(
                        $errors,
                        $fieldName,
                        $text
                    );
                    ?>
                </div>

            <?php endforeach; ?>

        </div>
    </section>
    <?php
}

function adminHomeHeroRenderSectionEditor(
    array $form,
    array $text
): void {
    $values = is_array($form['values'] ?? null)
        ? $form['values']
        : [];

    $errors = is_array($form['errors'] ?? null)
        ? $form['errors']
        : [];

    $formError =
        $errors['_form'] ?? null;
    ?>

    <section class="hero-admin-panel hero-editor-panel">

        <header class="hero-admin-panel__header">
            <div>
                <span>CMS EDITOR</span>

                <h2>
                    <?= adminEscape(
                        $text['edit_section']
                    ) ?>
                </h2>

                <p>
                    <?= adminEscape(
                        $text['section_content_description']
                    ) ?>
                </p>
            </div>
        </header>

        <?php if ($errors !== []): ?>
            <div
                class="hero-editor-validation"
                role="alert"
            >
                <?= adminIcon('shield') ?>

                <div>
                    <strong>
                        <?= adminEscape(
                            $text['validation_heading']
                        ) ?>
                    </strong>

                    <?php if (is_string($formError)): ?>
                        <p>
                            <?= adminEscape(
                                adminHomeHeroErrorMessage(
                                    $formError,
                                    $text
                                )
                            ) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <form
            method="post"
            action=""
            class="hero-editor-form"
        >
            <input
                type="hidden"
                name="_csrf"
                value="<?= adminEscape(adminCsrfToken()) ?>"
            >

            <input
                type="hidden"
                name="hero_action"
                value="save_section"
            >

            <div class="hero-editor-language-grid">

                <?php foreach (['en', 'ar'] as $languageCode): ?>
                    <?php
                    adminHomeHeroRenderSectionEditorLanguage(
                        $languageCode,
                        is_array(
                            $values[$languageCode]
                            ?? null
                        )
                            ? $values[$languageCode]
                            : [],
                        is_array(
                            $errors[$languageCode]
                            ?? null
                        )
                            ? $errors[$languageCode]
                            : [],
                        $text
                    );
                    ?>
                <?php endforeach; ?>

            </div>

            <footer class="hero-editor-actions">
                <p>
                    <?= adminIcon('shield') ?>
                    <span>
                        <?= adminEscape(
                            $text['future_editing']
                        ) ?>
                    </span>
                </p>

                <button
                    type="submit"
                    class="admin-button admin-button--primary"
                >
                    <?= adminIcon('check') ?>

                    <span>
                        <?= adminEscape(
                            $text['save_section']
                        ) ?>
                    </span>
                </button>
            </footer>
        </form>

    </section>
    <?php
}

function adminHomeHeroRenderView(
    array $view,
    array $text,
    string $language
): void {
    if (($view['found'] ?? false) !== true) {
        adminRenderEmptyState([
            'title' => $text['section_missing'],
            'description' =>
                $text['section_missing_description'],
            'icon' => 'sparkles',
        ]);

        return;
    }

    $section = $view['section'];
    $translations = $view['translations'];
    $scenes = $view['scenes'];
    $summary = $view['summary'];
    ?>

    <div class="hero-admin">

        <header class="hero-admin-header">
            <div>
                <p class="hero-admin-header__eyebrow">
                    <?= adminIcon('sparkles') ?>
                    <?= adminEscape($text['hero_management']) ?>
                </p>

                <div class="hero-admin-header__title">
                    <h2>
                        <?= adminEscape($text['hero_manager']) ?>
                    </h2>

                    <?php
                    adminRenderBadge(
                        (string)$section['status_label'],
                        (string)$section['status_variant']
                    );
                    ?>
                </div>

                <p class="hero-admin-header__intro">
                    <?= adminEscape($text['intro']) ?>
                </p>
            </div>

            <div class="hero-admin-header__actions">
                <span class="home-cms-readonly">
                    <?= adminIcon(
                        ($view['can_edit'] ?? false)
                            ? 'check'
                            : 'shield'
                    ) ?>

                    <?= adminEscape(
                        ($view['can_edit'] ?? false)
                            ? (
                                ($view['can_publish'] ?? false)
                                    ? $text['publish_mode']
                                    : $text['edit_mode']
                            )
                            : $text['read_only']
                    ) ?>
                </span>

                <a
                    class="admin-button admin-button--secondary"
                    href="/admin/home/?lang=<?= adminEscape($language) ?>"
                >
                    <?= adminIcon('arrow-left') ?>
                    <span><?= adminEscape($text['back_home']) ?></span>
                </a>

                <a
                    class="admin-button admin-button--primary"
                    href="/?lang=<?= adminEscape($language) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <?= adminIcon('external') ?>
                    <span>
                        <?= adminEscape($text['public_homepage']) ?>
                    </span>
                </a>
            </div>
        </header>

        <section class="hero-admin-summary">
            <article>
                <span><?= adminEscape($text['scenes_count']) ?></span>
                <strong><?= (int)$summary['scenes'] ?></strong>
            </article>

            <article>
                <span><?= adminEscape($text['translations_count']) ?></span>
                <strong><?= (int)$summary['translations'] ?></strong>
            </article>

            <article>
                <span><?= adminEscape($text['media_count']) ?></span>
                <strong><?= (int)$summary['media'] ?></strong>
            </article>

            <article>
                <span><?= adminEscape($text['cms_source']) ?></span>
                <strong>HERO_CAROUSEL</strong>
            </article>
        </section>

        <?php if (($view['can_edit'] ?? false) === true): ?>
            <?php
            adminHomeHeroRenderSectionEditor(
                $view['section_form'] ?? [],
                $text
            );
            ?>
        <?php endif; ?>
        <section class="hero-admin-panel">
            <header class="hero-admin-panel__header">
                <div>
                    <span>CMS</span>

                    <h2>
                        <?= adminEscape($text['section_content']) ?>
                    </h2>

                    <p>
                        <?= adminEscape(
                            $text['section_content_description']
                        ) ?>
                    </p>
                </div>
            </header>

            <div class="hero-admin-language-grid">
                <?php foreach (['en', 'ar'] as $languageCode): ?>
                    <?php
                    adminHomeHeroRenderSectionLanguage(
                        $translations[$languageCode] ?? [],
                        $languageCode,
                        $text
                    );
                    ?>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="hero-admin-panel">
            <header class="hero-admin-panel__header">
                <div>
                    <span>
                        <?= adminEscape(
                            (string)count($scenes)
                        ) ?>
                    </span>

                    <h2><?= adminEscape($text['scenes']) ?></h2>

                    <p>
                        <?= adminEscape(
                            $text['scenes_description']
                        ) ?>
                    </p>
                </div>

                <p class="hero-admin-future-note">
                    <?= adminIcon('shield') ?>
                    <?= adminEscape($text['future_editing']) ?>
                </p>
            </header>

            <div class="hero-admin-scenes">
                <?php foreach ($scenes as $scene): ?>
                    <?php
                    $sceneId =
                        (int)($scene['id'] ?? 0);

                    adminHomeHeroRenderScene(
                        $scene,
                        $text,
                        is_array(
                            $view['scene_forms'][$sceneId]
                                ?? null
                        )
                            ? $view['scene_forms'][$sceneId]
                            : [],
                        (bool)($view['can_edit'] ?? false),
                        (bool)($view['can_publish'] ?? false),
                        (bool)($view['can_manage_media'] ?? false)
                    );
                    ?>
                <?php endforeach; ?>
            </div>
        </section>

    </div>
    <?php
}
