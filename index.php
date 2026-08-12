<?php

declare(strict_types=1);

$pageTitle = 'Building Saudi ArabiaΓÇÖs Future with Excellence';
$pageDescription = 'Hidayath Deccan Company delivers trading, manufacturing, contracting, general supplies and enterprise IT solutions across Saudi Arabia.';
$currentPage = 'home';

require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/home.statistics.public.php';
require_once __DIR__ . '/includes/home.business-divisions.public.php';
require_once __DIR__ . '/includes/home.why-hidayath.public.php';
require_once __DIR__ . '/includes/home.team.public.php';
require_once __DIR__ . '/includes/home.location-reviews.public.php';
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

$homepageTeamContent = [
    'en' => [
        'kicker' => 'Our People',
        'heading' => 'Meet Our Team',
        'description' => 'Meet the professionals driving Hidayath Deccan forward through experience, commitment and service excellence.',
        'button' => 'View Profile',
        'previous_label' => 'Previous team members',
        'next_label' => 'Next team members',
        'photo_alt' => 'Portrait of %s',
        'showcase_label' => 'Team profiles. Pause the movement by hovering or focusing this area.',
    ],
    'ar' => [
        'kicker' => 'فريقنا',
        'heading' => 'تعرّف على فريقنا',
        'description' => 'تعرّف على الخبرات التي تقود هداية الدكن إلى الأمام من خلال الخبرة والالتزام والتميّز في الخدمة.',
        'button' => 'عرض الملف الشخصي',
        'previous_label' => 'أعضاء الفريق السابقون',
        'next_label' => 'أعضاء الفريق التاليون',
        'photo_alt' => 'صورة %s',
        'showcase_label' => 'ملفات الفريق. تتوقف الحركة عند تمرير المؤشر أو التركيز داخل هذه المنطقة.',
    ],
];

$homepageLocationReviewsText = [
    'en' => [
        'reviews_heading' => 'Google Reviews',
        'rating_label' => 'Rated %s out of 5 on Google',
        'review_count' => '%s Google reviews',
        'no_reviews' => 'Google review details are temporarily unavailable. You can still find our location or open Google Maps.',
        'map_title' => 'Map showing the Hidayath Deccan location',
        'location_heading' => 'Our Location',
        'out_of_five' => '%s out of 5',
    ],
    'ar' => [
        'reviews_heading' => 'تقييمات Google',
        'rating_label' => 'التقييم %s من 5 على Google',
        'review_count' => '%s من تقييمات Google',
        'no_reviews' => 'تفاصيل تقييمات Google غير متاحة مؤقتًا. لا يزال بإمكانك معرفة موقعنا أو فتح خرائط Google.',
        'map_title' => 'خريطة توضح موقع هيدايث ديكان',
        'location_heading' => 'موقعنا',
        'out_of_five' => '%s من 5',
    ],
];

