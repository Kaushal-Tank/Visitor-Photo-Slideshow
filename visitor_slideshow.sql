-- Visitor Photo Slideshow database
-- Import via phpMyAdmin (Import tab) or run in the SQL tab.

CREATE DATABASE IF NOT EXISTS `visitor_slideshow`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `visitor_slideshow`;

-- ---------------------------------------------------------
-- visitors: one row per unique visitor name
-- ---------------------------------------------------------
-- The utf8mb4_unicode_ci collation is case-insensitive, so
-- "John", "john" and "JOHN" are treated as the same name and
-- the UNIQUE index blocks duplicates. The application should
-- TRIM() the name (and collapse inner spaces) before saving.
CREATE TABLE IF NOT EXISTS `visitors` (
  `visitor_id`   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `visitor_name` VARCHAR(100)
                 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`visitor_id`),
  UNIQUE KEY `uq_visitor_name` (`visitor_name`),
  CONSTRAINT `chk_visitor_name_not_blank`
    CHECK (CHAR_LENGTH(TRIM(`visitor_name`)) > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- photos: many photos per visitor
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `photos` (
  `photo_id`    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `visitor_id`  INT UNSIGNED NOT NULL,
  `filename`    VARCHAR(255) NOT NULL,
  `file_path`   VARCHAR(500) NOT NULL,
  `file_size`   INT UNSIGNED NOT NULL COMMENT 'Size in bytes',
  `mime_type`   VARCHAR(100) NOT NULL,
  `uploaded_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`photo_id`),
  UNIQUE KEY `uq_photo_file_path` (`file_path`),
  KEY `idx_photos_visitor` (`visitor_id`),
  KEY `idx_photos_uploaded_at` (`uploaded_at`),
  CONSTRAINT `fk_photos_visitor`
    FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`visitor_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
