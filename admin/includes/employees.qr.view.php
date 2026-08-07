<?php

declare(strict_types=1);

function adminRenderEmployeeQr(array $view): void
{
    $text = $view['text'];
    $model = $view['model'];
    $employee = $model['employee'];
    $qr = $model['qr'];
    $employeeId = (int)$employee['id'];
    $language = $view['language'];
    $returnTo = '/admin/employees/qr.php?id=' . $employeeId . '&lang=' . rawurlencode($language);
    $status = is_array($qr) ? (string)$qr['status'] : '';
    $statusLabel = $status === 'ACTIVE'
        ? $text['qr_active']
        : ($status === 'INACTIVE' ? $text['qr_disabled'] : $text['no_qr']);
    if ($qr !== null && !$model['files_ready']) {
        $statusLabel = $text['qr_error'];
    }
    ?>
    <section class="employee-qr-page" aria-labelledby="employee-qr-heading">
        <div class="employee-qr-page__heading">
            <div>
                <p class="employee-page-header__eyebrow"><?= adminEscape($text['employee']) ?></p>
                <h2 id="employee-qr-heading" dir="auto"><?= adminEscape($model['name']) ?></h2>
                <p><?= adminEscape($text['intro']) ?></p>
            </div>
            <a class="admin-button admin-button--ghost admin-print-hidden" href="/admin/employees/?lang=<?= adminEscape($language) ?>"><?= adminEscape($text['back']) ?></a>
        </div>

        <div class="employee-qr-layout">
            <article class="employee-qr-card">
                <header class="employee-qr-card__brand">
                    <img src="/assets/images/branding/hdc-logo.png" alt="Hidayath Deccan" width="158" height="52">
                    <strong><?= adminEscape($text['company_name']) ?></strong>
                </header>

                <div class="employee-qr-card__body">
                    <?php if ($qr !== null && $model['files_ready']): ?>
                        <img class="employee-qr-card__image" src="/admin/employees/qr-file.php?id=<?= $employeeId ?>&amp;format=png" alt="<?= adminEscape($text['preview_qr']) ?>" width="320" height="320">
                    <?php else: ?>
                        <div class="employee-qr-card__placeholder"><?= adminEscape($statusLabel) ?></div>
                    <?php endif; ?>

                    <div class="employee-qr-card__identity">
                        <h3 dir="auto"><?= adminEscape($model['name']) ?></h3>
                        <p dir="auto"><?= adminEscape($model['designation'] !== '' ? $model['designation'] : $text['not_available']) ?></p>
                        <code><?= adminEscape((string)$employee['employee_code']) ?></code>
                    </div>
                </div>

                <?php if ($model['profile_url'] !== ''): ?>
                    <p class="employee-qr-card__url" dir="ltr"><?= adminEscape($model['profile_url']) ?></p>
                <?php endif; ?>
            </article>

            <aside class="employee-qr-panel">
                <div class="employee-qr-panel__status">
                    <?php adminRenderBadge($statusLabel, $status === 'ACTIVE' && $model['files_ready'] ? 'green' : ($qr !== null && !$model['files_ready'] ? 'warning' : 'neutral')); ?>
                    <?php if ($qr !== null): ?>
                        <span class="employee-qr-kind"><?= adminEscape($model['token_based'] ? $text['token_based'] : $text['legacy']) ?></span>
                    <?php endif; ?>
                </div>

                <dl class="employee-qr-facts">
                    <div><dt><?= adminEscape($text['employee_code']) ?></dt><dd><?= adminEscape((string)$employee['employee_code']) ?></dd></div>
                    <div><dt><?= adminEscape($text['designation']) ?></dt><dd dir="auto"><?= adminEscape($model['designation'] !== '' ? $model['designation'] : $text['not_available']) ?></dd></div>
                    <div><dt><?= adminEscape($text['status']) ?></dt><dd><?= adminEscape($statusLabel) ?></dd></div>
                    <?php if ($qr !== null): ?>
                        <div><dt><?= adminEscape($model['token_based'] ? $text['scans'] : $text['legacy_metrics']) ?></dt><dd><?= (int)$qr['scan_count'] ?></dd></div>
                        <div><dt><?= adminEscape($text['last_scanned']) ?></dt><dd><?= adminEscape(adminEmployeeFormatDate($qr['last_scanned_at'], $text['not_available'])) ?></dd></div>
                        <div><dt><?= adminEscape($text['generated']) ?></dt><dd><?= adminEscape(adminEmployeeFormatDate($qr['generated_at'], $text['not_available'])) ?></dd></div>
                    <?php endif; ?>
                </dl>

                <?php if ($model['profile_url'] !== ''): ?>
                    <div class="employee-qr-profile-url">
                        <span><?= adminEscape($text['profile_url']) ?></span>
                        <a href="<?= adminEscape($model['profile_url']) ?>" target="_blank" rel="noopener noreferrer" dir="ltr"><?= adminEscape($model['profile_url']) ?></a>
                    </div>
                <?php endif; ?>

                <div class="employee-qr-controls admin-print-hidden">
                    <?php if ($qr !== null && $model['files_ready']): ?>
                        <?php if ($view['can_download']): ?>
                            <a class="admin-button admin-button--secondary" href="/admin/employees/qr-file.php?id=<?= $employeeId ?>&amp;format=png&amp;download=1"><?= adminEscape($text['download_png']) ?></a>
                            <a class="admin-button admin-button--secondary" href="/admin/employees/qr-file.php?id=<?= $employeeId ?>&amp;format=svg&amp;download=1"><?= adminEscape($text['download_svg']) ?></a>
                        <?php endif; ?>
                        <button class="admin-button admin-button--ghost" type="button" data-admin-print><?= adminEscape($text['print_qr']) ?></button>
                    <?php endif; ?>

                    <?php if ($view['can_manage']): ?>
                        <?php if ($qr === null && $model['eligible']): ?>
                            <?php adminRenderEmployeeQrActionForm($employeeId, 'GENERATE', $text['generate_qr'], $returnTo, $language); ?>
                        <?php elseif ($qr !== null): ?>
                            <?php if ($model['eligible']): ?>
                                <?php adminRenderEmployeeQrActionForm($employeeId, 'REGENERATE', $text['regenerate_qr'], $returnTo, $language); ?>
                            <?php endif; ?>
                            <?php if ($status === 'ACTIVE'): ?>
                                <?php adminRenderEmployeeQrActionForm($employeeId, 'DISABLE', $text['disable_qr'], $returnTo, $language); ?>
                            <?php elseif ($status === 'INACTIVE' && $model['eligible']): ?>
                                <?php adminRenderEmployeeQrActionForm($employeeId, 'ENABLE', $text['enable_qr'], $returnTo, $language); ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <?php if ($qr !== null && !$model['files_ready']): ?>
                    <p class="employee-qr-warning"><?= adminEscape($text['files_unavailable']) ?></p>
                <?php endif; ?>
            </aside>
        </div>
    </section>
    <?php
}

function adminRenderEmployeeQrActionForm(
    int $employeeId,
    string $action,
    string $label,
    string $returnTo,
    string $language
): void {
    ?>
    <form method="post" action="/admin/employees/qr.php?lang=<?= adminEscape($language) ?>" class="employee-qr-action-form">
        <?= adminCsrfField() ?>
        <input type="hidden" name="id" value="<?= $employeeId ?>">
        <input type="hidden" name="action" value="<?= adminEscape($action) ?>">
        <input type="hidden" name="return_to" value="<?= adminEscape($returnTo) ?>">
        <button class="admin-button <?= $action === 'DISABLE' ? 'admin-button--danger' : 'admin-button--primary' ?>" type="submit"><?= adminEscape($label) ?></button>
    </form>
    <?php
}
