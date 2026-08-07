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

function adminHomeHeroRenderScene(
    array $scene,
    array $text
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

    <article class="hero-admin-scene">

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

                    <figure class="hero-admin-media">

                        <?php if (is_array($asset)): ?>
                            <div class="hero-admin-media__preview">
                                <img
                                    src="<?= adminEscape(
                                        (string)$asset['file_path']
                                    ) ?>"
                                    alt=""
                                    loading="lazy"
                                    decoding="async"
                                >
                            </div>

                            <figcaption>
                                <strong>
                                    <?= adminEscape(
                                        $text[$mediaKey]
                                            ?? $mediaKey
                                    ) ?>
                                </strong>

                                <code>
                                    <?= adminEscape(
                                        (string)$asset['file_path']
                                    ) ?>
                                </code>
                            </figcaption>
                        <?php else: ?>
                            <div class="hero-admin-media__missing">
                                <?= adminIcon('image') ?>

                                <span>
                                    <?= adminEscape(
                                        $text['media_missing']
                                    ) ?>
                                </span>
                            </div>
                        <?php endif; ?>

                    </figure>
                <?php endforeach; ?>

            </div>

        </div>

    </article>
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
                    <?= adminIcon('shield') ?>
                    <?= adminEscape($text['read_only']) ?>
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
                    adminHomeHeroRenderScene(
                        $scene,
                        $text
                    );
                    ?>
                <?php endforeach; ?>
            </div>
        </section>

    </div>
    <?php
}
