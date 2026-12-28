
-- BOOK MANAGEMENT SYSTEM
-- Database Initialization and Sample Data
-- MySQL 8.0
-- ==========================================

-- Use UTF-8 encoding to support different
-- characters, special symbols, and emoji.
SET NAMES utf8mb4;

-- ==========================================
-- 1. CREATE CATEGORIES TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,

    CONSTRAINT uq_categories_name UNIQUE (name)
) ENGINE=InnoDB;

-- ==========================================
-- 2. CREATE BOOKS TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    isbn VARCHAR(20) NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    year_published SMALLINT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT uq_books_isbn UNIQUE (isbn),

    CONSTRAINT fk_books_categories
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT chk_books_year
        CHECK (year_published >= 1000)

) ENGINE=InnoDB;

-- ==========================================
-- 3. INSERT SAMPLE CATEGORIES
-- Skip categories that already exist.
-- ==========================================

INSERT INTO categories (name)
SELECT sample.name
FROM (
    SELECT 'Programming' AS name
    UNION ALL
    SELECT 'Networking'
    UNION ALL
    SELECT 'Database'
    UNION ALL
    SELECT 'Information Technology'
    UNION ALL
    SELECT 'Web Development'
) AS sample
WHERE NOT EXISTS (
    SELECT 1
    FROM categories AS existing
    WHERE existing.name = sample.name
);

-- ==========================================
-- 4. INSERT SAMPLE BOOKS
-- Skip books whose ISBN already exists.
-- Look up category IDs using category names.
-- ==========================================

INSERT INTO books (
    title,
    author,
    isbn,
    category_id,
    year_published,
    quantity
)
SELECT
    sample.title,
    sample.author,
    sample.isbn,
    category.id,
    sample.year_published,
    sample.quantity

FROM (
    SELECT
        'PHP Fundamentals' AS title,
        'John Smith' AS author,
        '9780130000001' AS isbn,
        'Programming' AS category_name,
        2022 AS year_published,
        10 AS quantity

    UNION ALL

    SELECT
        'Computer Networking Basics',
        'David Miller',
        '9780130000002',
        'Networking',
        2021,
        8

    UNION ALL

    SELECT
        'MySQL Database Essentials',
        'Robert Wilson',
        '9780130000003',
        'Database',
        2023,
        12

    UNION ALL

    SELECT
        'Introduction to Information Technology',
        'Michael Brown',
        '9780130000004',
        'Information Technology',
        2020,
        6

    UNION ALL

    SELECT
        'Modern Web Development',
        'James Anderson',
        '9780130000005',
        'Web Development',
        2024,
        15

) AS sample

INNER JOIN categories AS category
    ON category.name = sample.category_name

WHERE NOT EXISTS (
    SELECT 1
    FROM books AS existing
    WHERE existing.isbn = sample.isbn
);