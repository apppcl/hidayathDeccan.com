<?php

declare(strict_types=1);

http_response_code(404);

$pageTitle = 'Page Not Found';
$pageDescription = 'The requested page could not be found.';

require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="hero" style="min-height: 680px;">
        <div class="container hero-grid" style="min-height: 680px; grid-template-columns: 1fr;">
            <div class="hero-content">
                <span class="eyebrow">Error 404</span>

                <h1>
                    The page you requested
                    <span>could not be found.</span>
                </h1>

                <p class="hero-lead">
                    The address may have changed or the page may no longer exist.
                </p>

                <a class="button button-primary" href="/">
                    Return to Homepage
                </a>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>