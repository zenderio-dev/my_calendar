CREATE DATABASE IF NOT EXISTS calendar_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE calendar_db;

CREATE TABLE IF NOT EXISTS tasks (
	id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    type VARCHAR(50) NOT NULL,
    place VARCHAR(255) NOT NULL,
    start_at DATETIME NOT NULL,
    duration_minutes INT UNSIGNED NOT NULL,
    comment TEXT,
    is_done BOOLEAN NOT NULL DEFAULT FALSE,
    deleted_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP NOT NULL,
    updated_at TIMESTAMP NOT NULL,
    PRIMARY KEY (id),
    INDEX start_at (start_at),
    INDEX is_done (is_done),
    INDEX deleted_at (deleted_at)
);