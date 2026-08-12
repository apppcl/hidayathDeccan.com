<?php

declare(strict_types=1);

function adminHomeTeamRepositorySection(
    PDO $pdo,
    bool $forUpdate = false
): ?array {
    $sql = <<<'SQL'
        SELECT
            section.id,
            section.page_id,
            section.section_key,
            section.section_type,
            section.display_order,
            section.is_enabled,
            section.status,
            section.settings_json,
            section.published_at,
            section.updated_at,
            page.status AS page_status
        FROM website_page_sections section
        INNER JOIN website_pages page
            ON page.id = section.page_id
        WHERE page.page_key = 'home'
          AND section.section_key = 'team'
          AND section.section_type = 'TEAM_SHOWCASE'
        LIMIT 1
        SQL;

    if ($forUpdate) {
        $sql .= ' FOR UPDATE';
    }

    $statement = $pdo->prepare($sql);
    $statement->execute();
    $section = $statement->fetch();

    return is_array($section) ? $section : null;
}

function adminHomeTeamRepositoryTranslations(
    PDO $pdo,
    int $sectionId
): array {
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            language_code,
            kicker,
            heading,
            subheading,
            updated_at
        FROM website_page_section_translations
        WHERE section_id = ?
          AND language_code IN ('en', 'ar')
        SQL
    );
    $statement->execute([$sectionId]);

    $translations = [];
    foreach ($statement->fetchAll() as $translation) {
        $translations[(string)$translation['language_code']] = $translation;
    }

    return $translations;
}

function adminHomeTeamRepositoryEligibleEmployees(PDO $pdo): array
{
    $statement = $pdo->prepare(
        <<<'SQL'
        SELECT
            employee.id,
            employee.employee_code,
            employee.public_slug,
            employee.display_name_en,
            employee.display_name_ar,
            employee.photo_path,
            employee.homepage_display_order,
            employee.display_order,
            employee.is_public,
            employee.status,
            employee.published_at,
            employee.updated_at,
            department.name_en AS department_name_en,
            department.name_ar AS department_name_ar,
            designation.name_en AS designation_name_en,
            designation.name_ar AS designation_name_ar
        FROM website_employees employee
        LEFT JOIN website_employee_departments department
            ON department.id = employee.department_id
        LEFT JOIN website_employee_designations designation
            ON designation.id = employee.designation_id
        WHERE employee.status = 'ACTIVE'
          AND employee.is_public = 1
          AND employee.published_at IS NOT NULL
          AND employee.show_on_homepage = 1
          AND employee.public_slug <> ''
        ORDER BY
            employee.homepage_display_order ASC,
            employee.display_order ASC,
            employee.display_name_en ASC,
            employee.id ASC
        SQL
    );
    $statement->execute();

    return $statement->fetchAll();
}

function adminHomeTeamRepositoryUpdateTranslation(
    PDO $pdo,
    int $sectionId,
    string $languageCode,
    array $translation
): void {
    if (!in_array($languageCode, ['en', 'ar'], true)) {
        throw new InvalidArgumentException('Invalid Team translation language.');
    }

    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_page_section_translations
        SET
            kicker = ?,
            heading = ?,
            subheading = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE section_id = ?
          AND language_code = ?
        SQL
    );
    $statement->execute([
        $translation['kicker'],
        $translation['heading'],
        $translation['description'],
        $sectionId,
        $languageCode,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException('Unexpected Team translation update count.');
    }
}

function adminHomeTeamRepositoryUpdateSection(
    PDO $pdo,
    int $sectionId,
    array $section,
    int $administratorId
): void {
    $statement = $pdo->prepare(
        <<<'SQL'
        UPDATE website_page_sections
        SET
            is_enabled = ?,
            status = ?,
            settings_json = ?,
            published_at = CASE
                WHEN ? = 'PUBLISHED'
                    THEN COALESCE(published_at, CURRENT_TIMESTAMP)
                ELSE published_at
            END,
            updated_by = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
          AND section_key = 'team'
          AND section_type = 'TEAM_SHOWCASE'
        SQL
    );
    $statement->execute([
        $section['is_enabled'],
        $section['status'],
        $section['settings_json'],
        $section['status'],
        $administratorId,
        $sectionId,
    ]);

    if ($statement->rowCount() > 1) {
        throw new RuntimeException('Unexpected Team section update count.');
    }
}
