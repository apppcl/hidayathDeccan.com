<?php

declare(strict_types=1);

$pageTitle = 'Building Saudi Arabia’s Future with Excellence';
$pageDescription = 'Hidayath Deccan Company delivers trading, manufacturing, contracting, general supplies and enterprise IT solutions across Saudi Arabia.';
$currentPage = 'home';

$businessDivisions = [
    [
        'slug' => 'trading',
        'title' => 'Trading',
        'description' => 'Reliable sourcing and distribution partnerships that connect quality products with growing markets.',
        'image' => '/assets/images/divisions/trading.webp',
    ],
    [
        'slug' => 'manufacturing',
        'title' => 'Manufacturing',
        'description' => 'Quality-driven production capabilities built around efficiency, consistency and responsible growth.',
        'image' => '/assets/images/divisions/manufacturing.webp',
    ],
    [
        'slug' => 'contracting',
        'title' => 'Contracting',
        'description' => 'Disciplined project delivery for commercial and industrial requirements across Saudi Arabia.',
        'image' => '/assets/images/divisions/contracting.webp',
    ],
    [
        'slug' => 'general-supplies',
        'title' => 'General Supplies',
        'description' => 'Dependable procurement solutions that keep organizations equipped, productive and prepared.',
        'image' => '/assets/images/divisions/general-supplies.webp',
    ],
    [
        'slug' => 'business-setup',
        'title' => 'Business Setup',
        'description' => 'Practical support for establishing and positioning businesses in the Saudi market.',
        'image' => '/assets/images/divisions/business-setup.webp',
    ],
    [
        'slug' => 'visa-services',
        'title' => 'Visa Services',
        'description' => 'Professional coordination for business and workforce visa requirements with attentive guidance.',
        'image' => '/assets/images/divisions/visa-services.webp',
    ],
    [
        'slug' => 'government-relations',
        'title' => 'Government Relations',
        'description' => 'Experienced liaison support for clear, timely interaction with government entities and processes.',
        'image' => '/assets/images/divisions/government-relations.webp',
    ],
    [
        'slug' => 'technology-solutions',
        'title' => 'Technology Solutions',
        'description' => 'Integrated ERP, cloud and infrastructure solutions that strengthen modern business operations.',
        'image' => '/assets/images/divisions/technology-solutions.webp',
    ],
    [
        'slug' => 'manpower-supply',
        'title' => 'Manpower Supply',
        'description' => 'Skilled, reliable and compliant workforce solutions tailored to support projects, facilities and business operations.',
        'image' => '/assets/images/divisions/manpower-supply.webp',
    ],
    [
        'slug' => 'industrial-plastic-products',
        'title' => 'Industrial & Plastic Products',
        'description' => 'Quality industrial materials and plastic products supplied for manufacturing, construction and diverse commercial applications.',
        'image' => '/assets/images/divisions/industrial-plastic-products.webp',
    ],
];

