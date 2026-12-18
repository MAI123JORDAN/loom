-- Create the NoteSpace database using UTF-8 for multilingual text.
CREATE DATABASE IF NOT EXISTS notespace
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE notespace;

-- A user can own many notes and categories. Email addresses must be unique.
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- The user_id is included in a unique key so child tables can enforce
-- ownership using composite foreign keys.
CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_categories_user_id_id (user_id, id),
    UNIQUE KEY uq_categories_user_name (user_id, name),
    CONSTRAINT fk_categories_user
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Each note belongs to one user. Category assignment is optional. The
-- composite category foreign key prevents attaching another user's category.
CREATE TABLE IF NOT EXISTS notes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NULL,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,
    is_pinned BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_notes_user_id_id (user_id, id),
    INDEX idx_notes_user_created (user_id, created_at),
    INDEX idx_notes_user_category (user_id, category_id),
    CONSTRAINT fk_notes_user
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_notes_category_owner
        FOREIGN KEY (user_id, category_id)
        REFERENCES categories (user_id, id) ON DELETE RESTRICT
) ENGINE=InnoDB;
