-- =====================================================================
-- AUTOCARE – update for an existing database
--
-- Adds the table for the Contact page form. Import this file once in
-- phpMyAdmin if your database was created with an older schema.sql.
-- It does not change or delete any existing data.
-- =====================================================================

USE vehicle_service_db;

CREATE TABLE IF NOT EXISTS contact_messages (
    message_id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NULL,                 -- set when the sender was logged in
    full_name   VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    subject     VARCHAR(150) NOT NULL,
    message     TEXT NOT NULL,
    is_read     TINYINT(1) NOT NULL DEFAULT 0,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_messages_user FOREIGN KEY (user_id) REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE SET NULL,

    INDEX idx_messages_read_date (is_read, created_at)
) ENGINE = InnoDB;