$businessDivisionsFallback = [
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
        'title' => ['en' => 'Industrial Delivery', 'ar' => '╪º┘ä╪¬┘å┘ü┘è╪░ ╪º┘ä╪╡┘å╪º╪╣┘è'],
        'description' => [
            'en' => 'Integrated contracting, manufacturing and trading capabilities.',
            'ar' => '┘é╪»╪▒╪º╪¬ ┘à╪¬┘â╪º┘à┘ä╪⌐ ┘ü┘è ╪º┘ä┘à┘é╪º┘ê┘ä╪º╪¬ ┘ê╪º┘ä╪¬╪╡┘å┘è╪╣ ┘ê╪º┘ä╪¬╪¼╪º╪▒╪⌐.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-01-contracting-main.webp',
            'width' => 1200,
            'height' => 798,
            'alt' => [
                'en' => 'Contracting team delivering a major industrial project',
                'ar' => '┘ü╪▒┘è┘é ┘à┘é╪º┘ê┘ä╪º╪¬ ┘è┘å┘ü╪░ ┘à╪┤╪▒┘ê╪╣┘ï╪º ╪╡┘å╪º╪╣┘è┘ï╪º ┘â╪¿┘è╪▒┘ï╪º',
            ],
            'label' => ['en' => 'Contracting', 'ar' => '╪º┘ä┘à┘é╪º┘ê┘ä╪º╪¬'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-01-manufacturing-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Modern manufacturing operations', 'ar' => '╪╣┘à┘ä┘è╪º╪¬ ╪¬╪╡┘å┘è╪╣ ╪¡╪»┘è╪½╪⌐'],
                'label' => ['en' => 'Manufacturing', 'ar' => '╪º┘ä╪¬╪╡┘å┘è╪╣'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-01-trading-support.webp',
                'width' => 1200,
                'height' => 750,
                'alt' => ['en' => 'International trading and logistics operations', 'ar' => '╪╣┘à┘ä┘è╪º╪¬ ╪º┘ä╪¬╪¼╪º╪▒╪⌐ ┘ê╪º┘ä╪«╪»┘à╪º╪¬ ╪º┘ä┘ä┘ê╪¼╪│╪¬┘è╪⌐ ╪º┘ä╪»┘ê┘ä┘è╪⌐'],
                'label' => ['en' => 'Trading', 'ar' => '╪º┘ä╪¬╪¼╪º╪▒╪⌐'],
            ],
        ],
    ],
    [
        'title' => ['en' => 'Saudi Business Enablement', 'ar' => '╪¬┘à┘â┘è┘å ╪º┘ä╪ú╪╣┘à╪º┘ä ┘ü┘è ╪º┘ä┘à┘à┘ä┘â╪⌐'],
        'description' => [
            'en' => 'Practical support for establishing and operating businesses in Saudi Arabia.',
            'ar' => '╪»╪╣┘à ╪╣┘à┘ä┘è ┘ä╪¬╪ú╪│┘è╪│ ╪º┘ä╪ú╪╣┘à╪º┘ä ┘ê╪¬╪┤╪║┘è┘ä┘ç╪º ┘ü┘è ╪º┘ä┘à┘à┘ä┘â╪⌐ ╪º┘ä╪╣╪▒╪¿┘è╪⌐ ╪º┘ä╪│╪╣┘ê╪»┘è╪⌐.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-02-business-setup-main.webp',
            'width' => 1200,
            'height' => 800,
            'alt' => [
                'en' => 'Business professionals planning a Saudi market launch',
                'ar' => '┘à╪¬╪«╪╡╪╡┘ê┘å ┘è╪«╪╖╪╖┘ê┘å ┘ä╪Ñ╪╖┘ä╪º┘é ╪ú╪╣┘à╪º┘ä ┘ü┘è ╪º┘ä╪│┘ê┘é ╪º┘ä╪│╪╣┘ê╪»┘è',
            ],
            'label' => ['en' => 'Business Setup', 'ar' => '╪¬╪ú╪│┘è╪│ ╪º┘ä╪ú╪╣┘à╪º┘ä'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-02-government-relations-support.webp',
                'width' => 1200,
                'height' => 768,
                'alt' => ['en' => 'Government relations support in Saudi Arabia', 'ar' => '╪»╪╣┘à ╪º┘ä╪╣┘ä╪º┘é╪º╪¬ ╪º┘ä╪¡┘â┘ê┘à┘è╪⌐ ┘ü┘è ╪º┘ä┘à┘à┘ä┘â╪⌐ ╪º┘ä╪╣╪▒╪¿┘è╪⌐ ╪º┘ä╪│╪╣┘ê╪»┘è╪⌐'],
                'label' => ['en' => 'Government Relations', 'ar' => '╪º┘ä╪╣┘ä╪º┘é╪º╪¬ ╪º┘ä╪¡┘â┘ê┘à┘è╪⌐'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-02-visa-services-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Professional visa services coordination', 'ar' => '╪¬┘å╪│┘è┘é ┘à┘ç┘å┘è ┘ä╪«╪»┘à╪º╪¬ ╪º┘ä╪¬╪ú╪┤┘è╪▒╪º╪¬'],
                'label' => ['en' => 'Visa Services', 'ar' => '╪«╪»┘à╪º╪¬ ╪º┘ä╪¬╪ú╪┤┘è╪▒╪º╪¬'],
            ],
        ],
    ],
    [
        'title' => ['en' => 'Technology & Commerce', 'ar' => '╪º┘ä╪¬┘é┘å┘è╪⌐ ┘ê╪º┘ä╪¬╪¼╪º╪▒╪⌐'],
        'description' => [
            'en' => 'Modern technology, sourcing and supply solutions for growing organizations.',
            'ar' => '╪¡┘ä┘ê┘ä ╪¡╪»┘è╪½╪⌐ ┘ü┘è ╪º┘ä╪¬┘é┘å┘è╪⌐ ┘ê╪º┘ä╪¬┘ê╪▒┘è╪» ┘ê╪º┘ä╪Ñ┘à╪»╪º╪» ┘ä╪»╪╣┘à ┘å┘à┘ê ╪º┘ä┘à┘å╪┤╪ó╪¬.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-03-technology-main.webp',
            'width' => 1200,
            'height' => 800,
            'alt' => [
                'en' => 'Technology specialists supporting modern commerce',
                'ar' => '┘à╪¬╪«╪╡╪╡┘ê┘å ┘ü┘è ╪º┘ä╪¬┘é┘å┘è╪⌐ ┘è╪»╪╣┘à┘ê┘å ╪º┘ä╪¬╪¼╪º╪▒╪⌐ ╪º┘ä╪¡╪»┘è╪½╪⌐',
            ],
            'label' => ['en' => 'Technology Solutions', 'ar' => '╪º┘ä╪¡┘ä┘ê┘ä ╪º┘ä╪¬┘é┘å┘è╪⌐'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-03-trading-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Coordinated commercial trading activity', 'ar' => '┘å╪┤╪º╪╖ ╪¬╪¼╪º╪▒┘è ┘à┘å╪│┘é'],
                'label' => ['en' => 'Trading', 'ar' => '╪º┘ä╪¬╪¼╪º╪▒╪⌐'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-03-general-supplies-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Organized general supplies operation', 'ar' => '╪╣┘à┘ä┘è╪º╪¬ ┘à┘å╪╕┘à╪⌐ ┘ä┘ä╪¬┘ê╪▒┘è╪»╪º╪¬ ╪º┘ä╪╣╪º┘à╪⌐'],
                'label' => ['en' => 'General Supplies', 'ar' => '╪º┘ä╪¬┘ê╪▒┘è╪»╪º╪¬ ╪º┘ä╪╣╪º┘à╪⌐'],
            ],
        ],
    ],
    [
        'title' => ['en' => 'Workforce & Operations', 'ar' => '╪º┘ä┘é┘ê┘ë ╪º┘ä╪╣╪º┘à┘ä╪⌐ ┘ê╪º┘ä╪╣┘à┘ä┘è╪º╪¬'],
        'description' => [
            'en' => 'Reliable workforce and operational support for projects and organizations.',
            'ar' => '╪»╪╣┘à ┘à┘ê╪½┘ê┘é ┘ä┘ä┘é┘ê┘ë ╪º┘ä╪╣╪º┘à┘ä╪⌐ ┘ê╪º┘ä╪╣┘à┘ä┘è╪º╪¬ ┘ä┘ä┘à╪┤╪º╪▒┘è╪╣ ┘ê╪º┘ä┘à┘å╪┤╪ó╪¬.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-04-manpower-main.webp',
            'width' => 1200,
            'height' => 800,
            'alt' => [
                'en' => 'Skilled workforce supporting industrial operations',
                'ar' => '┘é┘ê┘ë ╪╣╪º┘à┘ä╪⌐ ┘à╪º┘ç╪▒╪⌐ ╪¬╪»╪╣┘à ╪º┘ä╪╣┘à┘ä┘è╪º╪¬ ╪º┘ä╪╡┘å╪º╪╣┘è╪⌐',
            ],
            'label' => ['en' => 'Manpower Supply', 'ar' => '╪¬┘ê╪▒┘è╪» ╪º┘ä┘é┘ê┘ë ╪º┘ä╪╣╪º┘à┘ä╪⌐'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-04-manpower-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Workforce professionals prepared for project delivery', 'ar' => '┘â┘ê╪º╪»╪▒ ┘à┘ç┘å┘è╪⌐ ┘à╪│╪¬╪╣╪»╪⌐ ┘ä╪¬┘å┘ü┘è╪░ ╪º┘ä┘à╪┤╪º╪▒┘è╪╣'],
                'label' => ['en' => 'Workforce Solutions', 'ar' => '╪¡┘ä┘ê┘ä ╪º┘ä┘é┘ê┘ë ╪º┘ä╪╣╪º┘à┘ä╪⌐'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-04-supplies-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Operational supplies prepared for delivery', 'ar' => '╪¬┘ê╪▒┘è╪»╪º╪¬ ╪¬╪┤╪║┘è┘ä┘è╪⌐ ┘à╪¼┘ç╪▓╪⌐ ┘ä┘ä╪¬╪│┘ä┘è┘à'],
                'label' => ['en' => 'Operational Supplies', 'ar' => '╪º┘ä╪¬┘ê╪▒┘è╪»╪º╪¬ ╪º┘ä╪¬╪┤╪║┘è┘ä┘è╪⌐'],
            ],
        ],
    ],
    [
        'title' => ['en' => 'Supply Chain & Infrastructure', 'ar' => '╪│┘ä╪º╪│┘ä ╪º┘ä╪Ñ┘à╪»╪º╪» ┘ê╪º┘ä╪¿┘å┘è╪⌐ ╪º┘ä╪¬╪¡╪¬┘è╪⌐'],
        'description' => [
            'en' => 'Coordinated supply, trading and technology capabilities for business continuity.',
            'ar' => '┘é╪»╪▒╪º╪¬ ┘à╪¬╪▒╪º╪¿╪╖╪⌐ ┘ü┘è ╪º┘ä╪Ñ┘à╪»╪º╪» ┘ê╪º┘ä╪¬╪¼╪º╪▒╪⌐ ┘ê╪º┘ä╪¬┘é┘å┘è╪⌐ ┘ä╪»╪╣┘à ╪º╪│╪¬┘à╪▒╪º╪▒┘è╪⌐ ╪º┘ä╪ú╪╣┘à╪º┘ä.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-05-supply-chain-main.webp',
            'width' => 1200,
            'height' => 800,
            'alt' => [
                'en' => 'Integrated logistics and supply chain operations',
                'ar' => '╪╣┘à┘ä┘è╪º╪¬ ┘à╪¬┘â╪º┘à┘ä╪⌐ ┘ä┘ä╪«╪»┘à╪º╪¬ ╪º┘ä┘ä┘ê╪¼╪│╪¬┘è╪⌐ ┘ê╪│┘ä╪º╪│┘ä ╪º┘ä╪Ñ┘à╪»╪º╪»',
            ],
            'label' => ['en' => 'Supply Chain', 'ar' => '╪│┘ä╪º╪│┘ä ╪º┘ä╪Ñ┘à╪»╪º╪»'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-05-trading-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Trading network supporting business continuity', 'ar' => '╪┤╪¿┘â╪⌐ ╪¬╪¼╪º╪▒┘è╪⌐ ╪¬╪»╪╣┘à ╪º╪│╪¬┘à╪▒╪º╪▒┘è╪⌐ ╪º┘ä╪ú╪╣┘à╪º┘ä'],
                'label' => ['en' => 'Trading', 'ar' => '╪º┘ä╪¬╪¼╪º╪▒╪⌐'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-05-technology-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Technology infrastructure supporting connected operations', 'ar' => '╪¿┘å┘è╪⌐ ╪¬┘é┘å┘è╪⌐ ╪¬╪»╪╣┘à ╪º┘ä╪╣┘à┘ä┘è╪º╪¬ ╪º┘ä┘à╪¬╪▒╪º╪¿╪╖╪⌐'],
                'label' => ['en' => 'Technology', 'ar' => '╪º┘ä╪¬┘é┘å┘è╪⌐'],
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
        'region' => '┘é╪»╪▒╪º╪¬ ╪┤╪▒┘â╪⌐ ┘ç╪»╪º┘è╪⌐ ╪º┘ä╪»┘â┘å',
        'previous' => '╪º┘ä╪Ñ┘à┘â╪º┘å┘è╪⌐ ╪º┘ä╪│╪º╪¿┘é╪⌐',
        'next' => '╪º┘ä╪Ñ┘à┘â╪º┘å┘è╪⌐ ╪º┘ä╪¬╪º┘ä┘è╪⌐',
        'show' => '╪╣╪▒╪╢ ╪º┘ä╪Ñ┘à┘â╪º┘å┘è╪⌐',
        'pause' => '╪Ñ┘è┘é╪º┘ü ╪º┘ä╪¬╪¿╪»┘è┘ä ╪º┘ä╪¬┘ä┘é╪º╪ª┘è',
        'resume' => '╪º╪│╪¬╪ª┘å╪º┘ü ╪º┘ä╪¬╪¿╪»┘è┘ä ╪º┘ä╪¬┘ä┘é╪º╪ª┘è',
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
                'description' => 'Practical understanding of the KingdomΓÇÖs business environment, regulations and market requirements.',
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
        'kicker' => '┘ä┘à╪º╪░╪º ┘ç╪»╪º┘è╪⌐ ╪º┘ä╪»┘â┘å',
        'headline' => '╪┤╪▒┘è┘â ┘à┘ê╪½┘ê┘é ┘ä┘å┘à┘ê ╪º┘ä╪ú╪╣┘à╪º┘ä ╪º┘ä┘à╪¬┘â╪º┘à┘ä',
        'introduction' => '╪¬╪¼┘à╪╣ ╪┤╪▒┘â╪⌐ ┘ç╪»╪º┘è╪⌐ ╪º┘ä╪»┘â┘å ╪¿┘è┘å ╪º┘ä┘à╪╣╪▒┘ü╪⌐ ╪¿╪º┘ä╪│┘ê┘é ┘ê╪º┘ä┘é╪»╪▒╪º╪¬ ╪º┘ä╪¬╪┤╪║┘è┘ä┘è╪⌐ ┘ê╪º┘ä╪¡┘ä┘ê┘ä ╪º┘ä┘à╪»╪╣┘ê┘à╪⌐ ╪¿╪º┘ä╪¬┘é┘å┘è╪⌐ ┘ä┘à╪│╪º╪╣╪»╪⌐ ╪º┘ä┘à┘å╪┤╪ó╪¬ ╪╣┘ä┘ë ╪º┘ä╪¬╪ú╪│┘è╪│ ┘ê╪º┘ä╪¬╪┤╪║┘è┘ä ┘ê╪º┘ä┘å┘à┘ê ╪¿╪½┘é╪⌐ ┘ü┘è ╪º┘ä┘à┘à┘ä┘â╪⌐ ╪º┘ä╪╣╪▒╪¿┘è╪⌐ ╪º┘ä╪│╪╣┘ê╪»┘è╪⌐.',
        'visual_eyebrow' => '┘é╪»╪▒╪º╪¬ ┘à╪¬╪╣╪»╪»╪⌐ ╪º┘ä┘é╪╖╪º╪╣╪º╪¬',
        'visual_label' => '┘é╪»╪▒╪º╪¬ ┘à╪¬┘â╪º┘à┘ä╪⌐. ╪┤╪▒┘è┘â ┘ê╪º╪¡╪» ┘à┘ê╪½┘ê┘é.',
        'strengths' => [
            [
                'key' => 'saudi-market',
                'title' => '╪«╪¿╪▒╪⌐ ╪¿╪º┘ä╪│┘ê┘é ╪º┘ä╪│╪╣┘ê╪»┘è',
                'description' => '┘ü┘ç┘à ╪╣┘à┘ä┘è ┘ä╪¿┘è╪ª╪⌐ ╪º┘ä╪ú╪╣┘à╪º┘ä ┘ü┘è ╪º┘ä┘à┘à┘ä┘â╪⌐ ┘ê┘à╪¬╪╖┘ä╪¿╪º╪¬┘ç╪º ╪º┘ä╪¬┘å╪╕┘è┘à┘è╪⌐ ┘ê╪º╪¡╪¬┘è╪º╪¼╪º╪¬ ╪º┘ä╪│┘ê┘é.',
            ],
            [
                'key' => 'integrated-solutions',
                'title' => '╪¡┘ä┘ê┘ä ╪ú╪╣┘à╪º┘ä ┘à╪¬┘â╪º┘à┘ä╪⌐',
                'description' => '╪«╪»┘à╪º╪¬ ┘à╪¬╪▒╪º╪¿╪╖╪⌐ ╪¬╪┤┘à┘ä ╪º┘ä╪¬╪¼╪º╪▒╪⌐ ┘ê╪º┘ä╪¬╪╡┘å┘è╪╣ ┘ê╪º┘ä┘à┘é╪º┘ê┘ä╪º╪¬ ┘ê╪º┘ä╪¬┘é┘å┘è╪⌐ ┘ê╪»╪╣┘à ╪º┘ä╪ú╪╣┘à╪º┘ä.',
            ],
            [
                'key' => 'quality-compliance',
                'title' => '╪º┘ä╪¼┘ê╪»╪⌐ ┘ê╪º┘ä╪º┘à╪¬╪½╪º┘ä',
                'description' => '╪¬┘å┘ü┘è╪░ ┘à╪│╪ñ┘ê┘ä ┘è╪▒╪º╪╣┘è ╪º┘ä┘à╪╣╪º┘è┘è╪▒ ╪º┘ä┘à┘ç┘å┘è╪⌐ ┘ê╪º┘ä┘à╪¬╪╖┘ä╪¿╪º╪¬ ╪º┘ä╪¬┘å╪╕┘è┘à┘è╪⌐ ┘ê╪º╪¡╪¬┘è╪º╪¼╪º╪¬ ╪º┘ä╪╣┘à┘ä╪º╪í.',
            ],
            [
                'key' => 'technology-delivery',
                'title' => '╪¬┘å┘ü┘è╪░ ┘à╪»╪╣┘ê┘à ╪¿╪º┘ä╪¬┘é┘å┘è╪⌐',
                'description' => '╪ú┘å╪╕┘à╪⌐ ╪¡╪»┘è╪½╪⌐ ┘ê╪ú╪»┘ê╪º╪¬ ╪▒┘é┘à┘è╪⌐ ┘ê╪º╪¿╪¬┘â╪º╪▒ ╪╣┘à┘ä┘è ┘è╪╣╪▓╪▓ ╪º┘ä┘â┘ü╪º╪í╪⌐ ┘ê╪º┘ä┘ê╪╢┘ê╪¡ ┘ê╪º┘ä╪¬╪¡┘â┘à.',
            ],
            [
                'key' => 'reliable-execution',
                'title' => '╪¬┘å┘ü┘è╪░ ┘à┘ê╪½┘ê┘é',
                'description' => '╪¬╪«╪╖┘è╪╖ ┘à┘å╪╕┘à ┘ê╪¬┘å╪│┘è┘é ┘à╪│╪ñ┘ê┘ä ┘ê╪¬┘å┘ü┘è╪░ ┘à┘å╪╢╪¿╪╖ ┘ü┘è ┘à╪«╪¬┘ä┘ü ┘à╪▒╪º╪¡┘ä ╪º┘ä╪╣┘à┘ä.',
            ],
            [
                'key' => 'partnership',
                'title' => '╪┤╪▒╪º┘â╪⌐ ╪╖┘ê┘è┘ä╪⌐ ╪º┘ä╪ú┘à╪»',
                'description' => '┘å┘ç╪¼ ┘è╪▒┘â╪▓ ╪╣┘ä┘ë ╪¿┘å╪º╪í ╪╣┘ä╪º┘é╪º╪¬ ┘à╪│╪¬╪»╪º┘à╪⌐ ┘é╪º╪ª┘à╪⌐ ╪╣┘ä┘ë ╪º┘ä╪½┘é╪⌐ ┘ê╪º┘ä╪º╪│╪¬╪¼╪º╪¿╪⌐ ┘ê┘å╪¼╪º╪¡ ╪º┘ä╪╣┘à┘ä╪º╪í.',
            ],
        ],
    ],
];

$whyHidayathShowcase = [
    [
        'labels' => ['en' => 'Trading', 'ar' => '╪º┘ä╪¬╪¼╪º╪▒╪⌐'],
        'image' => '/assets/images/divisions/trading.webp',
    ],
    [
        'labels' => ['en' => 'Manufacturing', 'ar' => '╪º┘ä╪¬╪╡┘å┘è╪╣'],
        'image' => '/assets/images/divisions/manufacturing.webp',
    ],
    [
        'labels' => ['en' => 'Contracting', 'ar' => '╪º┘ä┘à┘é╪º┘ê┘ä╪º╪¬'],
        'image' => '/assets/images/divisions/contracting.webp',
    ],
    [
        'labels' => ['en' => 'General Supplies', 'ar' => '╪º┘ä╪¬┘ê╪▒┘è╪»╪º╪¬ ╪º┘ä╪╣╪º┘à╪⌐'],
        'image' => '/assets/images/divisions/general-supplies.webp',
    ],
    [
        'labels' => ['en' => 'Business Setup', 'ar' => '╪¬╪ú╪│┘è╪│ ╪º┘ä╪ú╪╣┘à╪º┘ä'],
        'image' => '/assets/images/divisions/business-setup.webp',
    ],
    [
        'labels' => ['en' => 'Government Relations', 'ar' => '╪º┘ä╪╣┘ä╪º┘é╪º╪¬ ╪º┘ä╪¡┘â┘ê┘à┘è╪⌐'],
        'image' => '/assets/images/divisions/government-relations.webp',
    ],
    [
        'labels' => ['en' => 'Visa Services', 'ar' => '╪«╪»┘à╪º╪¬ ╪º┘ä╪¬╪ú╪┤┘è╪▒╪º╪¬'],
        'image' => '/assets/images/divisions/visa-services.webp',
    ],
    [
        'labels' => ['en' => 'Technology Solutions', 'ar' => '╪º┘ä╪¡┘ä┘ê┘ä ╪º┘ä╪¬┘é┘å┘è╪⌐'],
        'image' => '/assets/images/divisions/technology-solutions.webp',
    ],
];

require __DIR__ . '/includes/header.php';

$homepageStatistics = [];

try {
    $homepageStatistics = homepageStatisticsLoad(
        websiteDatabase(),
        $languageCode
    );
} catch (Throwable $exception) {
    error_log(
        'Homepage Statistics section could not be loaded: '
        . $exception->getMessage()
    );

    $homepageStatistics = [];
}

$businessDivisions = $businessDivisionsFallback;

try {
    $loadedBusinessDivisions =
        homepageBusinessDivisionsLoad(
            websiteDatabase(),
            $languageCode
        );

    if ($loadedBusinessDivisions !== []) {
        $businessDivisions =
            $loadedBusinessDivisions;
    }
} catch (Throwable $exception) {
    error_log(
        'Homepage Business Divisions section could not be loaded: '
        . $exception->getMessage()
    );

    /*
     * Keep the existing ten hard-coded divisions as the
     * emergency public fallback.
     */
    $businessDivisions =
        $businessDivisionsFallback;
}

$whyFallbackContent = homepageWhyHidayathFallbackContent();
$whyHidayath = $whyFallbackContent[$languageCode]
    ?? $whyFallbackContent['en'];
$whyHidayathShowcase = homepageWhyHidayathFallbackShowcase();
$whyHidayathVisible = true;

try {
    $loadedWhyHidayath = homepageWhyHidayathLoad(
        websiteDatabase(),
        $languageCode
    );

    $whyHidayathVisible =
        (bool)($loadedWhyHidayath['visible'] ?? false);

    if (
        $whyHidayathVisible
        && ($loadedWhyHidayath['content_available'] ?? false) === true
        && is_array($loadedWhyHidayath['content'] ?? null)
    ) {
        $whyHidayath = $loadedWhyHidayath['content'];
    }

    if (
        $whyHidayathVisible
        && is_array($loadedWhyHidayath['showcase'] ?? null)
        && $loadedWhyHidayath['showcase'] !== []
    ) {
        $whyHidayathShowcase = $loadedWhyHidayath['showcase'];
    }

    if (($loadedWhyHidayath['failure'] ?? null) !== null) {
        error_log('Homepage Why Hidayath section used controlled fallback data.');
    }
} catch (Throwable $exception) {
    error_log(
        'Homepage Why Hidayath section could not be loaded: '
        . $exception->getMessage()
    );

    $whyHidayathVisible = true;
}

$whyHidayathShowcaseRows = array_chunk($whyHidayathShowcase, 4);
$homepageTeam = $homepageTeamContent[$languageCode]
    ?? $homepageTeamContent['en'];
$homepageTeamMembers = [];
$homepageTeamVisible = false;

try {
    $loadedHomepageTeam = homepageTeamLoad(
        websiteDatabase(),
        $languageCode
    );
    $homepageTeamVisible = (bool)($loadedHomepageTeam['visible'] ?? false);

    if (
        ($loadedHomepageTeam['content_available'] ?? false) === true
        && is_array($loadedHomepageTeam['content'] ?? null)
    ) {
        $homepageTeam = array_merge(
            $homepageTeam,
            $loadedHomepageTeam['content']
        );
    }

    if (is_array($loadedHomepageTeam['members'] ?? null)) {
        $homepageTeamMembers = $loadedHomepageTeam['members'];
    }

    if (($loadedHomepageTeam['failure'] ?? null) !== null) {
        error_log('Homepage Team section used controlled fallback data.');
    }
} catch (Throwable $exception) {
    error_log('Homepage Team section could not be loaded.');
}
$locationReviewFallbacks = homepageLocationReviewsFallbackContent();
$homepageLocationReviews = [
    'visible' => false,
    'content' => $locationReviewFallbacks[$languageCode]
        ?? $locationReviewFallbacks['en'],
    'location' => [],
    'google' => [],
    'reviews' => [],
];

try {
    $homepageLocationReviews = homepageLocationReviewsLoad(
        websiteDatabase(),
        $languageCode
    );
} catch (Throwable $exception) {
    error_log('Homepage Location Reviews section could not be loaded.');
}
$locationReviewsText = $homepageLocationReviewsText[$languageCode]
    ?? $homepageLocationReviewsText['en'];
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
                    Building Saudi ArabiaΓÇÖs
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
    <?php if ($homepageStatistics !== []): ?>
        <section
            class="statistics-strip"
            id="business-statistics"
            aria-label="<?= websiteEscape(
                $languageCode === 'ar'
                    ? 'إحصائيات الشركة'
                    : 'Company statistics'
            ) ?>"
        >
            <div class="container statistics-grid">
                <?php foreach ($homepageStatistics as $statistic): ?>
                    <article
                        class="statistic-item"
                        data-statistic-key="<?= websiteEscape(
                            $statistic['item_key']
                        ) ?>"
                    >
                        <?php
                        homepageStatisticRenderIcon(
                            $statistic['icon_key']
                        );
                        ?>

                        <div>
                            <strong><?= websiteEscape(
                                $statistic['value']
                                . $statistic['suffix']
                            ) ?></strong>

                            <span><?= websiteEscape(
                                $statistic['label']
                            ) ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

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
                    <?php
                    $divisionSlug =
                        trim((string)($division['slug'] ?? ''));

                    $divisionTitle =
                        trim((string)($division['title'] ?? ''));

                    $divisionDescription =
                        trim((string)($division['description'] ?? ''));

                    $divisionImage =
                        trim((string)($division['image'] ?? ''));

                    $divisionAltText =
                        trim((string)($division['alt_text'] ?? ''));

                    $divisionButtonLabel =
                        trim((string)($division['button_label'] ?? ''));

                    if ($divisionButtonLabel === '') {
                        $divisionButtonLabel =
                            $languageCode === 'ar'
                                ? 'استكشف القسم'
                                : 'Explore Division';
                    }

                    $divisionButtonUrl =
                        trim((string)($division['button_url'] ?? ''));

                    if (
                        $divisionButtonUrl === ''
                        || !str_starts_with($divisionButtonUrl, '/')
                        || str_starts_with($divisionButtonUrl, '//')
                    ) {
                        $divisionButtonUrl =
                            '/businesses/' .
                            rawurlencode($divisionSlug);
                    }

                    $divisionImageAvailable =
                        $divisionImage !== ''
                        && str_starts_with($divisionImage, '/')
                        && !str_contains($divisionImage, '..')
                        && is_file(__DIR__ . $divisionImage);
                    ?>
                    <article
                        class="division-card division-card-<?= htmlspecialchars($divisionSlug, ENT_QUOTES, 'UTF-8') ?>"
                        id="division-<?= htmlspecialchars($divisionSlug, ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <div class="division-card-media" aria-hidden="true">
                            <span class="division-card-image">
                                <?php if ($divisionImageAvailable): ?>
                                    <img
                                        src="<?= htmlspecialchars($divisionImage, ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($divisionAltText, ENT_QUOTES, 'UTF-8') ?>"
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
                                    <use href="#division-icon-<?= htmlspecialchars($divisionSlug, ENT_QUOTES, 'UTF-8') ?>"></use>
                                </svg>
                            </span>

                            <h3><?= htmlspecialchars($divisionTitle, ENT_QUOTES, 'UTF-8') ?></h3>

                            <p><?= htmlspecialchars($divisionDescription, ENT_QUOTES, 'UTF-8') ?></p>

                            <a
                                class="division-card-link"
                                href="<?= htmlspecialchars($divisionButtonUrl, ENT_QUOTES, 'UTF-8') ?>"
                                aria-label="<?= htmlspecialchars(
                                    $divisionButtonLabel . ' - ' . $divisionTitle,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                            >
                                <?= htmlspecialchars(
                                    $divisionButtonLabel,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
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

    <?php if ($whyHidayathVisible): ?>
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
                                                    ? '┘é╪╖╪º╪╣ ' . $sectorLabel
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
    <?php endif; ?>

    <?php if ($homepageTeamVisible && !empty($homepageTeamMembers)): ?>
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
                $homepageTeamSpeed = (int)($loadedHomepageTeam['carousel_speed'] ?? 3);
                $homepageTeamDirection = $languageCode === 'ar' ? 'rtl' : 'ltr';
                ?>
                <div
                    class="homepage-team-marquee"
                    data-team-speed="<?= (int)$homepageTeamSpeed ?>"
                    data-team-direction="<?= $homepageTeamDirection ?>"
                    tabindex="0"
                    role="region"
                    aria-label="<?= websiteEscape($homepageTeam['showcase_label']) ?>"
                >
                    <div class="homepage-team-marquee__nav" aria-label="<?= websiteEscape($homepageTeam['showcase_label']) ?>">
                        <button
                            class="homepage-team-nav-button homepage-team-nav-button--prev"
                            type="button"
                            data-team-previous
                            aria-label="<?= websiteEscape($homepageTeam['previous_label']) ?>"
                        >
                            <svg viewBox="0 0 20 20" aria-hidden="true">
                                <path d="M12.5 4.5L7 10l5.5 5.5"></path>
                            </svg>
                        </button>
                        <button
                            class="homepage-team-nav-button homepage-team-nav-button--next"
                            type="button"
                            data-team-next
                            aria-label="<?= websiteEscape($homepageTeam['next_label']) ?>"
                        >
                            <svg viewBox="0 0 20 20" aria-hidden="true">
                                <path d="M7.5 4.5L13 10l-5.5 5.5"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="homepage-team-track">
                        <?php foreach ([true, false, true] as $isDuplicate): ?>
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
                                        : ($languageCode === 'ar' ? 'عضو فريق هداية الدكن' : 'Hidayath Deccan Team Member');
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

    <?php if (($homepageLocationReviews['visible'] ?? false) === true): ?>
        <?php
        $locationReviewsContent = is_array($homepageLocationReviews['content'] ?? null)
            ? $homepageLocationReviews['content']
            : [];
        $locationReviewsLocation = is_array($homepageLocationReviews['location'] ?? null)
            ? $homepageLocationReviews['location']
            : [];
        $locationReviewsGoogle = is_array($homepageLocationReviews['google'] ?? null)
            ? $homepageLocationReviews['google']
            : [];
        $locationReviews = is_array($homepageLocationReviews['reviews'] ?? null)
            ? $homepageLocationReviews['reviews']
            : [];
        $googleRating = is_numeric($locationReviewsGoogle['rating'] ?? null)
            ? (float)$locationReviewsGoogle['rating']
            : null;
        $googleReviewCount = is_int($locationReviewsGoogle['user_rating_count'] ?? null)
            ? $locationReviewsGoogle['user_rating_count']
            : null;
        $readReviewsUrl = googlePlacesSafeGoogleUri($locationReviewsGoogle['google_maps_uri'] ?? null);
        ?>
        <section class="homepage-location-reviews" id="location-reviews" aria-labelledby="location-reviews-title">
            <div class="container">
                <header class="homepage-location-reviews__header">
                    <span class="section-kicker"><?= websiteEscape((string)($locationReviewsContent['kicker'] ?? '')) ?></span>
                    <h2 id="location-reviews-title"><?= websiteEscape((string)($locationReviewsContent['heading'] ?? '')) ?></h2>
                    <p><?= websiteEscape((string)($locationReviewsContent['description'] ?? '')) ?></p>
                </header>

                <div class="homepage-location-reviews__grid">
                    <article class="homepage-location-reviews__reviews">
                        <div class="homepage-location-reviews__reviews-heading">
                            <div>
                                <span class="homepage-location-reviews__google-mark" aria-hidden="true">G</span>
                                <h3><?= websiteEscape($locationReviewsText['reviews_heading']) ?></h3>
                            </div>
                            <?php if ($googleRating !== null): ?>
                                <div class="homepage-location-reviews__rating">
                                    <strong><?= websiteEscape(number_format($googleRating, 1)) ?></strong>
                                    <span class="homepage-location-reviews__stars" role="img" aria-label="<?= websiteEscape(sprintf($locationReviewsText['rating_label'], number_format($googleRating, 1))) ?>">
                                        <?php for ($star = 1; $star <= 5; $star++): ?>
                                            <span class="<?= $googleRating >= ($star - 0.25) ? 'is-filled' : '' ?>" aria-hidden="true">★</span>
                                        <?php endfor; ?>
                                    </span>
                                    <?php if ($googleReviewCount !== null): ?>
                                        <small><?= websiteEscape(sprintf($locationReviewsText['review_count'], number_format($googleReviewCount))) ?></small>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($locationReviews !== []): ?>
                            <div class="homepage-location-reviews__review-list">
                                <?php foreach ($locationReviews as $review): ?>
                                    <article class="homepage-location-reviews__review-card">
                                        <header>
                                            <?php if (is_string($review['author_photo_uri'] ?? null)): ?>
                                                <img src="<?= websiteEscape($review['author_photo_uri']) ?>" alt="" width="42" height="42" loading="lazy" referrerpolicy="no-referrer">
                                            <?php endif; ?>
                                            <div>
                                                <?php if (is_string($review['author_uri'] ?? null)): ?>
                                                    <a href="<?= websiteEscape($review['author_uri']) ?>" target="_blank" rel="noopener noreferrer nofollow"><?= websiteEscape((string)($review['author_name'] ?? '')) ?></a>
                                                <?php else: ?>
                                                    <strong><?= websiteEscape((string)($review['author_name'] ?? '')) ?></strong>
                                                <?php endif; ?>
                                                <?php if (trim((string)($review['relative_publish_time'] ?? '')) !== ''): ?>
                                                    <small><?= websiteEscape((string)$review['relative_publish_time']) ?></small>
                                                <?php endif; ?>
                                            </div>
                                            <?php if (is_numeric($review['rating'] ?? null)): ?>
                                                <span class="homepage-location-reviews__review-score" aria-label="<?= websiteEscape(sprintf($locationReviewsText['out_of_five'], number_format((float)$review['rating'], 1))) ?>">★ <?= websiteEscape(number_format((float)$review['rating'], 1)) ?></span>
                                            <?php endif; ?>
                                        </header>
                                        <?php if (trim((string)($review['text'] ?? '')) !== ''): ?>
                                            <p><?= websiteEscape((string)$review['text']) ?></p>
                                        <?php endif; ?>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="homepage-location-reviews__empty"><?= websiteEscape($locationReviewsText['no_reviews']) ?></p>
                        <?php endif; ?>

                        <?php if ($readReviewsUrl !== null): ?>
                            <a class="homepage-location-reviews__button homepage-location-reviews__button--secondary" href="<?= websiteEscape($readReviewsUrl) ?>" target="_blank" rel="noopener noreferrer nofollow">
                                <?= websiteEscape((string)($locationReviewsLocation['read_reviews_label'] ?? '')) ?>
                            </a>
                        <?php endif; ?>
                    </article>

                    <article class="homepage-location-reviews__map">
                        <?php if (is_string($locationReviewsLocation['embed_url'] ?? null)): ?>
                            <iframe
                                src="<?= websiteEscape($locationReviewsLocation['embed_url']) ?>"
                                title="<?= websiteEscape($locationReviewsText['map_title']) ?>"
                                loading="lazy"
                                allowfullscreen
                                referrerpolicy="strict-origin-when-cross-origin"
                            ></iframe>
                        <?php endif; ?>
                        <div class="homepage-location-reviews__location-card">
                            <span><?= websiteEscape($locationReviewsText['location_heading']) ?></span>
                            <?php if (trim((string)($locationReviewsLocation['name'] ?? '')) !== ''): ?>
                                <h3><?= websiteEscape((string)$locationReviewsLocation['name']) ?></h3>
                            <?php endif; ?>
                            <?php if (trim((string)($locationReviewsLocation['address'] ?? '')) !== ''): ?>
                                <address><?= websiteEscape((string)$locationReviewsLocation['address']) ?></address>
                            <?php endif; ?>
                            <?php if (is_string($locationReviewsLocation['directions_url'] ?? null)): ?>
                                <a class="homepage-location-reviews__button" href="<?= websiteEscape($locationReviewsLocation['directions_url']) ?>" target="_blank" rel="noopener noreferrer">
                                    <?= websiteEscape((string)($locationReviewsLocation['get_directions_label'] ?? '')) ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
