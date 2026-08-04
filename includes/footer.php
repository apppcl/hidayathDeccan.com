<?php

declare(strict_types=1);

$site = $site ?? require __DIR__ . '/../config/site.php';
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="brand footer-brand" href="/">
                <span class="brand-mark" aria-hidden="true">HD</span>

                <span class="brand-copy">
                    <strong>Hidayath Deccan</strong>
                    <small>Complete IT Solutions</small>
                </span>
            </a>

            <p class="footer-summary">
                Technology solutions designed to simplify operations,
                connect teams and support sustainable business growth.
            </p>
        </div>

        <div>
            <h2>Solutions</h2>

            <ul>
                <li><a href="#solutions">ERP Implementation</a></li>
                <li><a href="#solutions">Business Applications</a></li>
                <li><a href="#solutions">Cloud and Infrastructure</a></li>
                <li><a href="#solutions">Managed IT Services</a></li>
            </ul>
        </div>

        <div>
            <h2>Contact</h2>

            <ul>
                <li>
                    <a href="mailto:<?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </li>
                <li><?= htmlspecialchars($site['location'], ENT_QUOTES, 'UTF-8') ?></li>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>
            &copy; <?= date('Y') ?>
            <?= htmlspecialchars($site['legal_name'], ENT_QUOTES, 'UTF-8') ?>.
            All rights reserved.
        </p>

        <a href="#home">Back to top</a>
    </div>
</footer>

<script src="/assets/js/app.js?v=2.0.0" defer></script>
</body>
</html>
