<?php

declare(strict_types=1);

function adminHomeStatisticsStatusText(
    array $text,
    string $status
): string {
    return match ($status) {
        'PUBLISHED' =>
            $text['status_published'],
        'INACTIVE' =>
            $text['status_inactive'],
        default =>
            $text['status_draft'],
    };
}

function adminHomeStatisticsErrorText(
    array $text,
    string $error
): string {
    return match ($error) {
        'required' =>
            $text['required'],
        'invalid_value' =>
            $text['invalid_value'],
        'invalid_suffix' =>
            $text['invalid_suffix'],
        'invalid_icon' =>
            $text['invalid_icon'],
        'invalid_order' =>
            $text['invalid_order'],
        'invalid_status' =>
            $text['invalid_status'],
        'invalid_item' =>
            $text['invalid_item'],
        'publish_permission_required' =>
            $text[
                'publish_permission_required'
            ],
        'label_too_long' =>
            $text['label_too_long'],
        'save_failed' =>
            $text['save_failed'],
        default =>
            $text['validation_error'],
    };
}

function adminHomeStatisticsRenderError(
    array $errors,
    string $field,
    array $text
): void {
    if (!isset($errors[$field])) {
        return;
    }

    ?>
    <small
        class="statistics-editor__error"
        role="alert"
    >
        <?= adminEscape(
            adminHomeStatisticsErrorText(
                $text,
                (string)$errors[$field]
            )
        ) ?>
    </small>
    <?php
}

