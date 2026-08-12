<?php

declare(strict_types=1);

function adminHomeRenderValue(
    mixed $value,
    string $fallback
): string {
    $value = trim((string)$value);

    return $value !== ''
        ? $value
        : $fallback;
}

function adminHomeSectionIcon(string $sectionKey): string
{
    return match ($sectionKey) {
        'hero' => 'sparkles',
        'statistics' => 'reports',
        'business_divisions' => 'website',
        'why_hidayath' => 'shield',
        'team' => 'employees',
        'location_reviews' => 'website',
        'cta' => 'external',
        default => 'content',
    };
}

function adminHomeRenderView(
    array $view,
    array $text,
    string $language
): void {
    if (($view['found'] ?? false) !== true) {
        adminRenderEmptyState([
            'title' => $text['page_missing'],
            'description' =>
                $text['page_missing_description'],
            'icon' => 'website',
        ]);

        return;
    }

    $page = $view['page'];
    $translations = $view['translations'];
    $sections = $view['sections'];

    $sectionCount = count($sections);
    $publishedCount = 0;
    $draftCount = 0;
    $enabledCount = 0;
    $itemCount = 0;

    foreach ($sections as $section) {
        if (($section['status'] ?? '') === 'PUBLISHED') {
            $publishedCount++;
        }

        if (($section['status'] ?? '') === 'DRAFT') {
            $draftCount++;
        }

        if ((int)($section['is_enabled'] ?? 0) === 1) {
            $enabledCount++;
        }

        $itemCount += (int)($section['item_count'] ?? 0);
    }

    $languageCount = count(
        array_filter(
            ['en', 'ar'],
            static fn(string $code): bool =>
                isset($translations[$code])
        )
    );
    ?>

    <div class="home-cms-dashboard">

        <header class="home-cms-hero">
            <div class="home-cms-hero__content">
                <p class="home-cms-hero__eyebrow">
                    <?= adminIcon('website') ?>
                    <span><?= adminEscape($text['homepage_management']) ?></span>
                </p>

                <div class="home-cms-hero__title-row">
                    <h2><?= adminEscape($text['home']) ?></h2>

                    <?php
                    adminRenderBadge(
                        (string)$page['status_label'],
                        (string)$page['status_variant']
                    );
                    ?>
                </div>

                <p class="home-cms-hero__intro">
                    <?= adminEscape($text['intro']) ?>
                </p>

                <div class="home-cms-hero__meta">
                    <span>
                        <strong><?= adminEscape($text['slug']) ?>:</strong>
                        <?= adminEscape((string)$page['slug']) ?>
                    </span>

                    <span aria-hidden="true">•</span>

                    <span>
                        <strong><?= adminEscape($text['template']) ?>:</strong>
                        <?= adminEscape((string)$page['template_key']) ?>
                    </span>

                    <span aria-hidden="true">•</span>

                    <span>
                        <strong><?= adminEscape($text['updated_at']) ?>:</strong>
                        <?= adminEscape((string)$page['updated_display']) ?>
                    </span>
                </div>
            </div>

            <div class="home-cms-hero__actions">
                <span class="home-cms-readonly">
                    <?= adminIcon('shield') ?>
                    <?= adminEscape($text['read_only']) ?>
                </span>

                <a
                    class="admin-button admin-button--primary"
                    href="/?lang=<?= adminEscape($language) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <?= adminIcon('external') ?>
                    <span><?= adminEscape($text['public_homepage']) ?></span>
                </a>
            </div>
        </header>

        <section
            class="home-cms-kpi-grid"
            aria-label="<?= adminEscape($text['page_information']) ?>"
        >
            <article class="home-cms-kpi">
                <span class="home-cms-kpi__icon">
                    <?= adminIcon('content') ?>
                </span>
                <div>
                    <span><?= adminEscape($text['sections']) ?></span>
                    <strong><?= adminEscape((string)$sectionCount) ?></strong>
                    <small>
                        <?= adminEscape((string)$enabledCount) ?>
                        <?= adminEscape($text['enabled']) ?>
                    </small>
                </div>
            </article>

            <article class="home-cms-kpi">
                <span class="home-cms-kpi__icon">
                    <?= adminIcon('check') ?>
                </span>
                <div>
                    <span><?= adminEscape($text['published']) ?></span>
                    <strong><?= adminEscape((string)$publishedCount) ?></strong>
                    <small><?= adminEscape($text['sections']) ?></small>
                </div>
            </article>

            <article class="home-cms-kpi">
                <span class="home-cms-kpi__icon">
                    <?= adminIcon('language') ?>
                </span>
                <div>
                    <span><?= adminEscape($text['translations']) ?></span>
                    <strong><?= adminEscape((string)$languageCount) ?></strong>
                    <small>EN / AR</small>
                </div>
            </article>

            <article class="home-cms-kpi">
                <span class="home-cms-kpi__icon">
                    <?= adminIcon('website') ?>
                </span>
                <div>
                    <span><?= adminEscape($text['items']) ?></span>
                    <strong><?= adminEscape((string)$itemCount) ?></strong>
                    <small><?= adminEscape($text['items']) ?></small>
                </div>
            </article>
        </section>

        <?php if ($draftCount > 0): ?>
            <section class="home-cms-notice">
                <?= adminIcon('shield') ?>
                <div>
                    <strong>
                        <?= adminEscape((string)$draftCount) ?>
                        <?= adminEscape($text['draft']) ?>
                    </strong>
                    <p><?= adminEscape($text['read_only_description']) ?></p>
                </div>
            </section>
        <?php endif; ?>

        <section
            class="home-cms-panel"
            aria-labelledby="home-page-information"
        >
            <header class="home-cms-panel__header">
                <div>
                    <p class="home-cms-panel__eyebrow">
                        CMS
                    </p>

                    <h3 id="home-page-information">
                        <?= adminEscape($text['page_information']) ?>
                    </h3>

                    <p>
                        <?= adminEscape(
                            $text['page_information_description']
                        ) ?>
                    </p>
                </div>
            </header>

            <div class="home-cms-info-grid">
                <article>
                    <span><?= adminEscape($text['status']) ?></span>
                    <div>
                        <?php
                        adminRenderBadge(
                            (string)$page['status_label'],
                            (string)$page['status_variant']
                        );
                        ?>
                    </div>
                </article>

                <article>
                    <span><?= adminEscape($text['slug']) ?></span>
                    <strong dir="ltr">
                        <?= adminEscape((string)$page['slug']) ?>
                    </strong>
                </article>

                <article>
                    <span><?= adminEscape($text['template']) ?></span>
                    <strong>
                        <?= adminEscape((string)$page['template_key']) ?>
                    </strong>
                </article>

                <article>
                    <span><?= adminEscape($text['homepage']) ?></span>
                    <strong>
                        <?= adminEscape(
                            (int)$page['is_homepage'] === 1
                                ? $text['yes']
                                : $text['no']
                        ) ?>
                    </strong>
                </article>

                <article>
                    <span><?= adminEscape($text['published_at']) ?></span>
                    <strong>
                        <?= adminEscape(
                            (string)$page['published_display']
                        ) ?>
                    </strong>
                </article>

                <article>
                    <span><?= adminEscape($text['updated_at']) ?></span>
                    <strong>
                        <?= adminEscape(
                            (string)$page['updated_display']
                        ) ?>
                    </strong>
                </article>
            </div>
        </section>

        <section
            class="home-cms-panel"
            aria-labelledby="home-translations"
        >
            <header class="home-cms-panel__header">
                <div>
                    <p class="home-cms-panel__eyebrow">
                        EN / AR
                    </p>

                    <h3 id="home-translations">
                        <?= adminEscape($text['translations']) ?>
                    </h3>

                    <p>
                        <?= adminEscape(
                            $text['translations_description']
                        ) ?>
                    </p>
                </div>
            </header>

            <div class="home-cms-language-grid">

                <?php foreach (['en', 'ar'] as $translationLanguage): ?>
                    <?php
                    $translation =
                        $translations[$translationLanguage] ?? [];

                    $languageLabel =
                        $translationLanguage === 'ar'
                            ? $text['arabic']
                            : $text['english'];
                    ?>

                    <article
                        class="home-cms-language-card"
                        dir="<?= $translationLanguage === 'ar' ? 'rtl' : 'ltr' ?>"
                    >
                        <header class="home-cms-language-card__header">
                            <div>
                                <span class="home-cms-language-card__code">
                                    <?= adminEscape(
                                        strtoupper($translationLanguage)
                                    ) ?>
                                </span>

                                <strong>
                                    <?= adminEscape($languageLabel) ?>
                                </strong>
                            </div>

                            <?php
                            adminRenderBadge(
                                isset($translations[$translationLanguage])
                                    ? $text['yes']
                                    : $text['no'],
                                isset($translations[$translationLanguage])
                                    ? 'success'
                                    : 'neutral'
                            );
                            ?>
                        </header>

                        <dl>
                            <div>
                                <dt><?= adminEscape($text['title']) ?></dt>
                                <dd>
                                    <?= adminEscape(
                                        adminHomeRenderValue(
                                            $translation['title'] ?? null,
                                            $text['not_available']
                                        )
                                    ) ?>
                                </dd>
                            </div>

                            <div>
                                <dt><?= adminEscape($text['meta_title']) ?></dt>
                                <dd>
                                    <?= adminEscape(
                                        adminHomeRenderValue(
                                            $translation['meta_title'] ?? null,
                                            $text['not_available']
                                        )
                                    ) ?>
                                </dd>
                            </div>

                            <div>
                                <dt>
                                    <?= adminEscape(
                                        $text['meta_description']
                                    ) ?>
                                </dt>
                                <dd>
                                    <?= adminEscape(
                                        adminHomeRenderValue(
                                            $translation['meta_description']
                                                ?? null,
                                            $text['not_available']
                                        )
                                    ) ?>
                                </dd>
                            </div>

                            <div>
                                <dt>
                                    <?= adminEscape(
                                        $text['canonical_url']
                                    ) ?>
                                </dt>
                                <dd dir="ltr">
                                    <?= adminEscape(
                                        adminHomeRenderValue(
                                            $translation['canonical_url']
                                                ?? null,
                                            $text['not_available']
                                        )
                                    ) ?>
                                </dd>
                            </div>
                        </dl>
                    </article>
                <?php endforeach; ?>

            </div>
        </section>

        <section
            class="home-cms-panel home-cms-panel--sections"
            aria-labelledby="home-sections"
        >
            <header class="home-cms-panel__header">
                <div>
                    <p class="home-cms-panel__eyebrow">
                        <?= adminEscape((string)$sectionCount) ?>
                        <?= adminEscape($text['sections']) ?>
                    </p>

                    <h3 id="home-sections">
                        <?= adminEscape($text['sections']) ?>
                    </h3>

                    <p>
                        <?= adminEscape(
                            $text['sections_description']
                        ) ?>
                    </p>
                </div>
            </header>

            <div class="home-cms-section-list">

                <?php foreach ($sections as $section): ?>
                    <article class="home-cms-section-row">

                        <div class="home-cms-section-row__order">
                            <?= adminEscape(
                                str_pad(
                                    (string)$section['display_order'],
                                    2,
                                    '0',
                                    STR_PAD_LEFT
                                )
                            ) ?>
                        </div>

                        <div class="home-cms-section-row__identity">
                            <span class="home-cms-section-row__icon">
                                <?= adminIcon(
                                    adminHomeSectionIcon(
                                        (string)$section['section_key']
                                    )
                                ) ?>
                            </span>

                            <div>
                                <strong>
                                    <?= adminEscape(
                                        (string)$section['label']
                                    ) ?>
                                </strong>

                                <small>
                                    <?= adminEscape(
                                        (string)$section['section_key']
                                    ) ?>
                                </small>
                            </div>
                        </div>

                        <div class="home-cms-section-row__type">
                            <span><?= adminEscape($text['type']) ?></span>
                            <strong>
                                <?= adminEscape(
                                    (string)$section['section_type']
                                ) ?>
                            </strong>
                        </div>

                        <div class="home-cms-section-row__metric">
                            <span>
                                <?= adminEscape(
                                    $text['section_translations']
                                ) ?>
                            </span>

                            <strong>
                                <?= adminEscape(
                                    (string)$section['translation_count']
                                ) ?>
                            </strong>
                        </div>

                        <div class="home-cms-section-row__metric">
                            <span><?= adminEscape($text['items']) ?></span>

                            <strong>
                                <?= adminEscape(
                                    (string)$section['item_count']
                                ) ?>
                            </strong>
                        </div>

                        <div class="home-cms-section-row__status">
                            <?php
                            adminRenderBadge(
                                (int)$section['is_enabled'] === 1
                                    ? $text['yes']
                                    : $text['no'],
                                (int)$section['is_enabled'] === 1
                                    ? 'success'
                                    : 'neutral'
                            );

                            adminRenderBadge(
                                (string)$section['status_label'],
                                (string)$section['status_variant']
                            );
                            ?>
                        </div>

                        <div class="home-cms-section-row__future">
                            <?php
                            $sectionKey =
                                (string)($section['section_key'] ?? '');

                            $manager = match ($sectionKey) {
                                'hero' => [
                                    'url' => '/admin/home/hero/',
                                    'icon' => 'sparkles',
                                    'label' => $text['hero'],
                                ],
                                'statistics' => [
                                    'url' => '/admin/home/statistics/',
                                    'icon' => 'reports',
                                    'label' => $text['statistics'],
                                ],
                                'business_divisions' => [
                                    'url' => '/admin/home/business-divisions/',
                                    'icon' => 'website',
                                    'label' => $text['business_divisions'],
                                ],
                                'why_hidayath' => [
                                    'url' => '/admin/home/why-hidayath/',
                                    'icon' => 'shield',
                                    'label' => $text['why_hidayath'],
                                ],
                                'team' => [
                                    'url' => '/admin/home/team/',
                                    'icon' => 'employees',
                                    'label' => $text['team'],
                                ],
                                'location_reviews' => [
                                    'url' => '/admin/home/location-reviews/',
                                    'icon' => 'website',
                                    'label' => $text['location_reviews'],
                                ],
                                'cta' => [
                                    'url' => '/admin/home/call-to-action/',
                                    'icon' => 'external',
                                    'label' => $text['cta'],
                                ],
                                default => null,
                            };
                            ?>

                            <?php if ($manager !== null): ?>
                                <a
                                    class="home-cms-section-manage-link"
                                    href="<?= adminEscape(
                                        $manager['url']
                                        . '?lang='
                                        . rawurlencode($language)
                                    ) ?>"
                                >
                                    <?= adminIcon(
                                        (string)$manager['icon']
                                    ) ?>
                                    <span>
                                        <?= adminEscape(
                                            (string)$manager['label']
                                        ) ?>
                                    </span>
                                </a>
                            <?php else: ?>
                                <span>
                                    <?= adminEscape($text['read_only']) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                    </article>
                <?php endforeach; ?>

            </div>
        </section>

    </div>
    <?php
}
