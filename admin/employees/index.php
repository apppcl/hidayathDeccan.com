<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout/admin.layout.php';
require_once __DIR__ . '/../includes/employees.service.php';
require_once __DIR__ . '/../includes/employees.qr.service.php';

adminSendShellSecurityHeaders();

$administrator = adminRequirePermission(
    $adminDatabase,
    'employees.view'
);
$shell = adminCreateShellContext($adminDatabase, $administrator);
$employeeText = adminEmployeesTranslations($shell['language']);
$qrText = adminEmployeeQrTranslations($shell['language']);
$qrUnavailableText = $shell['language'] === 'ar'
    ? [
        'title' => 'رمز QR غير متاح',
        'description' => 'يجب أن يكون للموظف ملف عام منشور ونشط قبل إنشاء رمز QR.',
    ]
    : [
        'title' => 'QR not available',
        'description' => 'This employee must have an active published public profile before a QR code can be generated.',
    ];
$canManageEmployees = adminHasPermission($adminDatabase, 'employees.manage');
$canViewQr = adminHasPermission($adminDatabase, 'employee_qr.view');
$canManageQr = adminHasPermission($adminDatabase, 'employee_qr.manage');
$canDownloadQr = adminHasPermission($adminDatabase, 'employee_qr.download');
$employeeReturnTo = adminSafeInternalPath(
    is_string($_SERVER['REQUEST_URI'] ?? null) ? $_SERVER['REQUEST_URI'] : null,
    '/admin/employees/?lang=' . rawurlencode($shell['language'])
);
$employeeView = null;
$loadError = false;

try {
    $employeeView = adminEmployeesBuildViewModel(
        $adminDatabase,
        $shell['language'],
        $_GET
    );
} catch (Throwable $exception) {
    error_log('Admin employee directory load failed: ' . $exception->getMessage());
    $loadError = true;
}

$page = [
    'title' => $employeeText['employees'],
    'active_route' => 'employees',
    'breadcrumbs' => [
        [
            'label' => $shell['text']['dashboard'],
            'url' => '/admin/dashboard/',
        ],
        [
            'label' => $employeeText['employees'],
            'url' => '/admin/employees/',
        ],
    ],
];

adminRenderPageStart($adminDatabase, $shell, $page);
?>
<header class="employee-page-header">
    <div>
        <p class="employee-page-header__eyebrow"><?= adminEscape($employeeText['employee_directory']) ?></p>
        <h2><?= adminEscape($employeeText['employees']) ?></h2>
        <p><?= adminEscape($employeeText['directory_description']) ?></p>
    </div>
    <div class="employee-page-header__actions">
        <?php if ($employeeView !== null): ?>
            <span class="employee-total-count"><?= adminEscape(sprintf($employeeText['employee_count'], $employeeView['total'])) ?></span>
        <?php endif; ?>
        <?php if ($canManageEmployees): ?>
            <a class="admin-button admin-button--primary" href="/admin/employees/create.php?lang=<?= adminEscape($shell['language']) ?>">
                <span><?= adminEscape($employeeText['add_employee']) ?></span>
            </a>
        <?php endif; ?>
    </div>
</header>

<?php if ($loadError): ?>
    <?php
    adminRenderEmptyState([
        'title' => $employeeText['management_unavailable'],
        'description' => $employeeText['management_unavailable_description'],
        'icon' => 'employees',
    ]);
    ?>
