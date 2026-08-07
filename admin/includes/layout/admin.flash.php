<?php

declare(strict_types=1);

function adminRenderFlash(array $text): void
{
    $flash = adminFlashPull();

    if ($flash === null) {
        return;
    }

    $type = is_string($flash['type'] ?? null) ? $flash['type'] : 'notice';
    $type = in_array($type, ['success', 'error', 'notice'], true)
        ? $type
        : 'notice';
    $message = is_string($flash['message'] ?? null)
        ? $flash['message']
        : '';

    if ($message === '') {
        return;
    }
    ?>
    <div class="shell-alert shell-alert--<?= adminEscape($type) ?>" role="status">
        <?= adminIcon($type === 'success' ? 'check' : 'shield') ?>
        <div>
            <strong><?= adminEscape($text['notification']) ?></strong>
            <p><?= adminEscape($message) ?></p>
        </div>
    </div>
    <?php
}
