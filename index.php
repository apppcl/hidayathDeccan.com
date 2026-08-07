<?php

declare(strict_types=1);

$pageTitle = 'Building Saudi Arabia’s Future with Excellence';
$pageDescription = 'Hidayath Deccan Company delivers trading, manufacturing, contracting, general supplies and enterprise IT solutions across Saudi Arabia.';
$currentPage = 'home';

require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/employee_cards_vcard_shared.php';

function homepageTeamLocalValue(array $employee, string $field, string $languageCode): string
{
    $english = trim((string)($employee[$field . '_en'] ?? ''));
    $arabic = trim((string)($employee[$field . '_ar'] ?? ''));

    if ($languageCode === 'ar' && $arabic !== '') {
        return $arabic;
    }

    return $english !== '' ? $english : $arabic;
}

function homepageTeamInitials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name));
    $initials = '';

    foreach (is_array($parts) ? $parts : [] as $part) {
        if ($part === '') {
            continue;
        }

        $initials .= mb_substr($part, 0, 1);

        if (mb_strlen($initials) >= 2) {
            break;
        }
    }

    return mb_strtoupper($initials !== '' ? $initials : 'HD');
}

$homepageTeamMembers = [];

try {
    $homepageTeamStatement = websiteDatabase()->prepare(
        <<<'SQL'
        SELECT
            e.id,
            e.public_slug,
            e.display_name_en,
            e.display_name_ar,
            e.branch_name_en,
            e.branch_name_ar,
            e.photo_path,
            e.updated_at,
            d.name_en AS department_name_en,
            d.name_ar AS department_name_ar,
            g.name_en AS designation_name_en,
            g.name_ar AS designation_name_ar
        FROM website_employees e
        LEFT JOIN website_employee_departments d ON d.id = e.department_id
        LEFT JOIN website_employee_designations g ON g.id = e.designation_id
        WHERE e.status = 'ACTIVE'
          AND e.is_public = 1
          AND e.published_at IS NOT NULL
          AND e.show_on_homepage = 1
          AND e.public_slug <> ''
        ORDER BY
            e.homepage_display_order ASC,
            e.display_order ASC,
            e.display_name_en ASC,
            e.id ASC
        SQL
    );
    $homepageTeamStatement->execute();

    foreach ($homepageTeamStatement->fetchAll() as $homepageTeamMember) {
        $publicSlug = trim((string)($homepageTeamMember['public_slug'] ?? ''));

        if (preg_match('/\A[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\z/', $publicSlug)) {
            $homepageTeamMembers[] = $homepageTeamMember;
        }
    }
} catch (Throwable $exception) {
    error_log('Homepage team section could not be loaded.');
    $homepageTeamMembers = [];
}

$homepageTeamContent = [
    'en' => [
        'kicker' => 'Our People',
        'heading' => 'Meet Our Team',
        'description' => 'Meet the professionals driving Hidayath Deccan forward through experience, commitment and service excellence.',
        'button' => 'View Profile',
        'photo_alt' => 'Portrait of %s',
        'showcase_label' => 'Team profiles. Pause the movement by hovering or focusing this area.',
    ],
    'ar' => [
        'kicker' => 'فريقنا',
        'heading' => 'تعرّف على فريقنا',
        'description' => 'تعرّف على الكفاءات التي تقود مسيرة هداية ديكان بخبراتها والتزامها وتميزها في تقديم الخدمات.',
        'button' => 'عرض الملف الشخصي',
        'photo_alt' => 'صورة %s',
        'showcase_label' => 'ملفات الفريق. تتوقف الحركة عند تمرير المؤشر أو التركيز داخل هذه المنطقة.',
    ],
];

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

