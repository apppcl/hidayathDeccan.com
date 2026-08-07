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
    ?>
    <header class="home-cms-header">
        <div>
            <p class="home-cms-header__eyebrow">
                <?= adminEscape($text['homepage_management']) ?>
            </p>

            <h2><?= adminEscape($text['home']) ?></h2>

            <p><?= adminEscape($text['intro']) ?></p>
        </div>

        <div class="home-cms-header__actions">
            <span class="home-cms-readonly">
                <?= adminEscape($text['read_only']) ?>
            </span>

            <a
                class="admin-button admin-button--secondary"
                href="/?lang=<?= adminEscape($language) ?>"
                target="_blank"
                rel="noopener"
            >
                <?= adminEscape($text['public_homepage']) ?>
            </a>
        </div>
    </header>

    <section class="home-cms-notice">
        <strong><?= adminEscape($text['read_only']) ?></strong>
        <p><?= adminEscape($text['read_only_description']) ?></p>
    </section>

    <section
        class="home-cms-section"
        aria-labelledby="home-page-information"
    >
        <header class="home-cms-section__header">
            <div>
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

        <div class="home-cms-summary-grid">
            <article class="home-cms-summary-card">
                <span><?= adminEscape($text['status']) ?></span>
                <strong>
                    <?php
                    adminRenderBadge(
                        (string)$page['status_label'],
                        (string)$page['status_variant']
                    );
                    ?>
                </strong>
            </article>

            <article class="home-cms-summary-card">
                <span><?= adminEscape($text['slug']) ?></span>
                <strong><?= adminEscape((string)$page['slug']) ?></strong>
            </article>

            <article class="home-cms-summary-card">
                <span><?= adminEscape($text['template']) ?></span>
                <strong><?= adminEscape((string)$page['template_key']) ?></strong>
            </article>

            <article class="home-cms-summary-card">
                <span><?= adminEscape($text['homepage']) ?></span>
                <strong>
                    <?= adminEscape(
                        (int)$page['is_homepage'] === 1
                            ? $text['yes']
                            : $text['no']
                    ) ?>
                </strong>
            </article>

            <article class="home-cms-summary-card">
                <span><?= adminEscape($text['published_at']) ?></span>
                <strong><?= adminEscape((string)$page['published_display']) ?></strong>
            </article>

            <article class="home-cms-summary-card">
                <span><?= adminEscape($text['updated_at']) ?></span>
                <strong><?= adminEscape((string)$page['updated_display']) ?></strong>
            </article>
        </div>
    </section>

    <section
        class="home-cms-section"
        aria-labelledby="home-translations"
    >
        <header class="home-cms-section__header">
            <div>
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
                    <div class="home-cms-language-card__header">
                        <strong><?= adminEscape($languageLabel) ?></strong>
                        <span><?= adminEscape(strtoupper($translationLanguage)) ?></span>
                    </div>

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
                            <dt><?= adminEscape($text['meta_description']) ?></dt>
                            <dd>
                                <?= adminEscape(
                                    adminHomeRenderValue(
                                        $translation['meta_description'] ?? null,
                                        $text['not_available']
                                    )
                                ) ?>
                            </dd>
                        </div>

                        <div>
                            <dt><?= adminEscape($text['canonical_url']) ?></dt>
                            <dd>
                                <?= adminEscape(
                                    adminHomeRenderValue(
                                        $translation['canonical_url'] ?? null,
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
        class="home-cms-section"
        aria-labelledby="home-sections"
    >
        <header class="home-cms-section__header">
            <div>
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

        <div class="home-cms-table-wrap">
            <table class="home-cms-table">
                <thead>
                    <tr>
                        <th scope="col"><?= adminEscape($text['order']) ?></th>
                        <th scope="col"><?= adminEscape($text['section']) ?></th>
                        <th scope="col"><?= adminEscape($text['type']) ?></th>
                        <th scope="col"><?= adminEscape($text['enabled']) ?></th>
                        <th scope="col"><?= adminEscape($text['status']) ?></th>
                        <th scope="col"><?= adminEscape($text['section_translations']) ?></th>
                        <th scope="col"><?= adminEscape($text['items']) ?></th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($sections as $section): ?>
                        <tr>
                            <td>
                                <?= adminEscape(
                                    (string)$section['display_order']
                                ) ?>
                            </td>

                            <td>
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
                            </td>

                            <td>
                                <?= adminEscape(
                                    (string)$section['section_type']
                                ) ?>
                            </td>

                            <td>
                                <?php
                                adminRenderBadge(
                                    (int)$section['is_enabled'] === 1
                                        ? $text['yes']
                                        : $text['no'],
                                    (int)$section['is_enabled'] === 1
                                        ? 'success'
                                        : 'neutral'
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                adminRenderBadge(
                                    (string)$section['status_label'],
                                    (string)$section['status_variant']
                                );
                                ?>
                            </td>

                            <td>
                                <?= adminEscape(
                                    (string)$section['translation_count']
                                ) ?>
                            </td>

                            <td>
                                <?= adminEscape(
                                    (string)$section['item_count']
                                ) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
    <?php
}
