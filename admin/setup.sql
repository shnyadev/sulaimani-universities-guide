-- =====================================================================
-- ADMIN PANEL SETUP  (run ONCE in phpMyAdmin -> uni_info_db -> SQL tab)
-- =====================================================================

-- 1) Columns the website code already uses but that are missing from
--    uni_info_db.sql. "IF NOT EXISTS" means: if you already have them,
--    nothing happens, so it is safe to run.
--    (university.php uses latitude/longitude for the map,
--     major.php uses majors.description)

ALTER TABLE `universities`
    ADD COLUMN IF NOT EXISTS `latitude`  DECIMAL(10,7) NULL DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `longitude` DECIMAL(10,7) NULL DEFAULT NULL;

ALTER TABLE `majors`
    ADD COLUMN IF NOT EXISTS `description` TEXT NULL;


-- 2) Make YOUR account an admin.
--    First create a normal account on the website (signup.php),
--    then replace the email below with yours and run this line:

UPDATE `users` SET `role` = 'admin' WHERE `email` = 'your-email@example.com';


-- 3) (optional) a few starter news categories
INSERT IGNORE INTO `categories` (`name`) VALUES
    ('Admissions'),
    ('Events'),
    ('Scholarships'),
    ('Announcements');
