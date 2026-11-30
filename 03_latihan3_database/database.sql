CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

INSERT INTO users (nama, email) VALUES
    ('Rafli Putra Sudrajat', 'rafli.312510326@mhs.pelitabangsa.ac.id'),
    ('Budi Santoso', 'budi@example.com');
