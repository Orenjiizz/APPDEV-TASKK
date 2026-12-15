CREATE DATABASE IF NOT EXISTS book_management;
USE book_management;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    category_id INT NOT NULL,
    year_published INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO categories (name) VALUES
    ('Computer Science'),
    ('Fiction'),
    ('History'),
    ('Science');

INSERT INTO books (title, author, isbn, category_id, year_published, quantity) VALUES
    ('Clean Code', 'Robert C. Martin', '9780132350884', 1, 2008, 5),
    ('Dune', 'Frank Herbert', '9780441172719', 2, 1965, 3),
    ('A Brief History of Time', 'Stephen Hawking', '9780553380163', 4, 1998, 4);