require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="hero" id="home" aria-labelledby="hero-title">
        <div class="hero-artwork" aria-hidden="true">
            <span class="hero-grid-lines"></span>
            <span class="hero-glow"></span>
            <span class="hero-geometry hero-geometry-one"></span>
            <span class="hero-geometry hero-geometry-two"></span>
        </div>

        <div class="container hero-inner">
            <div class="hero-content">
                <p class="hero-kicker">Hidayath Deccan Company</p>

                <h1 id="hero-title">
                    Building Saudi Arabia’s
                    <span>Future with Excellence</span>
                </h1>

                <div class="business-lines" aria-label="Hidayath Deccan business lines">
                    <p id="businesses">
                        <span>Trading</span>
                        <span>Manufacturing</span>
                        <span>Contracting</span>
                        <span>General Supplies</span>
                    </p>

                    <p id="it-solutions">
                        <span>IT Solutions</span>
                        <span>ERP</span>
                        <span>Cloud</span>
                        <span>Infrastructure</span>
                    </p>
                </div>

                <div class="hero-actions">
                    <a
                        class="button button-quote"
                        href="mailto:<?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>?subject=Request%20a%20Quote"
                    >
                        Request Quote
                    </a>

                    <a class="button button-outline" href="#businesses">
                        Explore Businesses
                        <svg viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M4 10h12M11 5l5 5-5 5"/>
                        </svg>
                    </a>
                </div>
            </div>

            <a class="scroll-indicator" href="#business-statistics" aria-label="Scroll to company statistics">
                <span aria-hidden="true"></span>
                Discover more
            </a>
        </div>
    </section>

    <!-- PROVISIONAL FIGURES: Verify every statistic before final production approval. -->
    <section class="statistics-strip" id="business-statistics" aria-label="Company statistics">
        <div class="container statistics-grid">
            <article class="statistic-item">
                <svg class="statistic-icon" viewBox="0 0 48 48" aria-hidden="true">
                    <circle cx="24" cy="24" r="19"/>
                    <path d="M24 13v12l8 5M16 7l-3-3M32 7l3-3"/>
                </svg>
                <div><strong>15+</strong><span>Years Experience</span></div>
            </article>

            <article class="statistic-item">
                <svg class="statistic-icon" viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M10 13h28v27H10zM17 13V8h14v5M17 22h14M17 30h9"/>
                    <path d="m30 34 3 3 6-7"/>
                </svg>
                <div><strong>500+</strong><span>Completed Projects</span></div>
            </article>

            <article class="statistic-item">
                <svg class="statistic-icon" viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M8 40V17h32v23M15 17V9h18v8M17 25h4M27 25h4M17 32h4M27 32h4M22 40v-5h4v5"/>
                </svg>
                <div><strong>100+</strong><span>Corporate Clients</span></div>
            </article>

            <article class="statistic-item">
                <svg class="statistic-icon" viewBox="0 0 48 48" aria-hidden="true">
                    <circle cx="18" cy="17" r="6"/><circle cx="33" cy="19" r="5"/>
                    <path d="M7 39c0-7 4.5-12 11-12s11 5 11 12M28 29c1.4-.8 3.1-1.2 5-1.2 5.4 0 9 4.2 9 10.2"/>
                </svg>
                <div><strong>50+</strong><span>Employees</span></div>
            </article>

            <article class="statistic-item">
                <svg class="statistic-icon" viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M24 5v12M24 31v12M5 24h12M31 24h12"/>
                    <circle cx="24" cy="24" r="7"/>
                    <circle cx="24" cy="5" r="3"/><circle cx="24" cy="43" r="3"/>
                    <circle cx="5" cy="24" r="3"/><circle cx="43" cy="24" r="3"/>
                </svg>
                <div><strong>10</strong><span>Business Divisions</span></div>
            </article>

            <article class="statistic-item">
                <svg class="statistic-icon" viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M8 27v-5a16 16 0 0 1 32 0v5M8 27h7v12H8zM33 27h7v12h-7zM33 39c-2 3-5 4-9 4"/>
                    <circle cx="22" cy="43" r="2"/>
                </svg>
                <div><strong>24/7</strong><span>Customer Support</span></div>
            </article>
        </div>
    </section>

    <section class="divisions-section" id="divisions" aria-labelledby="divisions-title">
        <svg class="division-icon-library" aria-hidden="true">
            <defs>
                <symbol id="division-icon-trading" viewBox="0 0 32 32">
                    <path d="M5 10h22l-2 16H7L5 10Z"/><path d="M10 10a6 6 0 0 1 12 0M11 18h10M16 13v10"/>
                </symbol>
                <symbol id="division-icon-manufacturing" viewBox="0 0 32 32">
                    <path d="M4 27V14l8 5v-5l8 5V8h7v19H4Z"/><path d="M9 23h2M16 23h2M23 23h2"/>
                </symbol>
                <symbol id="division-icon-contracting" viewBox="0 0 32 32">
                    <path d="M7 27V12h12v15M19 17h6v10M11 16h4M11 21h4M4 27h24"/><path d="m8 12 5-7 5 7"/>
                </symbol>
                <symbol id="division-icon-general-supplies" viewBox="0 0 32 32">
                    <path d="m5 10 11-5 11 5-11 5L5 10Z"/><path d="M5 10v12l11 5 11-5V10M16 15v12"/>
                </symbol>
                <symbol id="division-icon-business-setup" viewBox="0 0 32 32">
                    <path d="M5 11h22v16H5V11ZM11 11V7h10v4"/><path d="M5 17h22M13 17v3h6v-3"/>
                </symbol>
                <symbol id="division-icon-visa-services" viewBox="0 0 32 32">
                    <path d="M8 5h16v22H8V5Z"/><circle cx="16" cy="14" r="4"/><path d="M10 23c1-3 3-5 6-5s5 2 6 5"/>
                </symbol>
                <symbol id="division-icon-government-relations" viewBox="0 0 32 32">
                    <path d="m4 12 12-7 12 7H4ZM7 14h18M8 25h16M5 28h22"/><path d="M10 14v11M16 14v11M22 14v11"/>
                </symbol>
                <symbol id="division-icon-technology-solutions" viewBox="0 0 32 32">
                    <rect x="5" y="6" width="22" height="16" rx="2"/><path d="M11 27h10M16 22v5M10 14h3l2-4 3 8 2-4h3"/>
                </symbol>
                <symbol id="division-icon-manpower-supply" viewBox="0 0 32 32">
                    <circle cx="12" cy="11" r="4"/><circle cx="22" cy="13" r="3"/><path d="M4 27c0-6 3-10 8-10s8 4 8 10M19 19c1-.7 2-.9 3-.9 4 0 6 3 6 8"/>
                </symbol>
                <symbol id="division-icon-industrial-plastic-products" viewBox="0 0 32 32">
                    <path d="M5 26V13l8 5v-5l8 5V8h6v18H5Z"/><path d="M9 23h3M17 23h3M24 5h4M25 5v3"/>
                </symbol>
            </defs>
        </svg>

        <div class="container divisions-container">
            <header class="divisions-heading">
                <div>
                    <span class="section-kicker">Our Business Divisions</span>
                    <h2 id="divisions-title">Diverse expertise.<br>One trusted standard.</h2>
                </div>

                <p>
                    Ten focused divisions bring together sector knowledge,
                    operational discipline and a shared commitment to quality
                    across every client engagement.
                </p>
            </header>

            <div class="divisions-grid" id="divisions-grid">
                <?php foreach ($businessDivisions as $divisionIndex => $division): ?>
                    <article
                        class="division-card division-card-<?= htmlspecialchars($division['slug'], ENT_QUOTES, 'UTF-8') ?>"
                        id="division-<?= htmlspecialchars($division['slug'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <div class="division-card-media" aria-hidden="true">
                            <span class="division-card-image">
                                <?php if (is_file(__DIR__ . $division['image'])): ?>
                                    <img
                                        src="<?= htmlspecialchars($division['image'], ENT_QUOTES, 'UTF-8') ?>"
                                        alt=""
                                        width="720"
                                        height="440"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                <?php endif; ?>
                            </span>
                            <span class="division-card-number">
                                <?= str_pad((string) ($divisionIndex + 1), 2, '0', STR_PAD_LEFT) ?>
                            </span>
                        </div>

                        <div class="division-card-content">
                            <span class="division-card-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32">
                                    <use href="#division-icon-<?= htmlspecialchars($division['slug'], ENT_QUOTES, 'UTF-8') ?>"></use>
                                </svg>
                            </span>

                            <h3><?= htmlspecialchars($division['title'], ENT_QUOTES, 'UTF-8') ?></h3>

                            <p><?= htmlspecialchars($division['description'], ENT_QUOTES, 'UTF-8') ?></p>

                            <a
                                class="division-card-link"
                                href="/businesses/<?= rawurlencode($division['slug']) ?>"
                                aria-label="Explore <?= htmlspecialchars($division['title'], ENT_QUOTES, 'UTF-8') ?> division"
                            >
                                Explore Division
                                <svg viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M4 10h12M11 5l5 5-5 5"/>
                                </svg>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="divisions-actions">
                <a class="button button-quote" href="/businesses">
                    View All Divisions
                </a>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
