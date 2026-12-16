CREATE DATABASE IF NOT EXISTS book_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE book_management;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional table if your team implements the login bonus
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    category_id INT UNSIGNED DEFAULT NULL,
    year_published SMALLINT UNSIGNED DEFAULT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_books_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (name) VALUES
    ('Fiction'),
    ('Programming'),
    ('Science'),
    ('History')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
SELECT 'Clean Code', 'Robert C. Martin', '9780132350884', id, 2008, 4
FROM categories WHERE name = 'Programming'
UNION ALL
SELECT 'The Pragmatic Programmer', 'Andrew Hunt, David Thomas', '9780135957059', id, 2019, 3
FROM categories WHERE name = 'Programming'
UNION ALL
SELECT 'To Kill a Mockingbird', 'Harper Lee', '9780061120084', id, 1960, 5
FROM categories WHERE name = 'Fiction'
UNION ALL
SELECT 'A Brief History of Time', 'Stephen Hawking', '9780553380163', id, 1988, 2
FROM categories WHERE name = 'Science'
UNION ALL
SELECT 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', '9780062316097', id, 2014, 4
FROM categories WHERE name = 'History'
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    author = VALUES(author),
    category_id = VALUES(category_id),
    year_published = VALUES(year_published),
    quantity = VALUES(quantity);