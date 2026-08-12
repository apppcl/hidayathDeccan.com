<?php

declare(strict_types=1);

$site = $site ?? require __DIR__ . '/../config/site.php';

$footerLanguageCode = isset($languageCode) && $languageCode === 'ar'
    ? 'ar'
    : 'en';

$footerContactText = [
    'en' => [
        'heading' => 'Contact',
        'telephone_label' => 'Call +966 11 409 2946',
        'whatsapp_label' => 'WhatsApp +966 58 344 0399',
        'email_label' => 'Email ' . $site['email'],
    ],
    'ar' => [
        'heading' => 'اتصل بنا',
        'telephone_label' => 'اتصل على +966 11 409 2946',
        'whatsapp_label' => 'تواصل عبر واتساب على +966 58 344 0399',
        'email_label' => 'البريد الإلكتروني ' . $site['email'],
    ],
][$footerLanguageCode];

$footerTelephone = '+966 11 409 2946';
$footerTelephoneUrl = 'tel:+966114092946';
$footerWhatsApp = '+966 58 344 0399';
$footerWhatsAppUrl = 'https://wa.me/966583440399';
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="brand footer-brand" href="/">
                <img class="footer-brand-logo" src="/assets/images/branding/hdc-logo.png" alt="Hidayath Deccan Company">

                <span class="brand-copy">
                    <strong>Hidayath Deccan Company</strong>
                    <small>Trading | Manufacturing | Services</small>
                </span>
            </a>

            <p class="footer-summary">
                Integrated trading, manufacturing and professional services
                supporting businesses across Saudi Arabia.
            </p>
        </div>

        <div>
            <h2>Solutions</h2>

            <ul>
                <li><a href="#businesses">Trading</a></li>
                <li><a href="#businesses">Manufacturing</a></li>
                <li><a href="#businesses">Contracting</a></li>
                <li><a href="#businesses">General Supplies</a></li>
            </ul>
        </div>

        <div>
            <h2><?= websiteEscape($footerContactText['heading']) ?></h2>

            <ul class="footer-contact-list">
                <li>
                    <a
                        href="<?= websiteEscape($footerTelephoneUrl) ?>"
                        aria-label="<?= websiteEscape($footerContactText['telephone_label']) ?>"
                    >
                        <svg aria-hidden="true" viewBox="0 0 24 24">
                            <path d="M7.2 3.5 4.7 5.1c-.7.5-.9 1.4-.5 2.2 2.8 5.6 6.1 8.9 11.7 11.7.8.4 1.7.2 2.2-.5l1.6-2.5c.4-.7.3-1.5-.3-2l-2.8-2.1c-.6-.4-1.3-.4-1.9 0l-1.3.9a14.7 14.7 0 0 1-2.2-1.8 14.7 14.7 0 0 1-1.8-2.2l.9-1.3c.4-.6.4-1.3 0-1.9L9.2 3.8c-.5-.6-1.3-.7-2-.3Z"></path>
                        </svg>
                        <span dir="ltr"><?= websiteEscape($footerTelephone) ?></span>
                    </a>
                </li>
                <li>
                    <a
                        href="<?= websiteEscape($footerWhatsAppUrl) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="<?= websiteEscape($footerContactText['whatsapp_label']) ?>"
                    >
                        <svg aria-hidden="true" viewBox="0 0 24 24">
                            <path d="M20.5 11.7a8.5 8.5 0 0 1-12.6 7.4L3.5 20.5l1.4-4.3a8.5 8.5 0 1 1 15.6-4.5Z"></path>
                            <path d="M8.5 7.9c.3-.3.6-.3.9-.1l1.1 1.7c.2.3.1.6-.1.8l-.7.7c.7 1.5 1.8 2.6 3.3 3.3l.7-.7c.2-.2.5-.3.8-.1l1.7 1.1c.3.2.3.6.1.9-.5.8-1.3 1.2-2.2 1.1-3.5-.5-6.2-3.2-6.7-6.7-.1-.8.3-1.6 1.1-2Z"></path>
                        </svg>
                        <span dir="ltr"><?= websiteEscape($footerWhatsApp) ?></span>
                    </a>
                </li>
                <li>
                    <a
                        href="mailto:<?= websiteEscape($site['email']) ?>"
                        aria-label="<?= websiteEscape($footerContactText['email_label']) ?>"
                    >
                        <svg aria-hidden="true" viewBox="0 0 24 24">
                            <path d="M3.5 5.5h17v13h-17Z"></path>
                            <path d="m4.5 6.5 7.5 6 7.5-6"></path>
                        </svg>
                        <span dir="ltr"><?= websiteEscape($site['email']) ?></span>
                    </a>
                </li>
                <li>
                    <svg aria-hidden="true" viewBox="0 0 24 24">
                        <path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"></path>
                        <circle cx="12" cy="10" r="2.5"></circle>
                    </svg>
                    <span><?= websiteEscape($site['location']) ?></span>
                </li>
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