$heroScenes = [
    [
        'title' => ['en' => 'Industrial Delivery', 'ar' => 'التنفيذ الصناعي'],
        'description' => [
            'en' => 'Integrated contracting, manufacturing and trading capabilities.',
            'ar' => 'قدرات متكاملة في المقاولات والتصنيع والتجارة.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-01-contracting-main.webp',
            'width' => 1200,
            'height' => 798,
            'alt' => [
                'en' => 'Contracting team delivering a major industrial project',
                'ar' => 'فريق مقاولات ينفذ مشروعًا صناعيًا كبيرًا',
            ],
            'label' => ['en' => 'Contracting', 'ar' => 'المقاولات'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-01-manufacturing-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Modern manufacturing operations', 'ar' => 'عمليات تصنيع حديثة'],
                'label' => ['en' => 'Manufacturing', 'ar' => 'التصنيع'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-01-trading-support.webp',
                'width' => 1200,
                'height' => 750,
                'alt' => ['en' => 'International trading and logistics operations', 'ar' => 'عمليات التجارة والخدمات اللوجستية الدولية'],
                'label' => ['en' => 'Trading', 'ar' => 'التجارة'],
            ],
        ],
    ],
    [
        'title' => ['en' => 'Saudi Business Enablement', 'ar' => 'تمكين الأعمال في المملكة'],
        'description' => [
            'en' => 'Practical support for establishing and operating businesses in Saudi Arabia.',
            'ar' => 'دعم عملي لتأسيس الأعمال وتشغيلها في المملكة العربية السعودية.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-02-business-setup-main.webp',
            'width' => 1200,
            'height' => 800,
            'alt' => [
                'en' => 'Business professionals planning a Saudi market launch',
                'ar' => 'متخصصون يخططون لإطلاق أعمال في السوق السعودي',
            ],
            'label' => ['en' => 'Business Setup', 'ar' => 'تأسيس الأعمال'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-02-government-relations-support.webp',
                'width' => 1200,
                'height' => 768,
                'alt' => ['en' => 'Government relations support in Saudi Arabia', 'ar' => 'دعم العلاقات الحكومية في المملكة العربية السعودية'],
                'label' => ['en' => 'Government Relations', 'ar' => 'العلاقات الحكومية'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-02-visa-services-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Professional visa services coordination', 'ar' => 'تنسيق مهني لخدمات التأشيرات'],
                'label' => ['en' => 'Visa Services', 'ar' => 'خدمات التأشيرات'],
            ],
        ],
    ],
    [
        'title' => ['en' => 'Technology & Commerce', 'ar' => 'التقنية والتجارة'],
        'description' => [
            'en' => 'Modern technology, sourcing and supply solutions for growing organizations.',
            'ar' => 'حلول حديثة في التقنية والتوريد والإمداد لدعم نمو المنشآت.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-03-technology-main.webp',
            'width' => 1200,
            'height' => 800,
            'alt' => [
                'en' => 'Technology specialists supporting modern commerce',
                'ar' => 'متخصصون في التقنية يدعمون التجارة الحديثة',
            ],
            'label' => ['en' => 'Technology Solutions', 'ar' => 'الحلول التقنية'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-03-trading-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Coordinated commercial trading activity', 'ar' => 'نشاط تجاري منسق'],
                'label' => ['en' => 'Trading', 'ar' => 'التجارة'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-03-general-supplies-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Organized general supplies operation', 'ar' => 'عمليات منظمة للتوريدات العامة'],
                'label' => ['en' => 'General Supplies', 'ar' => 'التوريدات العامة'],
            ],
        ],
    ],
    [
        'title' => ['en' => 'Workforce & Operations', 'ar' => 'القوى العاملة والعمليات'],
        'description' => [
            'en' => 'Reliable workforce and operational support for projects and organizations.',
            'ar' => 'دعم موثوق للقوى العاملة والعمليات للمشاريع والمنشآت.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-04-manpower-main.webp',
            'width' => 1200,
            'height' => 800,
            'alt' => [
                'en' => 'Skilled workforce supporting industrial operations',
                'ar' => 'قوى عاملة ماهرة تدعم العمليات الصناعية',
            ],
            'label' => ['en' => 'Manpower Supply', 'ar' => 'توريد القوى العاملة'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-04-manpower-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Workforce professionals prepared for project delivery', 'ar' => 'كوادر مهنية مستعدة لتنفيذ المشاريع'],
                'label' => ['en' => 'Workforce Solutions', 'ar' => 'حلول القوى العاملة'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-04-supplies-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Operational supplies prepared for delivery', 'ar' => 'توريدات تشغيلية مجهزة للتسليم'],
                'label' => ['en' => 'Operational Supplies', 'ar' => 'التوريدات التشغيلية'],
            ],
        ],
    ],
    [
        'title' => ['en' => 'Supply Chain & Infrastructure', 'ar' => 'سلاسل الإمداد والبنية التحتية'],
        'description' => [
            'en' => 'Coordinated supply, trading and technology capabilities for business continuity.',
            'ar' => 'قدرات مترابطة في الإمداد والتجارة والتقنية لدعم استمرارية الأعمال.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-05-supply-chain-main.webp',
            'width' => 1200,
            'height' => 800,
            'alt' => [
                'en' => 'Integrated logistics and supply chain operations',
                'ar' => 'عمليات متكاملة للخدمات اللوجستية وسلاسل الإمداد',
            ],
            'label' => ['en' => 'Supply Chain', 'ar' => 'سلاسل الإمداد'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-05-trading-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Trading network supporting business continuity', 'ar' => 'شبكة تجارية تدعم استمرارية الأعمال'],
                'label' => ['en' => 'Trading', 'ar' => 'التجارة'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-05-technology-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Technology infrastructure supporting connected operations', 'ar' => 'بنية تقنية تدعم العمليات المترابطة'],
                'label' => ['en' => 'Technology', 'ar' => 'التقنية'],
            ],
        ],
    ],
];

$heroCarouselLabels = [
    'en' => [
        'region' => 'Hidayath Deccan business capabilities',
        'previous' => 'Previous capability',
        'next' => 'Next capability',
        'show' => 'Show capability',
        'pause' => 'Pause capability rotation',
        'resume' => 'Resume capability rotation',
    ],
    'ar' => [
        'region' => 'قدرات شركة هداية الدكن',
        'previous' => 'الإمكانية السابقة',
        'next' => 'الإمكانية التالية',
        'show' => 'عرض الإمكانية',
        'pause' => 'إيقاف التبديل التلقائي',
        'resume' => 'استئناف التبديل التلقائي',
    ],
];

$whyHidayathContent = [
    'en' => [
        'kicker' => 'Why Hidayath Deccan',
        'headline' => 'A Trusted Partner for Integrated Business Growth',
        'introduction' => 'Hidayath Deccan brings together industry knowledge, operational capability and technology-driven solutions to help organizations establish, operate and grow with confidence in Saudi Arabia.',
        'visual_eyebrow' => 'Multi-sector capability',
        'visual_label' => 'Integrated Capabilities. One Trusted Partner.',
        'strengths' => [
            [
                'key' => 'saudi-market',
                'title' => 'Saudi Market Expertise',
                'description' => 'Practical understanding of the Kingdom’s business environment, regulations and market requirements.',
            ],
            [
                'key' => 'integrated-solutions',
                'title' => 'Integrated Business Solutions',
                'description' => 'Coordinated services across trading, manufacturing, contracting, technology and business support.',
            ],
            [
                'key' => 'quality-compliance',
                'title' => 'Quality & Compliance',
                'description' => 'Responsible delivery aligned with professional standards, regulatory expectations and client requirements.',
            ],
            [
                'key' => 'technology-delivery',
                'title' => 'Technology-Driven Delivery',
                'description' => 'Modern systems, digital tools and practical innovation that improve visibility, efficiency and control.',
            ],
            [
                'key' => 'reliable-execution',
                'title' => 'Reliable Execution',
                'description' => 'Structured planning, accountable coordination and disciplined delivery across every engagement.',
            ],
            [
                'key' => 'partnership',
                'title' => 'Long-Term Partnership',
                'description' => 'A relationship-focused approach built around trust, responsiveness and sustainable client success.',
            ],
        ],
    ],
    'ar' => [
        'kicker' => 'لماذا هداية الدكن',
        'headline' => 'شريك موثوق لنمو الأعمال المتكامل',
        'introduction' => 'تجمع شركة هداية الدكن بين المعرفة بالسوق والقدرات التشغيلية والحلول المدعومة بالتقنية لمساعدة المنشآت على التأسيس والتشغيل والنمو بثقة في المملكة العربية السعودية.',
        'visual_eyebrow' => 'قدرات متعددة القطاعات',
        'visual_label' => 'قدرات متكاملة. شريك واحد موثوق.',
        'strengths' => [
            [
                'key' => 'saudi-market',
                'title' => 'خبرة بالسوق السعودي',
                'description' => 'فهم عملي لبيئة الأعمال في المملكة ومتطلباتها التنظيمية واحتياجات السوق.',
            ],
            [
                'key' => 'integrated-solutions',
                'title' => 'حلول أعمال متكاملة',
                'description' => 'خدمات مترابطة تشمل التجارة والتصنيع والمقاولات والتقنية ودعم الأعمال.',
            ],
            [
                'key' => 'quality-compliance',
                'title' => 'الجودة والامتثال',
                'description' => 'تنفيذ مسؤول يراعي المعايير المهنية والمتطلبات التنظيمية واحتياجات العملاء.',
            ],
            [
                'key' => 'technology-delivery',
                'title' => 'تنفيذ مدعوم بالتقنية',
                'description' => 'أنظمة حديثة وأدوات رقمية وابتكار عملي يعزز الكفاءة والوضوح والتحكم.',
            ],
            [
                'key' => 'reliable-execution',
                'title' => 'تنفيذ موثوق',
                'description' => 'تخطيط منظم وتنسيق مسؤول وتنفيذ منضبط في مختلف مراحل العمل.',
            ],
            [
                'key' => 'partnership',
                'title' => 'شراكة طويلة الأمد',
                'description' => 'نهج يركز على بناء علاقات مستدامة قائمة على الثقة والاستجابة ونجاح العملاء.',
            ],
        ],
    ],
];

$whyHidayathShowcase = [
    [
        'labels' => ['en' => 'Trading', 'ar' => 'التجارة'],
        'image' => '/assets/images/divisions/trading.webp',
    ],
    [
        'labels' => ['en' => 'Manufacturing', 'ar' => 'التصنيع'],
        'image' => '/assets/images/divisions/manufacturing.webp',
    ],
    [
        'labels' => ['en' => 'Contracting', 'ar' => 'المقاولات'],
        'image' => '/assets/images/divisions/contracting.webp',
    ],
    [
        'labels' => ['en' => 'General Supplies', 'ar' => 'التوريدات العامة'],
        'image' => '/assets/images/divisions/general-supplies.webp',
    ],
    [
        'labels' => ['en' => 'Business Setup', 'ar' => 'تأسيس الأعمال'],
        'image' => '/assets/images/divisions/business-setup.webp',
    ],
    [
        'labels' => ['en' => 'Government Relations', 'ar' => 'العلاقات الحكومية'],
        'image' => '/assets/images/divisions/government-relations.webp',
    ],
    [
        'labels' => ['en' => 'Visa Services', 'ar' => 'خدمات التأشيرات'],
        'image' => '/assets/images/divisions/visa-services.webp',
    ],
    [
        'labels' => ['en' => 'Technology Solutions', 'ar' => 'الحلول التقنية'],
        'image' => '/assets/images/divisions/technology-solutions.webp',
    ],
];

require __DIR__ . '/includes/header.php';

$whyHidayath = $whyHidayathContent[$languageCode]
    ?? $whyHidayathContent['en'];
$whyHidayathShowcaseRows = array_chunk($whyHidayathShowcase, 4);
$homepageTeam = $homepageTeamContent[$languageCode]
    ?? $homepageTeamContent['en'];
$heroControls = $heroCarouselLabels[$languageCode]
    ?? $heroCarouselLabels['en'];
?>

<main id="main-content">
    <section class="hero" id="home" aria-labelledby="hero-title">
        <div class="hero-artwork" aria-hidden="true">
            <span class="hero-grid-lines"></span>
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

            <div
                class="hero-visual"
                role="region"
                aria-label="<?= websiteEscape($heroControls['region']) ?>"
                data-hero-carousel
                data-pause-label="<?= websiteEscape($heroControls['pause']) ?>"
                data-resume-label="<?= websiteEscape($heroControls['resume']) ?>"
            >
                <div class="hero-scenes" data-hero-scenes aria-live="off">
                    <?php foreach ($heroScenes as $sceneIndex => $scene): ?>
                        <?php
                        $sceneTitle = $scene['title'][$languageCode]
                            ?? $scene['title']['en'];
                        $sceneDescription = $scene['description'][$languageCode]
                            ?? $scene['description']['en'];
                        $mainAlt = $scene['main']['alt'][$languageCode]
                            ?? $scene['main']['alt']['en'];
                        $mainLabel = $scene['main']['label'][$languageCode]
                            ?? $scene['main']['label']['en'];
                        $isFirstScene = $sceneIndex === 0;
                        ?>
                        <article
                            class="hero-scene<?= $isFirstScene ? ' is-active' : '' ?>"
                            data-hero-scene
                            aria-hidden="<?= $isFirstScene ? 'false' : 'true' ?>"
                        >
                            <figure class="hero-visual-panel hero-visual-panel-main">
                                <img
                                    <?php if ($isFirstScene): ?>
                                        src="<?= websiteEscape($scene['main']['image']) ?>"
                                        fetchpriority="high"
                                    <?php else: ?>
                                        class="hero-lazy-image"
                                        data-src="<?= websiteEscape($scene['main']['image']) ?>"
                                    <?php endif; ?>
                                    alt="<?= websiteEscape($mainAlt) ?>"
                                    width="<?= $scene['main']['width'] ?>"
                                    height="<?= $scene['main']['height'] ?>"
                                    decoding="async"
                                >
                                <figcaption class="hero-scene-caption">
                                    <span class="hero-scene-label"><?= websiteEscape($mainLabel) ?></span>
                                    <strong><?= websiteEscape($sceneTitle) ?></strong>
                                    <span class="hero-scene-description"><?= websiteEscape($sceneDescription) ?></span>
                                </figcaption>
                            </figure>

                            <?php foreach ($scene['supporting'] as $supportingImage): ?>
                                <?php
                                $supportingAlt = $supportingImage['alt'][$languageCode]
                                    ?? $supportingImage['alt']['en'];
                                $supportingLabel = $supportingImage['label'][$languageCode]
                                    ?? $supportingImage['label']['en'];
                                ?>
                                <figure class="hero-visual-panel hero-visual-panel-supporting">
                                    <img
                                        <?php if ($isFirstScene): ?>
                                            src="<?= websiteEscape($supportingImage['image']) ?>"
                                        <?php else: ?>
                                            class="hero-lazy-image"
                                            data-src="<?= websiteEscape($supportingImage['image']) ?>"
                                        <?php endif; ?>
                                        alt="<?= websiteEscape($supportingAlt) ?>"
                                        width="<?= $supportingImage['width'] ?>"
                                        height="<?= $supportingImage['height'] ?>"
                                        decoding="async"
                                    >
                                    <figcaption><?= websiteEscape($supportingLabel) ?></figcaption>
                                </figure>
                            <?php endforeach; ?>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="hero-carousel-controls">
                    <button
                        class="hero-carousel-button"
                        type="button"
                        data-hero-previous
                        aria-label="<?= websiteEscape($heroControls['previous']) ?>"
                    >
                        <svg viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M12.5 4.5 7 10l5.5 5.5"/>
                        </svg>
                    </button>

                    <div class="hero-carousel-indicators" aria-label="<?= websiteEscape($heroControls['region']) ?>">
                        <?php foreach ($heroScenes as $sceneIndex => $scene): ?>
                            <button
                                class="hero-carousel-indicator<?= $sceneIndex === 0 ? ' is-active' : '' ?>"
                                type="button"
                                data-hero-indicator="<?= $sceneIndex ?>"
                                aria-label="<?= websiteEscape($heroControls['show'] . ' ' . ($sceneIndex + 1)) ?>"
                                aria-current="<?= $sceneIndex === 0 ? 'true' : 'false' ?>"
                            ></button>
                        <?php endforeach; ?>
                    </div>

                    <button
                        class="hero-carousel-button"
                        type="button"
                        data-hero-next
                        aria-label="<?= websiteEscape($heroControls['next']) ?>"
                    >
                        <svg viewBox="0 0 20 20" aria-hidden="true">
                            <path d="m7.5 4.5 5.5 5.5-5.5 5.5"/>
                        </svg>
                    </button>

                    <button
                        class="hero-carousel-button hero-carousel-toggle"
                        type="button"
                        data-hero-toggle
                        aria-label="<?= websiteEscape($heroControls['pause']) ?>"
                    >
                        <svg class="hero-carousel-pause-icon" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M6.5 4.5v11M13.5 4.5v11"/>
                        </svg>
                        <svg class="hero-carousel-play-icon" viewBox="0 0 20 20" aria-hidden="true" hidden>
                            <path d="m7 4.5 8 5.5-8 5.5Z"/>
                        </svg>
                    </button>
                </div>

                <div class="hero-carousel-progress is-running" aria-hidden="true">
                    <span></span>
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

    <section class="why-section" id="why-hidayath" aria-labelledby="why-hidayath-title">
        <svg class="why-icon-library" aria-hidden="true">
            <defs>
                <symbol id="why-icon-saudi-market" viewBox="0 0 32 32">
                    <path d="M16 28s9-7.8 9-16a9 9 0 1 0-18 0c0 8.2 9 16 9 16Z"/><circle cx="16" cy="12" r="3.5"/>
                </symbol>
                <symbol id="why-icon-integrated-solutions" viewBox="0 0 32 32">
                    <circle cx="16" cy="16" r="5"/><circle cx="6" cy="8" r="3"/><circle cx="26" cy="8" r="3"/><circle cx="6" cy="25" r="3"/><circle cx="26" cy="25" r="3"/><path d="m9 10 4 3M23 10l-4 3M9 23l4-4M23 23l-4-4"/>
                </symbol>
                <symbol id="why-icon-quality-compliance" viewBox="0 0 32 32">
                    <path d="M16 3 26 7v8c0 7-4.2 11.6-10 14-5.8-2.4-10-7-10-14V7l10-4Z"/><path d="m11 16 3 3 7-8"/>
                </symbol>
                <symbol id="why-icon-technology-delivery" viewBox="0 0 32 32">
                    <rect x="4" y="5" width="24" height="17" rx="2"/><path d="M10 28h12M16 22v6M9 14h4l2-4 3 8 2-4h3"/>
                </symbol>
                <symbol id="why-icon-reliable-execution" viewBox="0 0 32 32">
                    <path d="M7 5h18v23H7V5Z"/><path d="m11 12 2 2 4-5M19 12h3M11 20l2 2 4-5M19 20h3"/>
                </symbol>
                <symbol id="why-icon-partnership" viewBox="0 0 32 32">
                    <path d="m4 12 6-5 6 4 6-4 6 5-8 10h-8L4 12Z"/><path d="m11 17 4 4M21 17l-4 4"/>
                </symbol>
            </defs>
        </svg>

        <div class="container why-container">
            <div class="why-split">
                <div class="why-content">
                    <span class="section-kicker">
                        <?= htmlspecialchars($whyHidayath['kicker'], ENT_QUOTES, 'UTF-8') ?>
                    </span>

                    <h2 id="why-hidayath-title">
                        <?= htmlspecialchars($whyHidayath['headline'], ENT_QUOTES, 'UTF-8') ?>
                    </h2>

                    <p class="why-introduction">
                        <?= htmlspecialchars($whyHidayath['introduction'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <ul class="why-summary-list">
                        <?php foreach ($whyHidayath['strengths'] as $strength): ?>
                            <li>
                                <span aria-hidden="true"></span>
                                <?= htmlspecialchars($strength['title'], ENT_QUOTES, 'UTF-8') ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="why-showcase">
                    <div class="why-showcase-header">
                        <small>
                            <?= htmlspecialchars($whyHidayath['visual_eyebrow'], ENT_QUOTES, 'UTF-8') ?>
                        </small>
                        <strong>
                            <?= htmlspecialchars($whyHidayath['visual_label'], ENT_QUOTES, 'UTF-8') ?>
                        </strong>
                    </div>

                    <div class="why-showcase-rows">
                        <?php foreach ($whyHidayathShowcaseRows as $rowIndex => $showcaseRow): ?>
                            <div class="why-showcase-row">
                                <div class="why-showcase-track why-showcase-track-<?= $rowIndex + 1 ?>">
                                    <?php foreach ([false, true] as $isDuplicate): ?>
                                        <div
                                            class="why-showcase-group"
                                            <?= $isDuplicate ? 'aria-hidden="true"' : '' ?>
                                        >
                                            <?php foreach ($showcaseRow as $sector): ?>
                                                <?php
                                                $sectorLabel = $sector['labels'][$languageCode]
                                                    ?? $sector['labels']['en'];
                                                $sectorAlt = $languageCode === 'ar'
                                                    ? 'قطاع ' . $sectorLabel
                                                    : $sectorLabel . ' division';
                                                ?>
                                                <figure class="why-showcase-tile">
                                                    <img
                                                        src="<?= htmlspecialchars($sector['image'], ENT_QUOTES, 'UTF-8') ?>"
                                                        alt="<?= $isDuplicate ? '' : htmlspecialchars($sectorAlt, ENT_QUOTES, 'UTF-8') ?>"
                                                        width="720"
                                                        height="440"
                                                        loading="lazy"
                                                        decoding="async"
                                                    >
                                                    <figcaption>
                                                        <?= htmlspecialchars($sectorLabel, ENT_QUOTES, 'UTF-8') ?>
                                                    </figcaption>
                                                </figure>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="why-strengths">
                <?php foreach ($whyHidayath['strengths'] as $strength): ?>
                    <article class="why-strength">
                        <span class="why-strength-icon" aria-hidden="true">
                            <svg viewBox="0 0 32 32">
                                <use href="#why-icon-<?= htmlspecialchars($strength['key'], ENT_QUOTES, 'UTF-8') ?>"></use>
                            </svg>
                        </span>

                        <div>
                            <h3><?= htmlspecialchars($strength['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= htmlspecialchars($strength['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php if (!empty($homepageTeamMembers)): ?>
        <section class="homepage-team-section" id="team" aria-labelledby="homepage-team-title">
            <span class="homepage-team-accent homepage-team-accent-one" aria-hidden="true"></span>
            <span class="homepage-team-accent homepage-team-accent-two" aria-hidden="true"></span>

            <div class="container homepage-team-container">
                <header class="homepage-team-header">
                    <span class="section-kicker">
                        <?= websiteEscape($homepageTeam['kicker']) ?>
                    </span>

                    <h2 id="homepage-team-title">
                        <?= websiteEscape($homepageTeam['heading']) ?>
                    </h2>

                    <p><?= websiteEscape($homepageTeam['description']) ?></p>
                </header>

                <?php
                $homepageTeamCount = count($homepageTeamMembers);
                $homepageTeamSpeed = $homepageTeamCount <= 4
                    ? 45
                    : ($homepageTeamCount <= 8 ? 52 : 60);
                ?>
                <div
                    class="homepage-team-marquee homepage-team-marquee--speed-<?= $homepageTeamSpeed ?>"
                    tabindex="0"
                    role="region"
                    aria-label="<?= websiteEscape($homepageTeam['showcase_label']) ?>"
                >
                    <div class="homepage-team-track">
                        <?php foreach ([false, true] as $isDuplicate): ?>
                            <div
                                class="homepage-team-sequence"
                                <?= $isDuplicate ? 'aria-hidden="true"' : '' ?>
                            >
                                <?php foreach ($homepageTeamMembers as $employee): ?>
                                    <?php
                                    $employeeSlug = (string)$employee['public_slug'];
                                    $employeeName = homepageTeamLocalValue(
                                        $employee,
                                        'display_name',
                                        $languageCode
                                    );
                                    $employeeName = $employeeName !== ''
                                        ? $employeeName
                                        : ($languageCode === 'ar' ? 'عضو فريق هداية ديكان' : 'Hidayath Deccan Team Member');
                                    $employeeDesignation = homepageTeamLocalValue(
                                        $employee,
                                        'designation_name',
                                        $languageCode
                                    );
                                    $employeeDepartment = homepageTeamLocalValue(
                                        $employee,
                                        'department_name',
                                        $languageCode
                                    );
                                    $employeeBranch = homepageTeamLocalValue(
                                        $employee,
                                        'branch_name',
                                        $languageCode
                                    );
                                    $profileUrl = '/team/' . rawurlencode($employeeSlug)
                                        . '/?lang=' . rawurlencode($languageCode);
                                    $photoAvailable = hsd_employee_vcard_photo_file($employee) !== '';
                                    $photoUrl = '/team/' . rawurlencode($employeeSlug) . '/photo.webp';
                                    $updatedAt = trim((string)($employee['updated_at'] ?? ''));

                                    if ($updatedAt !== '') {
                                        $photoUrl .= '?v=' . substr(hash('sha256', $updatedAt), 0, 12);
                                    }

                                    $photoAlt = sprintf($homepageTeam['photo_alt'], $employeeName);
                                    ?>
                                    <article class="homepage-team-card">
                                        <div class="homepage-team-photo">
                                            <?php if ($photoAvailable): ?>
                                                <img
                                                    src="<?= websiteEscape($photoUrl) ?>"
                                                    alt="<?= $isDuplicate ? '' : websiteEscape($photoAlt) ?>"
                                                    width="480"
                                                    height="480"
                                                    loading="lazy"
                                                    decoding="async"
                                                >
                                            <?php else: ?>
                                                <span class="homepage-team-initials" aria-hidden="true">
                                                    <?= websiteEscape(homepageTeamInitials($employeeName)) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <div class="homepage-team-card-body">
                                            <div class="homepage-team-card-copy">
                                                <h3><?= websiteEscape($employeeName) ?></h3>

                                                <?php if ($employeeDesignation !== ''): ?>
                                                    <p class="homepage-team-designation"><?= websiteEscape($employeeDesignation) ?></p>
                                                <?php endif; ?>

                                                <?php if ($employeeDepartment !== ''): ?>
                                                    <p class="homepage-team-department"><?= websiteEscape($employeeDepartment) ?></p>
                                                <?php endif; ?>

                                                <?php if ($employeeBranch !== ''): ?>
                                                    <p class="homepage-team-branch"><?= websiteEscape($employeeBranch) ?></p>
                                                <?php endif; ?>
                                            </div>

                                            <a
                                                class="homepage-team-profile-link"
                                                href="<?= websiteEscape($profileUrl) ?>"
                                                <?= $isDuplicate ? 'tabindex="-1"' : '' ?>
                                            >
                                                <span><?= websiteEscape($homepageTeam['button']) ?></span>
                                                <svg viewBox="0 0 20 20" aria-hidden="true">
                                                    <path d="M4 10h12M11 5l5 5-5 5"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
