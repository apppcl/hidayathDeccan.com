<?php

declare(strict_types=1);

$pageTitle = "Building Saudi Arabia's Future with Excellence";
$pageDescription = 'Hidayath Deccan Company delivers trading, manufacturing, contracting, general supplies and professional services across Saudi Arabia.';
$currentPage = 'home';

require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/home.statistics.public.php';
require_once __DIR__ . '/includes/home.business-divisions.public.php';
require_once __DIR__ . '/includes/home.why-hidayath.public.php';
require_once __DIR__ . '/includes/home.team.public.php';
require_once __DIR__ . '/includes/home.location-reviews.public.php';
require_once __DIR__ . '/includes/home.cta.public.php';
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
        'kicker' => 'ÙØ±ÙŠÙ‚Ù†Ø§',
        'heading' => 'ØªØ¹Ø±Ù‘Ù Ø¹Ù„Ù‰ ÙØ±ÙŠÙ‚Ù†Ø§',
        'description' => 'ØªØ¹Ø±Ù‘Ù Ø¹Ù„Ù‰ Ø§Ù„Ø®Ø¨Ø±Ø§Øª Ø§Ù„ØªÙŠ ØªÙ‚ÙˆØ¯ Ù‡Ø¯Ø§ÙŠØ© Ø§Ù„Ø¯ÙƒÙ† Ø¥Ù„Ù‰ Ø§Ù„Ø£Ù…Ø§Ù… Ù…Ù† Ø®Ù„Ø§Ù„ Ø§Ù„Ø®Ø¨Ø±Ø© ÙˆØ§Ù„Ø§Ù„ØªØ²Ø§Ù… ÙˆØ§Ù„ØªÙ…ÙŠÙ‘Ø² ÙÙŠ Ø§Ù„Ø®Ø¯Ù…Ø©.',
        'button' => 'Ø¹Ø±Ø¶ Ø§Ù„Ù…Ù„Ù Ø§Ù„Ø´Ø®ØµÙŠ',
        'previous_label' => 'Ø£Ø¹Ø¶Ø§Ø¡ Ø§Ù„ÙØ±ÙŠÙ‚ Ø§Ù„Ø³Ø§Ø¨Ù‚ÙˆÙ†',
        'next_label' => 'Ø£Ø¹Ø¶Ø§Ø¡ Ø§Ù„ÙØ±ÙŠÙ‚ Ø§Ù„ØªØ§Ù„ÙŠÙˆÙ†',
        'photo_alt' => 'ØµÙˆØ±Ø© %s',
        'showcase_label' => 'Ù…Ù„ÙØ§Øª Ø§Ù„ÙØ±ÙŠÙ‚. ØªØªÙˆÙ‚Ù Ø§Ù„Ø­Ø±ÙƒØ© Ø¹Ù†Ø¯ ØªÙ…Ø±ÙŠØ± Ø§Ù„Ù…Ø¤Ø´Ø± Ø£Ùˆ Ø§Ù„ØªØ±ÙƒÙŠØ² Ø¯Ø§Ø®Ù„ Ù‡Ø°Ù‡ Ø§Ù„Ù…Ù†Ø·Ù‚Ø©.',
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
        'reviews_heading' => 'ØªÙ‚ÙŠÙŠÙ…Ø§Øª Google',
        'rating_label' => 'Ø§Ù„ØªÙ‚ÙŠÙŠÙ… %s Ù…Ù† 5 Ø¹Ù„Ù‰ Google',
        'review_count' => '%s Ù…Ù† ØªÙ‚ÙŠÙŠÙ…Ø§Øª Google',
        'no_reviews' => 'ØªÙØ§ØµÙŠÙ„ ØªÙ‚ÙŠÙŠÙ…Ø§Øª Google ØºÙŠØ± Ù…ØªØ§Ø­Ø© Ù…Ø¤Ù‚ØªÙ‹Ø§. Ù„Ø§ ÙŠØ²Ø§Ù„ Ø¨Ø¥Ù…ÙƒØ§Ù†Ùƒ Ù…Ø¹Ø±ÙØ© Ù…ÙˆÙ‚Ø¹Ù†Ø§ Ø£Ùˆ ÙØªØ­ Ø®Ø±Ø§Ø¦Ø· Google.',
        'map_title' => 'Ø®Ø±ÙŠØ·Ø© ØªÙˆØ¶Ø­ Ù…ÙˆÙ‚Ø¹ Ù‡ÙŠØ¯Ø§ÙŠØ« Ø¯ÙŠÙƒØ§Ù†',
        'location_heading' => 'Ù…ÙˆÙ‚Ø¹Ù†Ø§',
        'out_of_five' => '%s Ù…Ù† 5',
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
        'title' => 'Professional Services',
        'description' => 'Integrated services and business solutions that support efficient and sustainable operations.',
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
        'title' => ['en' => 'Industrial Delivery', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã¥â”˜Ã¼â”˜Ã¨â•ªâ–‘ â•ªÂºâ”˜Ã¤â•ªâ•¡â”˜Ã¥â•ªÂºâ•ªâ•£â”˜Ã¨'],
        'description' => [
            'en' => 'Integrated contracting, manufacturing and trading capabilities.',
            'ar' => 'â”˜Ã©â•ªÂ»â•ªâ–’â•ªÂºâ•ªÂ¬ â”˜Ã â•ªÂ¬â”˜Ã¢â•ªÂºâ”˜Ã â”˜Ã¤â•ªâŒ â”˜Ã¼â”˜Ã¨ â•ªÂºâ”˜Ã¤â”˜Ã â”˜Ã©â•ªÂºâ”˜Ãªâ”˜Ã¤â•ªÂºâ•ªÂ¬ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂ¬â•ªâ•¡â”˜Ã¥â”˜Ã¨â•ªâ•£ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¼â•ªÂºâ•ªâ–’â•ªâŒ.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-01-contracting-main.webp',
            'width' => 1200,
            'height' => 798,
            'alt' => [
                'en' => 'Contracting team delivering a major industrial project',
                'ar' => 'â”˜Ã¼â•ªâ–’â”˜Ã¨â”˜Ã© â”˜Ã â”˜Ã©â•ªÂºâ”˜Ãªâ”˜Ã¤â•ªÂºâ•ªÂ¬ â”˜Ã¨â”˜Ã¥â”˜Ã¼â•ªâ–‘ â”˜Ã â•ªâ”¤â•ªâ–’â”˜Ãªâ•ªâ•£â”˜Ã¯â•ªÂº â•ªâ•¡â”˜Ã¥â•ªÂºâ•ªâ•£â”˜Ã¨â”˜Ã¯â•ªÂº â”˜Ã¢â•ªÂ¿â”˜Ã¨â•ªâ–’â”˜Ã¯â•ªÂº',
            ],
            'label' => ['en' => 'Contracting', 'ar' => 'â•ªÂºâ”˜Ã¤â”˜Ã â”˜Ã©â•ªÂºâ”˜Ãªâ”˜Ã¤â•ªÂºâ•ªÂ¬'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-01-manufacturing-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Modern manufacturing operations', 'ar' => 'â•ªâ•£â”˜Ã â”˜Ã¤â”˜Ã¨â•ªÂºâ•ªÂ¬ â•ªÂ¬â•ªâ•¡â”˜Ã¥â”˜Ã¨â•ªâ•£ â•ªÂ¡â•ªÂ»â”˜Ã¨â•ªÂ½â•ªâŒ'],
                'label' => ['en' => 'Manufacturing', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªâ•¡â”˜Ã¥â”˜Ã¨â•ªâ•£'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-01-trading-support.webp',
                'width' => 1200,
                'height' => 750,
                'alt' => ['en' => 'International trading and logistics operations', 'ar' => 'â•ªâ•£â”˜Ã â”˜Ã¤â”˜Ã¨â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¼â•ªÂºâ•ªâ–’â•ªâŒ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂ«â•ªÂ»â”˜Ã â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â”˜Ã¤â”˜Ãªâ•ªÂ¼â•ªâ”‚â•ªÂ¬â”˜Ã¨â•ªâŒ â•ªÂºâ”˜Ã¤â•ªÂ»â”˜Ãªâ”˜Ã¤â”˜Ã¨â•ªâŒ'],
                'label' => ['en' => 'Trading', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¼â•ªÂºâ•ªâ–’â•ªâŒ'],
            ],
        ],
    ],
    [
        'title' => ['en' => 'Saudi Business Enablement', 'ar' => 'â•ªÂ¬â”˜Ã â”˜Ã¢â”˜Ã¨â”˜Ã¥ â•ªÂºâ”˜Ã¤â•ªÃºâ•ªâ•£â”˜Ã â•ªÂºâ”˜Ã¤ â”˜Ã¼â”˜Ã¨ â•ªÂºâ”˜Ã¤â”˜Ã â”˜Ã â”˜Ã¤â”˜Ã¢â•ªâŒ'],
        'description' => [
            'en' => 'Practical support for establishing and operating businesses in Saudi Arabia.',
            'ar' => 'â•ªÂ»â•ªâ•£â”˜Ã  â•ªâ•£â”˜Ã â”˜Ã¤â”˜Ã¨ â”˜Ã¤â•ªÂ¬â•ªÃºâ•ªâ”‚â”˜Ã¨â•ªâ”‚ â•ªÂºâ”˜Ã¤â•ªÃºâ•ªâ•£â”˜Ã â•ªÂºâ”˜Ã¤ â”˜Ãªâ•ªÂ¬â•ªâ”¤â•ªâ•‘â”˜Ã¨â”˜Ã¤â”˜Ã§â•ªÂº â”˜Ã¼â”˜Ã¨ â•ªÂºâ”˜Ã¤â”˜Ã â”˜Ã â”˜Ã¤â”˜Ã¢â•ªâŒ â•ªÂºâ”˜Ã¤â•ªâ•£â•ªâ–’â•ªÂ¿â”˜Ã¨â•ªâŒ â•ªÂºâ”˜Ã¤â•ªâ”‚â•ªâ•£â”˜Ãªâ•ªÂ»â”˜Ã¨â•ªâŒ.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-02-business-setup-main.webp',
            'width' => 1200,
            'height' => 800,
            'alt' => [
                'en' => 'Business professionals planning a Saudi market launch',
                'ar' => 'â”˜Ã â•ªÂ¬â•ªÂ«â•ªâ•¡â•ªâ•¡â”˜Ãªâ”˜Ã¥ â”˜Ã¨â•ªÂ«â•ªâ•–â•ªâ•–â”˜Ãªâ”˜Ã¥ â”˜Ã¤â•ªÃ‘â•ªâ•–â”˜Ã¤â•ªÂºâ”˜Ã© â•ªÃºâ•ªâ•£â”˜Ã â•ªÂºâ”˜Ã¤ â”˜Ã¼â”˜Ã¨ â•ªÂºâ”˜Ã¤â•ªâ”‚â”˜Ãªâ”˜Ã© â•ªÂºâ”˜Ã¤â•ªâ”‚â•ªâ•£â”˜Ãªâ•ªÂ»â”˜Ã¨',
            ],
            'label' => ['en' => 'Business Setup', 'ar' => 'â•ªÂ¬â•ªÃºâ•ªâ”‚â”˜Ã¨â•ªâ”‚ â•ªÂºâ”˜Ã¤â•ªÃºâ•ªâ•£â”˜Ã â•ªÂºâ”˜Ã¤'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-02-government-relations-support.webp',
                'width' => 1200,
                'height' => 768,
                'alt' => ['en' => 'Government relations support in Saudi Arabia', 'ar' => 'â•ªÂ»â•ªâ•£â”˜Ã  â•ªÂºâ”˜Ã¤â•ªâ•£â”˜Ã¤â•ªÂºâ”˜Ã©â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªÂ¡â”˜Ã¢â”˜Ãªâ”˜Ã â”˜Ã¨â•ªâŒ â”˜Ã¼â”˜Ã¨ â•ªÂºâ”˜Ã¤â”˜Ã â”˜Ã â”˜Ã¤â”˜Ã¢â•ªâŒ â•ªÂºâ”˜Ã¤â•ªâ•£â•ªâ–’â•ªÂ¿â”˜Ã¨â•ªâŒ â•ªÂºâ”˜Ã¤â•ªâ”‚â•ªâ•£â”˜Ãªâ•ªÂ»â”˜Ã¨â•ªâŒ'],
                'label' => ['en' => 'Government Relations', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªâ•£â”˜Ã¤â•ªÂºâ”˜Ã©â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªÂ¡â”˜Ã¢â”˜Ãªâ”˜Ã â”˜Ã¨â•ªâŒ'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-02-visa-services-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Professional visa services coordination', 'ar' => 'â•ªÂ¬â”˜Ã¥â•ªâ”‚â”˜Ã¨â”˜Ã© â”˜Ã â”˜Ã§â”˜Ã¥â”˜Ã¨ â”˜Ã¤â•ªÂ«â•ªÂ»â”˜Ã â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÃºâ•ªâ”¤â”˜Ã¨â•ªâ–’â•ªÂºâ•ªÂ¬'],
                'label' => ['en' => 'Visa Services', 'ar' => 'â•ªÂ«â•ªÂ»â”˜Ã â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÃºâ•ªâ”¤â”˜Ã¨â•ªâ–’â•ªÂºâ•ªÂ¬'],
            ],
        ],
    ],
    [
        'title' => ['en' => 'Professional Services & Commerce', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã©â”˜Ã¥â”˜Ã¨â•ªâŒ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¼â•ªÂºâ•ªâ–’â•ªâŒ'],
        'description' => [
            'en' => 'Modern technology, sourcing and supply solutions for growing organizations.',
            'ar' => 'â•ªÂ¡â”˜Ã¤â”˜Ãªâ”˜Ã¤ â•ªÂ¡â•ªÂ»â”˜Ã¨â•ªÂ½â•ªâŒ â”˜Ã¼â”˜Ã¨ â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã©â”˜Ã¥â”˜Ã¨â•ªâŒ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ãªâ•ªâ–’â”˜Ã¨â•ªÂ» â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÃ‘â”˜Ã â•ªÂ»â•ªÂºâ•ªÂ» â”˜Ã¤â•ªÂ»â•ªâ•£â”˜Ã  â”˜Ã¥â”˜Ã â”˜Ãª â•ªÂºâ”˜Ã¤â”˜Ã â”˜Ã¥â•ªâ”¤â•ªÃ³â•ªÂ¬.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-03-technology-main.webp',
            'width' => 1200,
            'height' => 800,
            'alt' => [
                'en' => 'Technology specialists supporting modern commerce',
                'ar' => 'â”˜Ã â•ªÂ¬â•ªÂ«â•ªâ•¡â•ªâ•¡â”˜Ãªâ”˜Ã¥ â”˜Ã¼â”˜Ã¨ â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã©â”˜Ã¥â”˜Ã¨â•ªâŒ â”˜Ã¨â•ªÂ»â•ªâ•£â”˜Ã â”˜Ãªâ”˜Ã¥ â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¼â•ªÂºâ•ªâ–’â•ªâŒ â•ªÂºâ”˜Ã¤â•ªÂ¡â•ªÂ»â”˜Ã¨â•ªÂ½â•ªâŒ',
            ],
            'label' => ['en' => 'Professional Services', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¡â”˜Ã¤â”˜Ãªâ”˜Ã¤ â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã©â”˜Ã¥â”˜Ã¨â•ªâŒ'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-03-trading-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Coordinated commercial trading activity', 'ar' => 'â”˜Ã¥â•ªâ”¤â•ªÂºâ•ªâ•– â•ªÂ¬â•ªÂ¼â•ªÂºâ•ªâ–’â”˜Ã¨ â”˜Ã â”˜Ã¥â•ªâ”‚â”˜Ã©'],
                'label' => ['en' => 'Trading', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¼â•ªÂºâ•ªâ–’â•ªâŒ'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-03-general-supplies-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Organized general supplies operation', 'ar' => 'â•ªâ•£â”˜Ã â”˜Ã¤â”˜Ã¨â•ªÂºâ•ªÂ¬ â”˜Ã â”˜Ã¥â•ªâ••â”˜Ã â•ªâŒ â”˜Ã¤â”˜Ã¤â•ªÂ¬â”˜Ãªâ•ªâ–’â”˜Ã¨â•ªÂ»â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªâ•£â•ªÂºâ”˜Ã â•ªâŒ'],
                'label' => ['en' => 'General Supplies', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ãªâ•ªâ–’â”˜Ã¨â•ªÂ»â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªâ•£â•ªÂºâ”˜Ã â•ªâŒ'],
            ],
        ],
    ],
    [
        'title' => ['en' => 'Workforce & Operations', 'ar' => 'â•ªÂºâ”˜Ã¤â”˜Ã©â”˜Ãªâ”˜Ã« â•ªÂºâ”˜Ã¤â•ªâ•£â•ªÂºâ”˜Ã â”˜Ã¤â•ªâŒ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªâ•£â”˜Ã â”˜Ã¤â”˜Ã¨â•ªÂºâ•ªÂ¬'],
        'description' => [
            'en' => 'Reliable workforce and operational support for projects and organizations.',
            'ar' => 'â•ªÂ»â•ªâ•£â”˜Ã  â”˜Ã â”˜Ãªâ•ªÂ½â”˜Ãªâ”˜Ã© â”˜Ã¤â”˜Ã¤â”˜Ã©â”˜Ãªâ”˜Ã« â•ªÂºâ”˜Ã¤â•ªâ•£â•ªÂºâ”˜Ã â”˜Ã¤â•ªâŒ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªâ•£â”˜Ã â”˜Ã¤â”˜Ã¨â•ªÂºâ•ªÂ¬ â”˜Ã¤â”˜Ã¤â”˜Ã â•ªâ”¤â•ªÂºâ•ªâ–’â”˜Ã¨â•ªâ•£ â”˜Ãªâ•ªÂºâ”˜Ã¤â”˜Ã â”˜Ã¥â•ªâ”¤â•ªÃ³â•ªÂ¬.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-04-manpower-main.webp',
            'width' => 1200,
            'height' => 800,
            'alt' => [
                'en' => 'Skilled workforce supporting industrial operations',
                'ar' => 'â”˜Ã©â”˜Ãªâ”˜Ã« â•ªâ•£â•ªÂºâ”˜Ã â”˜Ã¤â•ªâŒ â”˜Ã â•ªÂºâ”˜Ã§â•ªâ–’â•ªâŒ â•ªÂ¬â•ªÂ»â•ªâ•£â”˜Ã  â•ªÂºâ”˜Ã¤â•ªâ•£â”˜Ã â”˜Ã¤â”˜Ã¨â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªâ•¡â”˜Ã¥â•ªÂºâ•ªâ•£â”˜Ã¨â•ªâŒ',
            ],
            'label' => ['en' => 'Manpower Supply', 'ar' => 'â•ªÂ¬â”˜Ãªâ•ªâ–’â”˜Ã¨â•ªÂ» â•ªÂºâ”˜Ã¤â”˜Ã©â”˜Ãªâ”˜Ã« â•ªÂºâ”˜Ã¤â•ªâ•£â•ªÂºâ”˜Ã â”˜Ã¤â•ªâŒ'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-04-manpower-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Workforce professionals prepared for project delivery', 'ar' => 'â”˜Ã¢â”˜Ãªâ•ªÂºâ•ªÂ»â•ªâ–’ â”˜Ã â”˜Ã§â”˜Ã¥â”˜Ã¨â•ªâŒ â”˜Ã â•ªâ”‚â•ªÂ¬â•ªâ•£â•ªÂ»â•ªâŒ â”˜Ã¤â•ªÂ¬â”˜Ã¥â”˜Ã¼â”˜Ã¨â•ªâ–‘ â•ªÂºâ”˜Ã¤â”˜Ã â•ªâ”¤â•ªÂºâ•ªâ–’â”˜Ã¨â•ªâ•£'],
                'label' => ['en' => 'Workforce Solutions', 'ar' => 'â•ªÂ¡â”˜Ã¤â”˜Ãªâ”˜Ã¤ â•ªÂºâ”˜Ã¤â”˜Ã©â”˜Ãªâ”˜Ã« â•ªÂºâ”˜Ã¤â•ªâ•£â•ªÂºâ”˜Ã â”˜Ã¤â•ªâŒ'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-04-supplies-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Operational supplies prepared for delivery', 'ar' => 'â•ªÂ¬â”˜Ãªâ•ªâ–’â”˜Ã¨â•ªÂ»â•ªÂºâ•ªÂ¬ â•ªÂ¬â•ªâ”¤â•ªâ•‘â”˜Ã¨â”˜Ã¤â”˜Ã¨â•ªâŒ â”˜Ã â•ªÂ¼â”˜Ã§â•ªâ–“â•ªâŒ â”˜Ã¤â”˜Ã¤â•ªÂ¬â•ªâ”‚â”˜Ã¤â”˜Ã¨â”˜Ã '],
                'label' => ['en' => 'Operational Supplies', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ãªâ•ªâ–’â”˜Ã¨â•ªÂ»â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªâ”¤â•ªâ•‘â”˜Ã¨â”˜Ã¤â”˜Ã¨â•ªâŒ'],
            ],
        ],
    ],
    [
        'title' => ['en' => 'Supply Chain & Infrastructure', 'ar' => 'â•ªâ”‚â”˜Ã¤â•ªÂºâ•ªâ”‚â”˜Ã¤ â•ªÂºâ”˜Ã¤â•ªÃ‘â”˜Ã â•ªÂ»â•ªÂºâ•ªÂ» â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂ¿â”˜Ã¥â”˜Ã¨â•ªâŒ â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¡â•ªÂ¬â”˜Ã¨â•ªâŒ'],
        'description' => [
            'en' => 'Coordinated supply, trading and technology capabilities for business continuity.',
            'ar' => 'â”˜Ã©â•ªÂ»â•ªâ–’â•ªÂºâ•ªÂ¬ â”˜Ã â•ªÂ¬â•ªâ–’â•ªÂºâ•ªÂ¿â•ªâ•–â•ªâŒ â”˜Ã¼â”˜Ã¨ â•ªÂºâ”˜Ã¤â•ªÃ‘â”˜Ã â•ªÂ»â•ªÂºâ•ªÂ» â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¼â•ªÂºâ•ªâ–’â•ªâŒ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã©â”˜Ã¥â”˜Ã¨â•ªâŒ â”˜Ã¤â•ªÂ»â•ªâ•£â”˜Ã  â•ªÂºâ•ªâ”‚â•ªÂ¬â”˜Ã â•ªâ–’â•ªÂºâ•ªâ–’â”˜Ã¨â•ªâŒ â•ªÂºâ”˜Ã¤â•ªÃºâ•ªâ•£â”˜Ã â•ªÂºâ”˜Ã¤.',
        ],
        'main' => [
            'image' => '/assets/images/hero-slides-webp/scene-05-supply-chain-main.webp',
            'width' => 1200,
            'height' => 800,
            'alt' => [
                'en' => 'Integrated logistics and supply chain operations',
                'ar' => 'â•ªâ•£â”˜Ã â”˜Ã¤â”˜Ã¨â•ªÂºâ•ªÂ¬ â”˜Ã â•ªÂ¬â”˜Ã¢â•ªÂºâ”˜Ã â”˜Ã¤â•ªâŒ â”˜Ã¤â”˜Ã¤â•ªÂ«â•ªÂ»â”˜Ã â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â”˜Ã¤â”˜Ãªâ•ªÂ¼â•ªâ”‚â•ªÂ¬â”˜Ã¨â•ªâŒ â”˜Ãªâ•ªâ”‚â”˜Ã¤â•ªÂºâ•ªâ”‚â”˜Ã¤ â•ªÂºâ”˜Ã¤â•ªÃ‘â”˜Ã â•ªÂ»â•ªÂºâ•ªÂ»',
            ],
            'label' => ['en' => 'Supply Chain', 'ar' => 'â•ªâ”‚â”˜Ã¤â•ªÂºâ•ªâ”‚â”˜Ã¤ â•ªÂºâ”˜Ã¤â•ªÃ‘â”˜Ã â•ªÂ»â•ªÂºâ•ªÂ»'],
        ],
        'supporting' => [
            [
                'image' => '/assets/images/hero-slides-webp/scene-05-trading-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Trading network supporting business continuity', 'ar' => 'â•ªâ”¤â•ªÂ¿â”˜Ã¢â•ªâŒ â•ªÂ¬â•ªÂ¼â•ªÂºâ•ªâ–’â”˜Ã¨â•ªâŒ â•ªÂ¬â•ªÂ»â•ªâ•£â”˜Ã  â•ªÂºâ•ªâ”‚â•ªÂ¬â”˜Ã â•ªâ–’â•ªÂºâ•ªâ–’â”˜Ã¨â•ªâŒ â•ªÂºâ”˜Ã¤â•ªÃºâ•ªâ•£â”˜Ã â•ªÂºâ”˜Ã¤'],
                'label' => ['en' => 'Trading', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¼â•ªÂºâ•ªâ–’â•ªâŒ'],
            ],
            [
                'image' => '/assets/images/hero-slides-webp/scene-05-technology-support.webp',
                'width' => 1200,
                'height' => 800,
                'alt' => ['en' => 'Technology infrastructure supporting connected operations', 'ar' => 'â•ªÂ¿â”˜Ã¥â”˜Ã¨â•ªâŒ â•ªÂ¬â”˜Ã©â”˜Ã¥â”˜Ã¨â•ªâŒ â•ªÂ¬â•ªÂ»â•ªâ•£â”˜Ã  â•ªÂºâ”˜Ã¤â•ªâ•£â”˜Ã â”˜Ã¤â”˜Ã¨â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â”˜Ã â•ªÂ¬â•ªâ–’â•ªÂºâ•ªÂ¿â•ªâ•–â•ªâŒ'],
                'label' => ['en' => 'Technology', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã©â”˜Ã¥â”˜Ã¨â•ªâŒ'],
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
        'region' => 'â”˜Ã©â•ªÂ»â•ªâ–’â•ªÂºâ•ªÂ¬ â•ªâ”¤â•ªâ–’â”˜Ã¢â•ªâŒ â”˜Ã§â•ªÂ»â•ªÂºâ”˜Ã¨â•ªâŒ â•ªÂºâ”˜Ã¤â•ªÂ»â”˜Ã¢â”˜Ã¥',
        'previous' => 'â•ªÂºâ”˜Ã¤â•ªÃ‘â”˜Ã â”˜Ã¢â•ªÂºâ”˜Ã¥â”˜Ã¨â•ªâŒ â•ªÂºâ”˜Ã¤â•ªâ”‚â•ªÂºâ•ªÂ¿â”˜Ã©â•ªâŒ',
        'next' => 'â•ªÂºâ”˜Ã¤â•ªÃ‘â”˜Ã â”˜Ã¢â•ªÂºâ”˜Ã¥â”˜Ã¨â•ªâŒ â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂºâ”˜Ã¤â”˜Ã¨â•ªâŒ',
        'show' => 'â•ªâ•£â•ªâ–’â•ªâ•¢ â•ªÂºâ”˜Ã¤â•ªÃ‘â”˜Ã â”˜Ã¢â•ªÂºâ”˜Ã¥â”˜Ã¨â•ªâŒ',
        'pause' => 'â•ªÃ‘â”˜Ã¨â”˜Ã©â•ªÂºâ”˜Ã¼ â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¿â•ªÂ»â”˜Ã¨â”˜Ã¤ â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã¤â”˜Ã©â•ªÂºâ•ªÂªâ”˜Ã¨',
        'resume' => 'â•ªÂºâ•ªâ”‚â•ªÂ¬â•ªÂªâ”˜Ã¥â•ªÂºâ”˜Ã¼ â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¿â•ªÂ»â”˜Ã¨â”˜Ã¤ â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã¤â”˜Ã©â•ªÂºâ•ªÂªâ”˜Ã¨',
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
                'description' => "Practical understanding of the Kingdom's business environment, regulations and market requirements.",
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
        'kicker' => 'â”˜Ã¤â”˜Ã â•ªÂºâ•ªâ–‘â•ªÂº â”˜Ã§â•ªÂ»â•ªÂºâ”˜Ã¨â•ªâŒ â•ªÂºâ”˜Ã¤â•ªÂ»â”˜Ã¢â”˜Ã¥',
        'headline' => 'â•ªâ”¤â•ªâ–’â”˜Ã¨â”˜Ã¢ â”˜Ã â”˜Ãªâ•ªÂ½â”˜Ãªâ”˜Ã© â”˜Ã¤â”˜Ã¥â”˜Ã â”˜Ãª â•ªÂºâ”˜Ã¤â•ªÃºâ•ªâ•£â”˜Ã â•ªÂºâ”˜Ã¤ â•ªÂºâ”˜Ã¤â”˜Ã â•ªÂ¬â”˜Ã¢â•ªÂºâ”˜Ã â”˜Ã¤',
        'introduction' => 'â•ªÂ¬â•ªÂ¼â”˜Ã â•ªâ•£ â•ªâ”¤â•ªâ–’â”˜Ã¢â•ªâŒ â”˜Ã§â•ªÂ»â•ªÂºâ”˜Ã¨â•ªâŒ â•ªÂºâ”˜Ã¤â•ªÂ»â”˜Ã¢â”˜Ã¥ â•ªÂ¿â”˜Ã¨â”˜Ã¥ â•ªÂºâ”˜Ã¤â”˜Ã â•ªâ•£â•ªâ–’â”˜Ã¼â•ªâŒ â•ªÂ¿â•ªÂºâ”˜Ã¤â•ªâ”‚â”˜Ãªâ”˜Ã© â”˜Ãªâ•ªÂºâ”˜Ã¤â”˜Ã©â•ªÂ»â•ªâ–’â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªâ”¤â•ªâ•‘â”˜Ã¨â”˜Ã¤â”˜Ã¨â•ªâŒ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂ¡â”˜Ã¤â”˜Ãªâ”˜Ã¤ â•ªÂºâ”˜Ã¤â”˜Ã â•ªÂ»â•ªâ•£â”˜Ãªâ”˜Ã â•ªâŒ â•ªÂ¿â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã©â”˜Ã¥â”˜Ã¨â•ªâŒ â”˜Ã¤â”˜Ã â•ªâ”‚â•ªÂºâ•ªâ•£â•ªÂ»â•ªâŒ â•ªÂºâ”˜Ã¤â”˜Ã â”˜Ã¥â•ªâ”¤â•ªÃ³â•ªÂ¬ â•ªâ•£â”˜Ã¤â”˜Ã« â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÃºâ•ªâ”‚â”˜Ã¨â•ªâ”‚ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂ¬â•ªâ”¤â•ªâ•‘â”˜Ã¨â”˜Ã¤ â”˜Ãªâ•ªÂºâ”˜Ã¤â”˜Ã¥â”˜Ã â”˜Ãª â•ªÂ¿â•ªÂ½â”˜Ã©â•ªâŒ â”˜Ã¼â”˜Ã¨ â•ªÂºâ”˜Ã¤â”˜Ã â”˜Ã â”˜Ã¤â”˜Ã¢â•ªâŒ â•ªÂºâ”˜Ã¤â•ªâ•£â•ªâ–’â•ªÂ¿â”˜Ã¨â•ªâŒ â•ªÂºâ”˜Ã¤â•ªâ”‚â•ªâ•£â”˜Ãªâ•ªÂ»â”˜Ã¨â•ªâŒ.',
        'visual_eyebrow' => 'â”˜Ã©â•ªÂ»â•ªâ–’â•ªÂºâ•ªÂ¬ â”˜Ã â•ªÂ¬â•ªâ•£â•ªÂ»â•ªÂ»â•ªâŒ â•ªÂºâ”˜Ã¤â”˜Ã©â•ªâ•–â•ªÂºâ•ªâ•£â•ªÂºâ•ªÂ¬',
        'visual_label' => 'â”˜Ã©â•ªÂ»â•ªâ–’â•ªÂºâ•ªÂ¬ â”˜Ã â•ªÂ¬â”˜Ã¢â•ªÂºâ”˜Ã â”˜Ã¤â•ªâŒ. â•ªâ”¤â•ªâ–’â”˜Ã¨â”˜Ã¢ â”˜Ãªâ•ªÂºâ•ªÂ¡â•ªÂ» â”˜Ã â”˜Ãªâ•ªÂ½â”˜Ãªâ”˜Ã©.',
        'strengths' => [
            [
                'key' => 'saudi-market',
                'title' => 'â•ªÂ«â•ªÂ¿â•ªâ–’â•ªâŒ â•ªÂ¿â•ªÂºâ”˜Ã¤â•ªâ”‚â”˜Ãªâ”˜Ã© â•ªÂºâ”˜Ã¤â•ªâ”‚â•ªâ•£â”˜Ãªâ•ªÂ»â”˜Ã¨',
                'description' => 'â”˜Ã¼â”˜Ã§â”˜Ã  â•ªâ•£â”˜Ã â”˜Ã¤â”˜Ã¨ â”˜Ã¤â•ªÂ¿â”˜Ã¨â•ªÂªâ•ªâŒ â•ªÂºâ”˜Ã¤â•ªÃºâ•ªâ•£â”˜Ã â•ªÂºâ”˜Ã¤ â”˜Ã¼â”˜Ã¨ â•ªÂºâ”˜Ã¤â”˜Ã â”˜Ã â”˜Ã¤â”˜Ã¢â•ªâŒ â”˜Ãªâ”˜Ã â•ªÂ¬â•ªâ•–â”˜Ã¤â•ªÂ¿â•ªÂºâ•ªÂ¬â”˜Ã§â•ªÂº â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã¥â•ªâ••â”˜Ã¨â”˜Ã â”˜Ã¨â•ªâŒ â”˜Ãªâ•ªÂºâ•ªÂ¡â•ªÂ¬â”˜Ã¨â•ªÂºâ•ªÂ¼â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªâ”‚â”˜Ãªâ”˜Ã©.',
            ],
            [
                'key' => 'integrated-solutions',
                'title' => 'â•ªÂ¡â”˜Ã¤â”˜Ãªâ”˜Ã¤ â•ªÃºâ•ªâ•£â”˜Ã â•ªÂºâ”˜Ã¤ â”˜Ã â•ªÂ¬â”˜Ã¢â•ªÂºâ”˜Ã â”˜Ã¤â•ªâŒ',
                'description' => 'â•ªÂ«â•ªÂ»â”˜Ã â•ªÂºâ•ªÂ¬ â”˜Ã â•ªÂ¬â•ªâ–’â•ªÂºâ•ªÂ¿â•ªâ•–â•ªâŒ â•ªÂ¬â•ªâ”¤â”˜Ã â”˜Ã¤ â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¼â•ªÂºâ•ªâ–’â•ªâŒ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂ¬â•ªâ•¡â”˜Ã¥â”˜Ã¨â•ªâ•£ â”˜Ãªâ•ªÂºâ”˜Ã¤â”˜Ã â”˜Ã©â•ªÂºâ”˜Ãªâ”˜Ã¤â•ªÂºâ•ªÂ¬ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã©â”˜Ã¥â”˜Ã¨â•ªâŒ â”˜Ãªâ•ªÂ»â•ªâ•£â”˜Ã  â•ªÂºâ”˜Ã¤â•ªÃºâ•ªâ•£â”˜Ã â•ªÂºâ”˜Ã¤.',
            ],
            [
                'key' => 'quality-compliance',
                'title' => 'â•ªÂºâ”˜Ã¤â•ªÂ¼â”˜Ãªâ•ªÂ»â•ªâŒ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂºâ”˜Ã â•ªÂ¬â•ªÂ½â•ªÂºâ”˜Ã¤',
                'description' => 'â•ªÂ¬â”˜Ã¥â”˜Ã¼â”˜Ã¨â•ªâ–‘ â”˜Ã â•ªâ”‚â•ªÃ±â”˜Ãªâ”˜Ã¤ â”˜Ã¨â•ªâ–’â•ªÂºâ•ªâ•£â”˜Ã¨ â•ªÂºâ”˜Ã¤â”˜Ã â•ªâ•£â•ªÂºâ”˜Ã¨â”˜Ã¨â•ªâ–’ â•ªÂºâ”˜Ã¤â”˜Ã â”˜Ã§â”˜Ã¥â”˜Ã¨â•ªâŒ â”˜Ãªâ•ªÂºâ”˜Ã¤â”˜Ã â•ªÂ¬â•ªâ•–â”˜Ã¤â•ªÂ¿â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã¥â•ªâ••â”˜Ã¨â”˜Ã â”˜Ã¨â•ªâŒ â”˜Ãªâ•ªÂºâ•ªÂ¡â•ªÂ¬â”˜Ã¨â•ªÂºâ•ªÂ¼â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªâ•£â”˜Ã â”˜Ã¤â•ªÂºâ•ªÃ­.',
            ],
            [
                'key' => 'technology-delivery',
                'title' => 'â•ªÂ¬â”˜Ã¥â”˜Ã¼â”˜Ã¨â•ªâ–‘ â”˜Ã â•ªÂ»â•ªâ•£â”˜Ãªâ”˜Ã  â•ªÂ¿â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã©â”˜Ã¥â”˜Ã¨â•ªâŒ',
                'description' => 'â•ªÃºâ”˜Ã¥â•ªâ••â”˜Ã â•ªâŒ â•ªÂ¡â•ªÂ»â”˜Ã¨â•ªÂ½â•ªâŒ â”˜Ãªâ•ªÃºâ•ªÂ»â”˜Ãªâ•ªÂºâ•ªÂ¬ â•ªâ–’â”˜Ã©â”˜Ã â”˜Ã¨â•ªâŒ â”˜Ãªâ•ªÂºâ•ªÂ¿â•ªÂ¬â”˜Ã¢â•ªÂºâ•ªâ–’ â•ªâ•£â”˜Ã â”˜Ã¤â”˜Ã¨ â”˜Ã¨â•ªâ•£â•ªâ–“â•ªâ–“ â•ªÂºâ”˜Ã¤â”˜Ã¢â”˜Ã¼â•ªÂºâ•ªÃ­â•ªâŒ â”˜Ãªâ•ªÂºâ”˜Ã¤â”˜Ãªâ•ªâ•¢â”˜Ãªâ•ªÂ¡ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¡â”˜Ã¢â”˜Ã .',
            ],
            [
                'key' => 'reliable-execution',
                'title' => 'â•ªÂ¬â”˜Ã¥â”˜Ã¼â”˜Ã¨â•ªâ–‘ â”˜Ã â”˜Ãªâ•ªÂ½â”˜Ãªâ”˜Ã©',
                'description' => 'â•ªÂ¬â•ªÂ«â•ªâ•–â”˜Ã¨â•ªâ•– â”˜Ã â”˜Ã¥â•ªâ••â”˜Ã  â”˜Ãªâ•ªÂ¬â”˜Ã¥â•ªâ”‚â”˜Ã¨â”˜Ã© â”˜Ã â•ªâ”‚â•ªÃ±â”˜Ãªâ”˜Ã¤ â”˜Ãªâ•ªÂ¬â”˜Ã¥â”˜Ã¼â”˜Ã¨â•ªâ–‘ â”˜Ã â”˜Ã¥â•ªâ•¢â•ªÂ¿â•ªâ•– â”˜Ã¼â”˜Ã¨ â”˜Ã â•ªÂ«â•ªÂ¬â”˜Ã¤â”˜Ã¼ â”˜Ã â•ªâ–’â•ªÂºâ•ªÂ¡â”˜Ã¤ â•ªÂºâ”˜Ã¤â•ªâ•£â”˜Ã â”˜Ã¤.',
            ],
            [
                'key' => 'partnership',
                'title' => 'â•ªâ”¤â•ªâ–’â•ªÂºâ”˜Ã¢â•ªâŒ â•ªâ•–â”˜Ãªâ”˜Ã¨â”˜Ã¤â•ªâŒ â•ªÂºâ”˜Ã¤â•ªÃºâ”˜Ã â•ªÂ»',
                'description' => 'â”˜Ã¥â”˜Ã§â•ªÂ¼ â”˜Ã¨â•ªâ–’â”˜Ã¢â•ªâ–“ â•ªâ•£â”˜Ã¤â”˜Ã« â•ªÂ¿â”˜Ã¥â•ªÂºâ•ªÃ­ â•ªâ•£â”˜Ã¤â•ªÂºâ”˜Ã©â•ªÂºâ•ªÂ¬ â”˜Ã â•ªâ”‚â•ªÂ¬â•ªÂ»â•ªÂºâ”˜Ã â•ªâŒ â”˜Ã©â•ªÂºâ•ªÂªâ”˜Ã â•ªâŒ â•ªâ•£â”˜Ã¤â”˜Ã« â•ªÂºâ”˜Ã¤â•ªÂ½â”˜Ã©â•ªâŒ â”˜Ãªâ•ªÂºâ”˜Ã¤â•ªÂºâ•ªâ”‚â•ªÂ¬â•ªÂ¼â•ªÂºâ•ªÂ¿â•ªâŒ â”˜Ãªâ”˜Ã¥â•ªÂ¼â•ªÂºâ•ªÂ¡ â•ªÂºâ”˜Ã¤â•ªâ•£â”˜Ã â”˜Ã¤â•ªÂºâ•ªÃ­.',
            ],
        ],
    ],
];

$whyHidayathShowcase = [
    [
        'labels' => ['en' => 'Trading', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÂ¼â•ªÂºâ•ªâ–’â•ªâŒ'],
        'image' => '/assets/images/divisions/trading.webp',
    ],
    [
        'labels' => ['en' => 'Manufacturing', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªâ•¡â”˜Ã¥â”˜Ã¨â•ªâ•£'],
        'image' => '/assets/images/divisions/manufacturing.webp',
    ],
    [
        'labels' => ['en' => 'Contracting', 'ar' => 'â•ªÂºâ”˜Ã¤â”˜Ã â”˜Ã©â•ªÂºâ”˜Ãªâ”˜Ã¤â•ªÂºâ•ªÂ¬'],
        'image' => '/assets/images/divisions/contracting.webp',
    ],
    [
        'labels' => ['en' => 'General Supplies', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ãªâ•ªâ–’â”˜Ã¨â•ªÂ»â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªâ•£â•ªÂºâ”˜Ã â•ªâŒ'],
        'image' => '/assets/images/divisions/general-supplies.webp',
    ],
    [
        'labels' => ['en' => 'Business Setup', 'ar' => 'â•ªÂ¬â•ªÃºâ•ªâ”‚â”˜Ã¨â•ªâ”‚ â•ªÂºâ”˜Ã¤â•ªÃºâ•ªâ•£â”˜Ã â•ªÂºâ”˜Ã¤'],
        'image' => '/assets/images/divisions/business-setup.webp',
    ],
    [
        'labels' => ['en' => 'Government Relations', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªâ•£â”˜Ã¤â•ªÂºâ”˜Ã©â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªÂ¡â”˜Ã¢â”˜Ãªâ”˜Ã â”˜Ã¨â•ªâŒ'],
        'image' => '/assets/images/divisions/government-relations.webp',
    ],
    [
        'labels' => ['en' => 'Visa Services', 'ar' => 'â•ªÂ«â•ªÂ»â”˜Ã â•ªÂºâ•ªÂ¬ â•ªÂºâ”˜Ã¤â•ªÂ¬â•ªÃºâ•ªâ”¤â”˜Ã¨â•ªâ–’â•ªÂºâ•ªÂ¬'],
        'image' => '/assets/images/divisions/visa-services.webp',
    ],
    [
        'labels' => ['en' => 'Professional Services', 'ar' => 'â•ªÂºâ”˜Ã¤â•ªÂ¡â”˜Ã¤â”˜Ãªâ”˜Ã¤ â•ªÂºâ”˜Ã¤â•ªÂ¬â”˜Ã©â”˜Ã¥â”˜Ã¨â•ªâŒ'],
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

$homepageCta = null;

try {
    $homepageCta = websiteLoadHomeCta(
        websiteDatabase(),
        $languageCode
    );
} catch (Throwable $exception) {
    error_log('Homepage Call to Action section could not be loaded.');
}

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
                    Building Saudi Arabia's
                    <span>Future with Excellence</span>
                </h1>

                <div class="business-lines" aria-label="Hidayath Deccan business lines">
                    <p id="businesses">
                        <span>Trading</span>
                        <span>Manufacturing</span>
                        <span>Contracting</span>
                        <span>General Supplies</span>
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
                    ? 'Ø¥Ø­ØµØ§Ø¦ÙŠØ§Øª Ø§Ù„Ø´Ø±ÙƒØ©'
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
                                ? 'Ø§Ø³ØªÙƒØ´Ù Ø§Ù„Ù‚Ø³Ù…'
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
                                                    ? 'â”˜Ã©â•ªâ•–â•ªÂºâ•ªâ•£ ' . $sectorLabel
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
                                        : ($languageCode === 'ar' ? 'Ø¹Ø¶Ùˆ ÙØ±ÙŠÙ‚ Ù‡Ø¯Ø§ÙŠØ© Ø§Ù„Ø¯ÙƒÙ†' : 'Hidayath Deccan Team Member');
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
                                            <span class="<?= $googleRating >= ($star - 0.25) ? 'is-filled' : '' ?>" aria-hidden="true">â˜…</span>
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
                                                <span class="homepage-location-reviews__review-score" aria-label="<?= websiteEscape(sprintf($locationReviewsText['out_of_five'], number_format((float)$review['rating'], 1))) ?>">â˜… <?= websiteEscape(number_format((float)$review['rating'], 1)) ?></span>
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

    <?php if (is_array($homepageCta)): ?>
        <?php
        $ctaPrimary = is_array($homepageCta['primary'] ?? null)
            ? $homepageCta['primary']
            : [];

        $ctaSecondary = is_array($homepageCta['secondary'] ?? null)
            ? $homepageCta['secondary']
            : [];

        $ctaPhone = is_array($homepageCta['phone'] ?? null)
            ? $homepageCta['phone']
            : [];

        $ctaWhatsapp = is_array($homepageCta['whatsapp'] ?? null)
            ? $homepageCta['whatsapp']
            : [];

        $ctaSocials = is_array($homepageCta['socials'] ?? null)
            ? $homepageCta['socials']
            : [];

        $ctaLabels = $languageCode === 'ar'
            ? [
                'call' => 'اتصل بنا',
                'whatsapp' => 'واتساب',
                'social' => 'تابعونا',
                'linkedin' => 'LinkedIn',
                'x' => 'X',
                'instagram' => 'Instagram',
                'facebook' => 'Facebook',
                'youtube' => 'YouTube',
            ]
            : [
                'call' => 'Call Us',
                'whatsapp' => 'WhatsApp',
                'social' => 'Follow Us',
                'linkedin' => 'LinkedIn',
                'x' => 'X',
                'instagram' => 'Instagram',
                'facebook' => 'Facebook',
                'youtube' => 'YouTube',
            ];
        ?>

        <section class="homepage-cta" id="contact-cta" aria-labelledby="homepage-cta-title">
            <div class="homepage-cta__pattern" aria-hidden="true"></div>

            <div class="container homepage-cta__container">
                <div class="homepage-cta__content">
                    <?php if (($homepageCta['kicker'] ?? '') !== ''): ?>
                        <span class="homepage-cta__kicker">
                            <?= websiteEscape((string)$homepageCta['kicker']) ?>
                        </span>
                    <?php endif; ?>

                    <h2 id="homepage-cta-title">
                        <?= websiteEscape((string)($homepageCta['heading'] ?? '')) ?>
                    </h2>

                    <?php if (($homepageCta['body'] ?? '') !== ''): ?>
                        <p class="homepage-cta__description">
                            <?= websiteEscape((string)$homepageCta['body']) ?>
                        </p>
                    <?php endif; ?>

                    <div class="homepage-cta__actions">
                        <?php if (($ctaPrimary['label'] ?? '') !== '' && ($ctaPrimary['url'] ?? '') !== ''): ?>
                            <a class="homepage-cta__button homepage-cta__button--primary"
                               href="<?= websiteEscape((string)$ctaPrimary['url']) ?>">
                                <span><?= websiteEscape((string)$ctaPrimary['label']) ?></span>
                                <svg viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M4 10h12M11 5l5 5-5 5"></path>
                                </svg>
                            </a>
                        <?php endif; ?>

                        <?php if (($ctaSecondary['label'] ?? '') !== '' && ($ctaSecondary['url'] ?? '') !== ''): ?>
                            <a class="homepage-cta__button homepage-cta__button--secondary"
                               href="<?= websiteEscape((string)$ctaSecondary['url']) ?>">
                                <?= websiteEscape((string)$ctaSecondary['label']) ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <aside class="homepage-cta__connect" aria-label="<?= websiteEscape($ctaLabels['social']) ?>">
                    <div class="homepage-cta__contact-grid">
                        <?php if (($ctaPhone['href'] ?? '') !== ''): ?>
                            <a class="homepage-cta__contact"
                               href="<?= websiteEscape((string)$ctaPhone['href']) ?>">
                                <span class="homepage-cta__contact-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M7.2 3.5 4.7 5.1c-.7.5-.9 1.4-.5 2.2 2.8 5.6 6.1 8.9 11.7 11.7.8.4 1.7.2 2.2-.5l1.6-2.5c.4-.7.3-1.5-.3-2l-2.8-2.1c-.6-.4-1.3-.4-1.9 0l-1.3.9a14.7 14.7 0 0 1-2.2-1.8 14.7 14.7 0 0 1-1.8-2.2l.9-1.3c.4-.6.4-1.3 0-1.9L9.2 3.8c-.5-.6-1.3-.7-2-.3Z"></path>
                                    </svg>
                                </span>

                                <span>
                                    <small><?= websiteEscape($ctaLabels['call']) ?></small>
                                    <strong dir="ltr"><?= websiteEscape((string)($ctaPhone['display'] ?? '')) ?></strong>
                                </span>
                            </a>
                        <?php endif; ?>

                        <?php if (($ctaWhatsapp['href'] ?? '') !== ''): ?>
                            <a class="homepage-cta__contact"
                               href="<?= websiteEscape((string)$ctaWhatsapp['href']) ?>"
                               target="_blank"
                               rel="noopener noreferrer">
                                <span class="homepage-cta__contact-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M20.5 11.7a8.5 8.5 0 0 1-12.6 7.4L3.5 20.5l1.4-4.3a8.5 8.5 0 1 1 15.6-4.5Z"></path>
                                        <path d="M8.5 7.9c.3-.3.6-.3.9-.1l1.1 1.7c.2.3.1.6-.1.8l-.7.7c.7 1.5 1.8 2.6 3.3 3.3l.7-.7c.2-.2.5-.3.8-.1l1.7 1.1c.3.2.3.6.1.9-.5.8-1.3 1.2-2.2 1.1-3.5-.5-6.2-3.2-6.7-6.7-.1-.8.3-1.6 1.1-2Z"></path>
                                    </svg>
                                </span>

                                <span>
                                    <small><?= websiteEscape($ctaLabels['whatsapp']) ?></small>
                                    <strong dir="ltr"><?= websiteEscape((string)($ctaWhatsapp['display'] ?? '')) ?></strong>
                                </span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <?php if ($ctaSocials !== []): ?>
                        <div class="homepage-cta__social">
                            <span><?= websiteEscape($ctaLabels['social']) ?></span>

                            <div class="homepage-cta__social-links">
                                <?php foreach ($ctaSocials as $network => $url): ?>
                                    <a
                                        href="<?= websiteEscape((string)$url) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="<?= websiteEscape((string)($ctaLabels[$network] ?? ucfirst((string)$network))) ?>"
                                    >
                                        <span><?= websiteEscape((string)($ctaLabels[$network] ?? ucfirst((string)$network))) ?></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </aside>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
