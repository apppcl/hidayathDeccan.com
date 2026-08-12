<?php

declare(strict_types=1);

function adminHomeLocationReviewsErrorText(string $code, array $text): string
{
    return match ($code) {
        'required' => $text['required'],
        'too_long' => $text['too_long'],
        'invalid' => $text['invalid'],
        'publish_permission_required' => $text['publish_permission_required'],
        default => $text['save_failed'],
    };
}

function adminHomeLocationReviewsRenderError(array $errors, string $field, array $text): void
{
    if (!isset($errors[$field])) {
        return;
    }
    ?>
    <p class="location-reviews-admin__error">
        <?= adminEscape(adminHomeLocationReviewsErrorText((string)$errors[$field], $text)) ?>
    </p>
    <?php
}

function adminHomeLocationReviewsLanguageFields(
    string $languageCode,
    array $values,
    array $errors,
    array $text,
    bool $canEdit
): void {
    $isArabic = $languageCode === 'ar';
    ?>
    <section class="location-reviews-admin__language" dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">
        <header>
            <strong><?= adminEscape($isArabic ? $text['arabic'] : $text['english']) ?></strong>
            <span><?= adminEscape(strtoupper($languageCode)) ?></span>
        </header>
        <?php foreach (['kicker', 'heading', 'description'] as $field): ?>
            <?php $id = 'location-reviews-' . $languageCode . '-' . $field; ?>
            <div class="location-reviews-admin__field">
                <label for="<?= adminEscape($id) ?>"><?= adminEscape($text[$field]) ?></label>
                <?php if ($field === 'description'): ?>
                    <textarea id="<?= adminEscape($id) ?>" name="translations[<?= $languageCode ?>][<?= $field ?>]" rows="4" maxlength="500" required <?= $canEdit ? '' : 'disabled' ?>><?= adminEscape((string)($values[$field] ?? '')) ?></textarea>
                <?php else: ?>
                    <input id="<?= adminEscape($id) ?>" type="text" name="translations[<?= $languageCode ?>][<?= $field ?>]" value="<?= adminEscape((string)($values[$field] ?? '')) ?>" maxlength="<?= $field === 'kicker' ? '255' : '500' ?>" required <?= $canEdit ? '' : 'disabled' ?>>
                <?php endif; ?>
                <?php adminHomeLocationReviewsRenderError($errors, $field, $text); ?>
            </div>
        <?php endforeach; ?>
    </section>
    <?php
}