function adminHomeStatisticsRenderView(
    array $view,
    array $text,
    string $language
): void {
    if (($view['found'] ?? false) !== true) {
        adminRenderEmptyState([
            'title' => $text['load_failed'],
            'description' =>
                $text[
                    'load_failed_description'
                ],
            'icon' => 'reports',
        ]);

        return;
    }

    $section =
        $view['section'] ?? [];

    $items =
        $view['items'] ?? [];

    $forms =
        $view['forms'] ?? [];

    $canEdit =
        (bool)($view['can_edit'] ?? false);

    $canPublish =
        (bool)($view['can_publish'] ?? false);

    ?>
    <div class="statistics-admin">

        <header class="statistics-admin__header">

            <div>
                <p class="statistics-admin__eyebrow">
                    <?= adminIcon('reports') ?>
                    <span>
                        <?= adminEscape(
                            $text['statistics']
                        ) ?>
                    </span>
                </p>

                <h2>
                    <?= adminEscape(
                        $text[
                            'statistics_manager'
                        ]
                    ) ?>
                </h2>

                <p class="statistics-admin__intro">
                    <?= adminEscape(
                        $text['intro']
                    ) ?>
                </p>
            </div>

            <div class="statistics-admin__actions">

                <a
                    class="admin-button"
                    href="/admin/home/?lang=<?= adminEscape($language) ?>"
                >
                    <?= adminIcon('arrow-left') ?>
                    <span>
                        <?= adminEscape(
                            $text['back_home']
                        ) ?>
                    </span>
                </a>

                <a
                    class="admin-button admin-button--primary"
                    href="/?lang=<?= adminEscape($language) ?>#business-statistics"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <?= adminIcon('external') ?>
                    <span>
                        <?= adminEscape(
                            $text[
                                'public_homepage'
                            ]
                        ) ?>
                    </span>
                </a>

            </div>

        </header>

        <section
            class="statistics-admin__summary"
            aria-label="<?= adminEscape(
                $text['statistics']
            ) ?>"
        >
            <span>
                <strong><?= count($items) ?></strong>
                <?= adminEscape(
                    $text['statistics']
                ) ?>
            </span>

            <span>
                <?= adminEscape(
                    $text['status']
                ) ?>:
                <strong>
                    <?= adminEscape(
                        adminHomeStatisticsStatusText(
                            $text,
                            (string)(
                                $section[
                                    'status'
                                ]
                                ?? 'DRAFT'
                            )
                        )
                    ) ?>
                </strong>
            </span>
        </section>

        <div class="statistics-admin__grid">

            <?php foreach ($items as $item): ?>

                <?php
                $itemId =
                    (int)($item['id'] ?? 0);

                $settings =
                    $item['settings'] ?? [];

                $translations =
                    $item['translations'] ?? [];

                $form =
                    $forms[$itemId] ?? [];

                $values =
                    $form['values'] ?? [];

                $errors =
                    $form['errors'] ?? [];

                $value =
                    (string)(
                        $values['value']
                        ?? $settings['value']
                        ?? ''
                    );

                $suffix =
                    (string)(
                        $values['suffix']
                        ?? $settings['suffix']
                        ?? ''
                    );

                $iconKey =
                    (string)(
                        $values['icon_key']
                        ?? $settings['icon_key']
                        ?? ''
                    );

                $labelEn =
                    (string)(
                        $values['label_en']
                        ?? $translations[
                            'en'
                        ]['label']
                        ?? ''
                    );

                $labelAr =
                    (string)(
                        $values['label_ar']
                        ?? $translations[
                            'ar'
                        ]['label']
                        ?? ''
                    );

                $displayOrder =
                    (string)(
                        $values[
                            'display_order'
                        ]
                        ?? $item[
                            'display_order'
                        ]
                        ?? ''
                    );

                $enabled =
                    (string)(
                        $values['is_enabled']
                        ?? (
                            (int)(
                                $item[
                                    'is_enabled'
                                ]
                                ?? 0
                            ) === 1
                                ? '1'
                                : '0'
                        )
                    ) === '1';

                $existingStatus =
                    (string)(
                        $item['status']
                        ?? 'DRAFT'
                    );

                $selectedStatus =
                    (string)(
                        $values['status']
                        ?? $existingStatus
                    );
                ?>

                <article
                    class="statistics-editor"
                    id="statistic-<?= $itemId ?>"
                >

                    <header
                        class="statistics-editor__header"
                    >

                        <div
                            class="statistics-editor__preview"
                        >
                            <span
                                class="statistics-editor__preview-value"
                            >
                                <?= adminEscape(
                                    $value .
                                    $suffix
                                ) ?>
                            </span>

                            <span
                                class="statistics-editor__preview-label"
                            >
                                <?= adminEscape(
                                    $language === 'ar'
                                        ? $labelAr
                                        : $labelEn
                                ) ?>
                            </span>
                        </div>

                        <div
                            class="statistics-editor__meta"
                        >
                            <code>
                                <?= adminEscape(
                                    (string)(
                                        $item[
                                            'item_key'
                                        ]
                                        ?? ''
                                    )
                                ) ?>
                            </code>

                            <span>
                                <?= adminEscape(
                                    adminHomeStatisticsStatusText(
                                        $text,
                                        $existingStatus
                                    )
                                ) ?>
                            </span>
                        </div>

                    </header>

                    <?php if ($errors !== []): ?>
                        <div
                            class="statistics-editor__validation"
                            role="alert"
                        >
                            <?= adminIcon('shield') ?>
                            <span>
                                <?= adminEscape(
                                    $text[
                                        'validation_error'
                                    ]
                                ) ?>
                            </span>
                        </div>
                    <?php endif; ?>

                    <form
                        method="post"
                        action=""
                        class="statistics-editor__form"
                    >
                        <input
                            type="hidden"
                            name="_csrf"
                            value="<?= adminEscape(
                                adminCsrfToken()
                            ) ?>"
                        >

                        <input
                            type="hidden"
                            name="statistics_action"
                            value="save_statistic"
                        >

                        <input
                            type="hidden"
                            name="item_id"
                            value="<?= $itemId ?>"
                        >

                        <div
                            class="statistics-editor__fields"
                        >

                            <div>
                                <label
                                    for="statistics-value-<?= $itemId ?>"
                                >
                                    <?= adminEscape(
                                        $text['value']
                                    ) ?>
                                </label>

                                <input
                                    id="statistics-value-<?= $itemId ?>"
                                    type="text"
                                    name="value"
                                    maxlength="30"
                                    value="<?= adminEscape($value) ?>"
                                    required
                                    <?= !$canEdit ? 'disabled' : '' ?>
                                >

                                <?php
                                adminHomeStatisticsRenderError(
                                    $errors,
                                    'value',
                                    $text
                                );
                                ?>
                            </div>

                            <div>
                                <label
                                    for="statistics-suffix-<?= $itemId ?>"
                                >
                                    <?= adminEscape(
                                        $text['suffix']
                                    ) ?>
                                </label>

                                <input
                                    id="statistics-suffix-<?= $itemId ?>"
                                    type="text"
                                    name="suffix"
                                    maxlength="10"
                                    value="<?= adminEscape($suffix) ?>"
                                    <?= !$canEdit ? 'disabled' : '' ?>
                                >

                                <?php
                                adminHomeStatisticsRenderError(
                                    $errors,
                                    'suffix',
                                    $text
                                );
                                ?>
                            </div>

                            <div>
                                <label
                                    for="statistics-icon-<?= $itemId ?>"
                                >
                                    <?= adminEscape(
                                        $text['icon']
                                    ) ?>
                                </label>

                                <select
                                    id="statistics-icon-<?= $itemId ?>"
                                    name="icon_key"
                                    <?= !$canEdit ? 'disabled' : '' ?>
                                >
                                    <?php foreach (
                                        adminHomeStatisticsAllowedIcons()
                                        as $allowedIcon
                                    ): ?>
                                        <option
                                            value="<?= adminEscape($allowedIcon) ?>"
                                            <?= $iconKey === $allowedIcon ? 'selected' : '' ?>
                                        >
                                            <?= adminEscape($allowedIcon) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <?php
                                adminHomeStatisticsRenderError(
                                    $errors,
                                    'icon_key',
                                    $text
                                );
                                ?>
                            </div>

                            <div>
                                <label
                                    for="statistics-order-<?= $itemId ?>"
                                >
                                    <?= adminEscape(
                                        $text[
                                            'display_order'
                                        ]
                                    ) ?>
                                </label>

                                <input
                                    id="statistics-order-<?= $itemId ?>"
                                    type="number"
                                    name="display_order"
                                    min="1"
                                    max="9999"
                                    step="1"
                                    value="<?= adminEscape(
                                        $displayOrder
                                    ) ?>"
                                    required
                                    <?= !$canEdit ? 'disabled' : '' ?>
                                >

                                <?php
                                adminHomeStatisticsRenderError(
                                    $errors,
                                    'display_order',
                                    $text
                                );
                                ?>
                            </div>

                            <div>
                                <label
                                    for="statistics-status-<?= $itemId ?>"
                                >
                                    <?= adminEscape(
                                        $text['status']
                                    ) ?>
                                </label>

                                <select
                                    id="statistics-status-<?= $itemId ?>"
                                    name="status"
                                    <?= !$canEdit ? 'disabled' : '' ?>
                                >
                                    <?php foreach (
                                        [
                                            'DRAFT',
                                            'PUBLISHED',
                                            'INACTIVE',
                                        ]
                                        as $statusValue
                                    ): ?>

                                        <?php
                                        $touchesPublished =
                                            $statusValue
                                                !== $existingStatus
                                            && (
                                                $statusValue
                                                    === 'PUBLISHED'
                                                || $existingStatus
                                                    === 'PUBLISHED'
                                            );

                                        $disabled =
                                            !$canPublish
                                            && $touchesPublished;
                                        ?>

                                        <option
                                            value="<?= adminEscape($statusValue) ?>"
                                            <?= $selectedStatus === $statusValue ? 'selected' : '' ?>
                                            <?= $disabled ? 'disabled' : '' ?>
                                        >
                                            <?= adminEscape(
                                                adminHomeStatisticsStatusText(
                                                    $text,
                                                    $statusValue
                                                )
                                            ) ?>
                                        </option>

                                    <?php endforeach; ?>
                                </select>

                                <?php
                                adminHomeStatisticsRenderError(
                                    $errors,
                                    'status',
                                    $text
                                );
                                ?>
                            </div>

                            <label
                                class="statistics-editor__toggle"
                            >
                                <input
                                    type="checkbox"
                                    name="is_enabled"
                                    value="1"
                                    <?= $enabled ? 'checked' : '' ?>
                                    <?= !$canEdit ? 'disabled' : '' ?>
                                >

                                <span>
                                    <?= adminEscape(
                                        $text['enabled']
                                    ) ?>
                                </span>
                            </label>

                        </div>

                        <div
                            class="statistics-editor__translations"
                        >

                            <div>
                                <label
                                    for="statistics-label-en-<?= $itemId ?>"
                                >
                                    <?= adminEscape(
                                        $text['label_en']
                                    ) ?>
                                </label>

                                <input
                                    id="statistics-label-en-<?= $itemId ?>"
                                    type="text"
                                    name="label_en"
                                    maxlength="255"
                                    dir="ltr"
                                    value="<?= adminEscape($labelEn) ?>"
                                    required
                                    <?= !$canEdit ? 'disabled' : '' ?>
                                >

                                <?php
                                adminHomeStatisticsRenderError(
                                    $errors,
                                    'label_en',
                                    $text
                                );
                                ?>
                            </div>

                            <div>
                                <label
                                    for="statistics-label-ar-<?= $itemId ?>"
                                >
                                    <?= adminEscape(
                                        $text['label_ar']
                                    ) ?>
                                </label>

                                <input
                                    id="statistics-label-ar-<?= $itemId ?>"
                                    type="text"
                                    name="label_ar"
                                    maxlength="255"
                                    dir="rtl"
                                    value="<?= adminEscape($labelAr) ?>"
                                    required
                                    <?= !$canEdit ? 'disabled' : '' ?>
                                >

                                <?php
                                adminHomeStatisticsRenderError(
                                    $errors,
                                    'label_ar',
                                    $text
                                );
                                ?>
                            </div>

                        </div>

                        <?php if (
                            isset(
                                $errors['_form']
                            )
                        ): ?>
                            <div
                                class="statistics-editor__form-error"
                                role="alert"
                            >
                                <?= adminEscape(
                                    adminHomeStatisticsErrorText(
                                        $text,
                                        (string)$errors[
                                            '_form'
                                        ]
                                    )
                                ) ?>
                            </div>
                        <?php endif; ?>

                        <footer
                            class="statistics-editor__footer"
                        >
                            <span>
                                <?= adminEscape(
                                    $text['item_key']
                                ) ?>:
                                <code>
                                    <?= adminEscape(
                                        (string)(
                                            $item[
                                                'item_key'
                                            ]
                                            ?? ''
                                        )
                                    ) ?>
                                </code>
                            </span>

                            <button
                                type="submit"
                                class="admin-button admin-button--primary"
                                <?= !$canEdit ? 'disabled' : '' ?>
                            >
                                <?= adminIcon('check') ?>
                                <span>
                                    <?= adminEscape(
                                        $text['save']
                                    ) ?>
                                </span>
                            </button>
                        </footer>

                    </form>

                </article>

            <?php endforeach; ?>

        </div>

    </div>
    <?php
}