<?php elseif ($employeeView !== null): ?>
    <section class="employee-filter-panel" aria-labelledby="employee-filter-heading">
        <h3 id="employee-filter-heading" class="visually-hidden"><?= adminEscape($employeeText['filters']) ?></h3>
        <form class="employee-filter-form" method="get" action="/admin/employees/" role="search">
            <input type="hidden" name="lang" value="<?= adminEscape($shell['language']) ?>">

            <div class="employee-filter-field employee-filter-field--search">
                <label for="employee-search"><?= adminEscape($employeeText['search_employees']) ?></label>
                <div class="employee-search-input">
                    <?= adminIcon('search') ?>
                    <input id="employee-search" name="search" type="search" value="<?= adminEscape($employeeView['filters']['search']) ?>" placeholder="<?= adminEscape($employeeText['search_placeholder']) ?>" autocomplete="off" maxlength="190">
                </div>
            </div>

            <div class="employee-filter-field">
                <label for="employee-department"><?= adminEscape($employeeText['department']) ?></label>
                <select id="employee-department" name="department_id">
                    <option value=""><?= adminEscape($employeeText['all']) ?></option>
                    <?php foreach ($employeeView['departments'] as $department): ?>
                        <?php $departmentName = adminEmployeeLocalizedValue($department, 'name', $shell['language']); ?>
                        <option value="<?= adminEscape((string)$department['id']) ?>" <?= (int)$employeeView['filters']['department_id'] === (int)$department['id'] ? 'selected' : '' ?>><?= adminEscape($departmentName) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="employee-filter-field">
                <label for="employee-designation"><?= adminEscape($employeeText['designation']) ?></label>
                <select id="employee-designation" name="designation_id">
                    <option value=""><?= adminEscape($employeeText['all']) ?></option>
                    <?php foreach ($employeeView['designations'] as $designation): ?>
                        <?php $designationName = adminEmployeeLocalizedValue($designation, 'name', $shell['language']); ?>
                        <option value="<?= adminEscape((string)$designation['id']) ?>" <?= (int)$employeeView['filters']['designation_id'] === (int)$designation['id'] ? 'selected' : '' ?>><?= adminEscape($designationName) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="employee-filter-field">
                <label for="employee-status"><?= adminEscape($employeeText['status']) ?></label>
                <select id="employee-status" name="status">
                    <option value=""><?= adminEscape($employeeText['all']) ?></option>
                    <?php foreach ($employeeView['statuses'] as $status): ?>
                        <option value="<?= adminEscape($status) ?>" <?= $employeeView['filters']['status'] === $status ? 'selected' : '' ?>><?= adminEscape(adminEmployeeStatusLabel($status, $employeeText)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="employee-filter-field">
                <label for="employee-public"><?= adminEscape($employeeText['public']) ?></label>
                <select id="employee-public" name="is_public">
                    <option value=""><?= adminEscape($employeeText['all']) ?></option>
                    <option value="1" <?= $employeeView['filters']['is_public'] === 1 ? 'selected' : '' ?>><?= adminEscape($employeeText['public_profile']) ?></option>
                    <option value="0" <?= $employeeView['filters']['is_public'] === 0 ? 'selected' : '' ?>><?= adminEscape($employeeText['not_public']) ?></option>
                </select>
            </div>

            <div class="employee-filter-field">
                <label for="employee-homepage"><?= adminEscape($employeeText['homepage']) ?></label>
                <select id="employee-homepage" name="show_on_homepage">
                    <option value=""><?= adminEscape($employeeText['all']) ?></option>
                    <option value="1" <?= $employeeView['filters']['show_on_homepage'] === 1 ? 'selected' : '' ?>><?= adminEscape($employeeText['on_homepage']) ?></option>
                    <option value="0" <?= $employeeView['filters']['show_on_homepage'] === 0 ? 'selected' : '' ?>><?= adminEscape($employeeText['not_on_homepage']) ?></option>
                </select>
            </div>

            <div class="employee-filter-field">
                <label for="employee-qr-status"><?= adminEscape($employeeText['qr_status']) ?></label>
                <select id="employee-qr-status" name="qr_status">
                    <option value=""><?= adminEscape($employeeText['all']) ?></option>
                    <?php foreach ($employeeView['qr_statuses'] as $qrStatus): ?>
                        <option value="<?= adminEscape($qrStatus) ?>" <?= $employeeView['filters']['qr_status'] === $qrStatus ? 'selected' : '' ?>><?= adminEscape(adminEmployeeQrLabel($qrStatus === 'NONE' ? null : $qrStatus, $employeeText)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="employee-filter-field">
                <label for="employee-sort"><?= adminEscape($employeeText['sort_by']) ?></label>
                <select id="employee-sort" name="sort">
                    <?php foreach ($employeeView['sort_options'] as $sort): ?>
                        <?php $sortLabel = $employeeText['sort_' . $sort] ?? $sort; ?>
                        <option value="<?= adminEscape($sort) ?>" <?= $employeeView['sort'] === $sort ? 'selected' : '' ?>><?= adminEscape($sortLabel) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="employee-filter-field">
                <label for="employee-direction"><?= adminEscape($employeeText['direction']) ?></label>
                <select id="employee-direction" name="direction">
                    <option value="asc" <?= $employeeView['direction'] === 'asc' ? 'selected' : '' ?>><?= adminEscape($employeeText['ascending']) ?></option>
                    <option value="desc" <?= $employeeView['direction'] === 'desc' ? 'selected' : '' ?>><?= adminEscape($employeeText['descending']) ?></option>
                </select>
            </div>

            <div class="employee-filter-field">
                <label for="employee-page-size"><?= adminEscape($employeeText['page_size']) ?></label>
                <select id="employee-page-size" name="per_page">
                    <?php foreach ($employeeView['per_page_options'] as $pageSize): ?>
                        <option value="<?= adminEscape((string)$pageSize) ?>" <?= $employeeView['per_page'] === $pageSize ? 'selected' : '' ?>><?= adminEscape((string)$pageSize) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="employee-filter-actions">
                <button class="admin-button admin-button--primary" type="submit">
                    <?= adminIcon('search') ?>
                    <span><?= adminEscape($employeeText['apply_filters']) ?></span>
                </button>
                <a class="admin-button admin-button--ghost" href="<?= adminEscape($employeeView['reset_url']) ?>"><?= adminEscape($employeeText['reset']) ?></a>
            </div>
        </form>
    </section>

    <?php if ($employeeView['employees'] === []): ?>
        <?php
        adminRenderEmptyState([
            'title' => $employeeView['has_filters']
                ? $employeeText['no_matching_employees']
                : $employeeText['no_employees_found'],
            'description' => $employeeView['has_filters']
                ? $employeeText['try_adjusting_filters']
                : $employeeText['no_employees_description'],
            'icon' => 'employees',
            'action' => $employeeView['has_filters']
                ? [
                    'label' => $employeeText['reset'],
                    'href' => $employeeView['reset_url'],
                    'variant' => 'secondary',
                ]
                : null,
        ]);
        ?>
    <?php else: ?>
        <section class="employee-directory-card" aria-labelledby="employee-results-heading">
            <h3 id="employee-results-heading" class="visually-hidden"><?= adminEscape($employeeText['employee_directory']) ?></h3>
            <div class="employee-table-wrap">
                <table class="employee-directory-table">
                    <caption class="visually-hidden"><?= adminEscape($employeeText['table_caption']) ?></caption>
                    <thead>
                        <tr>
                            <th scope="col"><?= adminEscape($employeeText['employee']) ?></th>
                            <th scope="col"><?= adminEscape($employeeText['code']) ?></th>
                            <th scope="col"><?= adminEscape($employeeText['department']) ?></th>
                            <th scope="col"><?= adminEscape($employeeText['designation']) ?></th>
                            <th scope="col"><?= adminEscape($employeeText['contact']) ?></th>
                            <th scope="col"><?= adminEscape($employeeText['status']) ?></th>
                            <th scope="col"><?= adminEscape($employeeText['visibility']) ?></th>
                            <th scope="col"><?= adminEscape($employeeText['qr']) ?></th>
                            <th scope="col"><?= adminEscape($employeeText['engagement']) ?></th>
                            <th scope="col"><?= adminEscape($employeeText['updated']) ?></th>
                            <th scope="col"><?= adminEscape($employeeText['actions']) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employeeView['employees'] as $employee): ?>
                            <?php
                            $employeeName = adminEmployeeLocalizedValue($employee, 'display_name', $shell['language']);
                            $englishName = trim((string)($employee['display_name_en'] ?? ''));
                            $arabicName = trim((string)($employee['display_name_ar'] ?? ''));
                            $departmentName = adminEmployeeLocalizedValue($employee, 'department_name', $shell['language']);
                            $designationName = adminEmployeeLocalizedValue($employee, 'designation_name', $shell['language']);
                            $photoUrl = adminEmployeeSafePhotoUrl($employee);
                            $profileUrl = adminEmployeePublicProfileUrl($employee['public_slug'] ?? null, $shell['language']);
                            $profileIsAvailable =
                                $profileUrl !== null &&
                                (int)$employee['is_public'] === 1 &&
                                $employee['status'] === 'ACTIVE' &&
                                $employee['published_at'] !== null;
                            $qrStatus = is_string($employee['qr_status'] ?? null)
                                ? $employee['qr_status']
                                : null;
                            $hasCurrentQr = in_array($qrStatus, ['ACTIVE', 'INACTIVE'], true);
                            $qrEligible = hsd_employee_qr_is_eligible($employee);
                            $qrFilesReady = $hasCurrentQr && adminEmployeeQrFilesReady((int)$employee['id']);
                            $tokenBasedQr = $hasCurrentQr && adminEmployeeQrIsTokenBased((int)$employee['id']);
                            $qrDisplayStatus = $hasCurrentQr && !$qrFilesReady ? 'ERROR' : $qrStatus;
                            $qrMenuTemplateId = 'employee-qr-actions-' . (int)$employee['id'];
                            $updatedDisplay = adminEmployeeFormatDate(
                                $employee['updated_at'],
                                $employeeText['not_available']
                            );
                            $updatedParts = explode(' ', $updatedDisplay, 2);
                            ?>
                            <tr>
                                <td data-label="<?= adminEscape($employeeText['employee']) ?>">
                                    <div class="employee-identity">
                                        <?php if ($photoUrl !== null): ?>
                                            <img class="employee-avatar" src="<?= adminEscape($photoUrl) ?>" alt="<?= adminEscape(sprintf($employeeText['employee_photo_alt'], $employeeName)) ?>" loading="lazy" decoding="async">
                                        <?php else: ?>
                                            <span class="employee-avatar employee-avatar--initials" role="img" aria-label="<?= adminEscape(sprintf($employeeText['employee_photo_alt'], $employeeName)) ?>"><?= adminEscape(adminEmployeeInitials($employeeName)) ?></span>
                                        <?php endif; ?>
                                        <span class="employee-identity__names">
                                            <strong dir="auto"><?= adminEscape($englishName !== '' ? $englishName : $employeeName) ?></strong>
                                            <?php if ($arabicName !== '' && $arabicName !== $englishName): ?>
                                                <small dir="auto"><?= adminEscape($arabicName) ?></small>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                </td>
                                <td data-label="<?= adminEscape($employeeText['code']) ?>"><code class="employee-code"><?= adminEscape((string)$employee['employee_code']) ?></code></td>
                                <td data-label="<?= adminEscape($employeeText['department']) ?>"><?= adminEscape($departmentName !== '' ? $departmentName : $employeeText['not_available']) ?></td>
                                <td data-label="<?= adminEscape($employeeText['designation']) ?>"><?= adminEscape($designationName !== '' ? $designationName : $employeeText['not_available']) ?></td>
                                <td data-label="<?= adminEscape($employeeText['contact']) ?>">
                                    <span class="employee-contact">
                                        <?php if (trim((string)$employee['work_email']) !== ''): ?><span dir="ltr"><?= adminEscape((string)$employee['work_email']) ?></span><?php endif; ?>
                                        <?php if (trim((string)$employee['mobile']) !== ''): ?><small dir="ltr"><?= adminEscape((string)$employee['mobile']) ?></small><?php endif; ?>
                                        <?php if (trim((string)$employee['work_email']) === '' && trim((string)$employee['mobile']) === ''): ?><span><?= adminEscape($employeeText['not_available']) ?></span><?php endif; ?>
                                    </span>
                                </td>
                                <td data-label="<?= adminEscape($employeeText['status']) ?>"><?php adminRenderBadge(adminEmployeeStatusLabel((string)$employee['status'], $employeeText), adminEmployeeStatusVariant((string)$employee['status'])); ?></td>
                                <td data-label="<?= adminEscape($employeeText['visibility']) ?>">
                                    <span class="employee-badge-stack">
                                        <?php adminRenderBadge((int)$employee['is_public'] === 1 ? $employeeText['public_profile'] : $employeeText['not_public'], (int)$employee['is_public'] === 1 ? 'green' : 'neutral'); ?>
                                        <?php adminRenderBadge((int)$employee['show_on_homepage'] === 1 ? $employeeText['on_homepage'] : $employeeText['not_on_homepage'], (int)$employee['show_on_homepage'] === 1 ? 'navy' : 'neutral'); ?>
                                    </span>
                                </td>
                                <td data-label="<?= adminEscape($employeeText['qr']) ?>">
                                    <span class="employee-metric-stack">
                                        <?php
                                        $qrLabel = $qrDisplayStatus === 'ERROR'
                                            ? $qrText['qr_error']
                                            : adminEmployeeQrLabel($qrStatus, $employeeText);
                                        adminRenderBadge(
                                            $qrLabel,
                                            $qrDisplayStatus === 'ERROR' ? 'warning' : adminEmployeeQrVariant($qrStatus)
                                        );
                                        ?>
                                        <?php if ($hasCurrentQr): ?>
                                            <small class="employee-qr-kind"><?= adminEscape($tokenBasedQr ? $qrText['token_based'] : $qrText['legacy']) ?></small>
                                            <small><?= adminEscape($tokenBasedQr ? $employeeText['qr_scans'] : $qrText['legacy_metrics']) ?>: <?= adminEscape((string)(int)$employee['qr_scan_count']) ?></small>
                                        <?php endif; ?>
                                    </span>
                                </td>
                                <td data-label="<?= adminEscape($employeeText['engagement']) ?>">
                                    <span class="employee-metric-stack">
                                        <small><?= adminEscape($employeeText['profile_views']) ?>: <strong><?= adminEscape((string)(int)$employee['profile_view_count']) ?></strong></small>
                                        <small><?= adminEscape($employeeText['vcard_downloads']) ?>: <strong><?= adminEscape((string)(int)$employee['vcard_download_count']) ?></strong></small>
                                    </span>
                                </td>
                                <td data-label="<?= adminEscape($employeeText['updated']) ?>">
                                    <time class="employee-updated" datetime="<?= adminEscape((string)$employee['updated_at']) ?>">
                                        <span><?= adminEscape($updatedParts[0]) ?></span>
                                        <?php if (isset($updatedParts[1])): ?><small><?= adminEscape($updatedParts[1]) ?></small><?php endif; ?>
                                    </time>
                                </td>
                                <td data-label="<?= adminEscape($employeeText['actions']) ?>">
                                    <span class="employee-row-actions">
                                    <?php if ($canManageEmployees): ?>
                                        <a class="employee-profile-action" href="/admin/employees/edit.php?id=<?= (int)$employee['id'] ?>&amp;lang=<?= adminEscape($shell['language']) ?>">
                                            <span><?= adminEscape($employeeText['edit_employee']) ?></span>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($profileIsAvailable): ?>
                                        <a class="employee-profile-action" href="<?= adminEscape($profileUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= adminEscape(sprintf($employeeText['open_public_profile'], $employeeName)) ?>">
                                            <?= adminIcon('external') ?>
                                            <span><?= adminEscape($employeeText['public_profile']) ?></span>
                                        </a>
                                    <?php endif; ?>
                                    <button
                                        type="button"
                                        class="employee-profile-action employee-qr-menu-trigger"
                                        data-qr-menu-trigger
                                        data-employee-id="<?= (int)$employee['id'] ?>"
                                        data-qr-template="<?= adminEscape($qrMenuTemplateId) ?>"
                                        aria-haspopup="menu"
                                        aria-expanded="false"
                                        aria-controls="admin-qr-action-menu"
                                    ><?= adminEscape($qrText['qr_actions']) ?></button>
                                    <template id="<?= adminEscape($qrMenuTemplateId) ?>">
                                        <?php if (!$qrEligible): ?>
                                            <div class="employee-qr-menu-note" role="note">
                                                <strong><?= adminEscape($qrUnavailableText['title']) ?></strong>
                                                <p><?= adminEscape($qrUnavailableText['description']) ?></p>
                                            </div>
                                            <?php if ($canManageEmployees): ?>
                                                <a href="/admin/employees/edit.php?id=<?= (int)$employee['id'] ?>&amp;lang=<?= adminEscape($shell['language']) ?>"><?= adminEscape($employeeText['edit_employee']) ?></a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                                <?php if ($hasCurrentQr && $canViewQr): ?>
                                                    <a href="/admin/employees/qr.php?id=<?= (int)$employee['id'] ?>&amp;lang=<?= adminEscape($shell['language']) ?>"><?= adminEscape($qrText['preview_qr']) ?></a>
                                                    <?php if ($qrFilesReady): ?><a href="/admin/employees/qr.php?id=<?= (int)$employee['id'] ?>&amp;print=1&amp;lang=<?= adminEscape($shell['language']) ?>"><?= adminEscape($qrText['print_qr']) ?></a><?php endif; ?>
                                                <?php endif; ?>
                                                <?php if ($hasCurrentQr && $qrFilesReady && $canDownloadQr): ?>
                                                    <a href="/admin/employees/qr-file.php?id=<?= (int)$employee['id'] ?>&amp;format=png&amp;download=1"><?= adminEscape($qrText['download_png']) ?></a>
                                                    <a href="/admin/employees/qr-file.php?id=<?= (int)$employee['id'] ?>&amp;format=svg&amp;download=1"><?= adminEscape($qrText['download_svg']) ?></a>
                                                <?php endif; ?>
                                                <?php if ($canManageQr && !$hasCurrentQr && $qrEligible): ?>
                                                    <?php adminRenderEmployeeDirectoryQrForm($employee, 'GENERATE', $qrText['generate_qr'], $employeeReturnTo, $shell['language']); ?>
                                                <?php elseif ($canManageQr && $hasCurrentQr): ?>
                                                    <?php if ($qrEligible): ?><?php adminRenderEmployeeDirectoryQrForm($employee, 'REGENERATE', $qrText['regenerate_qr'], $employeeReturnTo, $shell['language']); ?><?php endif; ?>
                                                    <?php if ($qrStatus === 'ACTIVE'): ?>
                                                        <?php adminRenderEmployeeDirectoryQrForm($employee, 'DISABLE', $qrText['disable_qr'], $employeeReturnTo, $shell['language']); ?>
                                                    <?php elseif ($qrStatus === 'INACTIVE' && $qrEligible): ?>
                                                        <?php adminRenderEmployeeDirectoryQrForm($employee, 'ENABLE', $qrText['enable_qr'], $employeeReturnTo, $shell['language']); ?>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                        <?php endif; ?>
                                    </template>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <?php
        adminRenderPagination([
            'current' => $employeeView['page'],
            'total' => $employeeView['total_pages'],
            'base_url' => $employeeView['pagination_base_url'],
            'language' => $shell['language'],
            'label' => $employeeText['pagination'],
            'previous_label' => $employeeText['previous'],
            'next_label' => $employeeText['next'],
            'summary' => sprintf(
                $employeeText['showing_range'],
                $employeeView['from'],
                $employeeView['to'],
                $employeeView['total']
            ),
        ]);
        ?>
    <?php endif; ?>
<?php endif; ?>
<?php adminRenderPageEnd($shell); ?>

<?php
function adminRenderEmployeeDirectoryQrForm(
    array $employee,
    string $action,
    string $label,
    string $returnTo,
    string $language
): void {
    ?>
    <form method="post" action="/admin/employees/qr.php?lang=<?= adminEscape($language) ?>">
        <?= adminCsrfField() ?>
        <input type="hidden" name="id" value="<?= (int)$employee['id'] ?>">
        <input type="hidden" name="action" value="<?= adminEscape($action) ?>">
        <input type="hidden" name="return_to" value="<?= adminEscape($returnTo) ?>">
        <button type="submit"><?= adminEscape($label) ?></button>
    </form>
    <?php
}
