ALTER TABLE website_employees
    ADD COLUMN IF NOT EXISTS show_on_homepage
        TINYINT(1) NOT NULL DEFAULT 0
        AFTER is_public,
    ADD COLUMN IF NOT EXISTS homepage_display_order
        INT NOT NULL DEFAULT 0
        AFTER show_on_homepage;

CREATE INDEX IF NOT EXISTS
    idx_website_employees_homepage
    ON website_employees (
        show_on_homepage,
        status,
        is_public,
        homepage_display_order
    );

UPDATE website_employees
SET
    show_on_homepage = 1,
    homepage_display_order = CASE id
        WHEN 1 THEN 1
        WHEN 2 THEN 2
        WHEN 4 THEN 3
        WHEN 5 THEN 4
        ELSE homepage_display_order
    END
WHERE id IN (1, 2, 4, 5);