function adminHomeLocationReviewsRenderView(array $view, array $text, string $language): void
{
    $section = is_array($view['section'] ?? null) ? $view['section'] : [];
    $form = is_array($view['form'] ?? null) ? $view['form'] : [];
    $values = is_array($form['values'] ?? null) ? $form['values'] : [];
    $errors = is_array($form['errors'] ?? null) ? $form['errors'] : [];
    $summary = is_array($view['summary'] ?? null) ? $view['summary'] : [];
    $canEdit = (bool)($view['can_edit'] ?? false);
    $canPublish = (bool)($view['can_publish'] ?? false);
    $status = (string)($values['status'] ?? $section['status'] ?? 'DRAFT');
    $enabled = (int)($values['is_enabled'] ?? $section['is_enabled'] ?? 0) === 1;
    $cacheStatus = is_int($summary['cache_status'] ?? null)
        ? date('Y-m-d H:i', $summary['cache_status'])
        : $text['not_available'];
    ?>
    <div class="location-reviews-admin">
        <header class="home-cms-hero location-reviews-admin__hero">
            <div class="home-cms-hero__content">
                <p class="home-cms-hero__eyebrow"><?= adminEscape($text['home_cms']) ?></p>
                <div class="home-cms-hero__title-row">
                    <h2><?= adminEscape($text['page_title']) ?></h2>
                    <?php adminRenderBadge(
                        $status === 'PUBLISHED' ? $text['published'] : ($status === 'INACTIVE' ? $text['inactive'] : $text['draft']),
                        $status === 'PUBLISHED' ? 'success' : ($status === 'DRAFT' ? 'warning' : 'neutral')
                    ); ?>
                    <?php adminRenderBadge($enabled ? $text['enabled'] : $text['disabled'], $enabled ? 'success' : 'neutral'); ?>
                </div>
                <p class="home-cms-hero__intro"><?= adminEscape($text['page_description']) ?></p>
            </div>
            <div class="location-reviews-admin__actions">
                <a class="admin-button" href="/admin/home/?lang=<?= rawurlencode($language) ?>"><?= adminEscape($text['back_home']) ?></a>
                <a class="admin-button admin-button--primary" href="/?lang=<?= rawurlencode($language) ?>#location-reviews" target="_blank" rel="noopener noreferrer"><?= adminEscape($text['view_section']) ?></a>
            </div>
        </header>

        <section class="location-reviews-admin__summary" aria-label="<?= adminEscape($text['page_title']) ?>">
            <article><span><?= adminEscape($text['configured']) ?></span><strong><?= adminEscape(($summary['configured'] ?? false) ? $text['yes'] : $text['no']) ?></strong></article>
            <article><span><?= adminEscape($text['review_limit']) ?></span><strong><?= (int)($summary['review_limit'] ?? 3) ?></strong></article>
            <article><span><?= adminEscape($text['cache_duration']) ?></span><strong><?= (int)($summary['cache_duration_minutes'] ?? 360) ?> <?= adminEscape($text['minutes']) ?></strong></article>
            <article><span><?= adminEscape($text['cache_status']) ?></span><strong><?= adminEscape($cacheStatus) ?></strong></article>
        </section>

        <form class="location-reviews-admin__panel" method="post" action="/admin/home/location-reviews/?lang=<?= rawurlencode($language) ?>#section-content" id="section-content">
            <?= adminCsrfField() ?>
            <input type="hidden" name="location_reviews_action" value="save_section">
            <?php adminHomeLocationReviewsRenderError($errors, '_form', $text); ?>

            <header class="location-reviews-admin__panel-header">
                <div><span><?= adminEscape($text['page_title']) ?></span><h3><?= adminEscape($text['section_content']) ?></h3></div>
                <?php if (!$canEdit): ?><strong><?= adminEscape($text['read_only']) ?></strong><?php elseif (!$canPublish): ?><strong><?= adminEscape($text['publish_read_only']) ?></strong><?php endif; ?>
            </header>

            <div class="location-reviews-admin__language-grid">
                <?php foreach (['en', 'ar'] as $languageCode): ?>
                    <?php adminHomeLocationReviewsLanguageFields(
                        $languageCode,
                        is_array($values['translations'][$languageCode] ?? null) ? $values['translations'][$languageCode] : [],
                        is_array($errors['translations'][$languageCode] ?? null) ? $errors['translations'][$languageCode] : [],
                        $text,
                        $canEdit
                    ); ?>
                <?php endforeach; ?>
            </div>

            <section class="location-reviews-admin__configuration">
                <h3><?= adminEscape($text['location_configuration']) ?></h3>
                <div class="location-reviews-admin__field-grid">
                    <?php foreach ([
                        'google_place_id',
                        'location_name_en',
                        'location_name_ar',
                        'address_en',
                        'address_ar',
                        'get_directions_label_en',
                        'get_directions_label_ar',
                        'read_reviews_label_en',
                        'read_reviews_label_ar',
                    ] as $field): ?>
                        <div class="location-reviews-admin__field<?= str_ends_with($field, '_ar') ? ' location-reviews-admin__field--rtl' : '' ?>">
                            <label for="location-reviews-<?= adminEscape($field) ?>"><?= adminEscape($text[$field]) ?></label>
                            <input id="location-reviews-<?= adminEscape($field) ?>" type="text" name="<?= adminEscape($field) ?>" value="<?= adminEscape((string)($values[$field] ?? '')) ?>" maxlength="<?= str_starts_with($field, 'address_') ? '500' : '255' ?>" <?= in_array($field, ['get_directions_label_en', 'get_directions_label_ar', 'read_reviews_label_en', 'read_reviews_label_ar'], true) ? 'required' : '' ?> <?= $canEdit ? '' : 'disabled' ?>>
                            <?php adminHomeLocationReviewsRenderError($errors, $field, $text); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="location-reviews-admin__display">
                <h3><?= adminEscape($text['display']) ?></h3>
                <div class="location-reviews-admin__field-grid">
                    <div class="location-reviews-admin__field">
                        <label for="location-reviews-limit"><?= adminEscape($text['review_limit']) ?></label>
                        <input id="location-reviews-limit" type="number" name="review_limit" min="1" max="5" value="<?= (int)($values['review_limit'] ?? 3) ?>" required <?= $canEdit ? '' : 'disabled' ?>>
                        <small><?= adminEscape($text['review_limit_hint']) ?></small>
                        <?php adminHomeLocationReviewsRenderError($errors, 'review_limit', $text); ?>
                    </div>
                    <div class="location-reviews-admin__field">
                        <label for="location-reviews-cache"><?= adminEscape($text['cache_duration']) ?></label>
                        <input id="location-reviews-cache" type="number" name="cache_duration_minutes" min="15" max="1440" value="<?= (int)($values['cache_duration_minutes'] ?? 360) ?>" required <?= $canEdit ? '' : 'disabled' ?>>
                        <small><?= adminEscape($text['cache_hint']) ?></small>
                        <?php adminHomeLocationReviewsRenderError($errors, 'cache_duration_minutes', $text); ?>
                    </div>
                    <div class="location-reviews-admin__field">
                        <label for="location-reviews-status"><?= adminEscape($text['status']) ?></label>
                        <select id="location-reviews-status" name="status" <?= $canEdit && $canPublish ? '' : 'disabled' ?>>
                            <?php foreach (['DRAFT' => $text['draft'], 'PUBLISHED' => $text['published'], 'INACTIVE' => $text['inactive']] as $value => $label): ?>
                                <option value="<?= $value ?>" <?= $status === $value ? 'selected' : '' ?>><?= adminEscape($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php adminHomeLocationReviewsRenderError($errors, 'status', $text); ?>
                    </div>
                    <label class="location-reviews-admin__enabled">
                        <input type="checkbox" name="is_enabled" value="1" <?= $enabled ? 'checked' : '' ?> <?= $canEdit && $canPublish ? '' : 'disabled' ?>>
                        <span><?= adminEscape($text['enabled']) ?></span>
                    </label>
                </div>
                <p class="location-reviews-admin__note"><?= adminEscape($text['provider_note']) ?></p>
            </section>

            <?php if ($canEdit): ?>
                <footer><button class="admin-button admin-button--primary" type="submit"><?= adminEscape($text['save']) ?></button></footer>
            <?php endif; ?>
        </form>
    </div>
    <?php
}
