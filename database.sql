-- Jalankan pada database: pydawgos_therulss.com
-- Jika tabel links BELUM ADA, jalankan CREATE TABLE ini.

CREATE TABLE IF NOT EXISTS links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(10) UNIQUE NOT NULL,
    original_url TEXT NOT NULL,
    title VARCHAR(255) DEFAULT 'Halaman Tujuan',
    views INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    article_title VARCHAR(255) NOT NULL,
    article_content LONGTEXT NOT NULL,
    article_image TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Jika tabel links SUDAH ADA dan sudah berisi data,
-- JANGAN menjalankan CREATE TABLE di atas.
-- Jalankan hanya ini untuk menambahkan kolom yang kurang:
--
-- ALTER TABLE links
-- ADD COLUMN article_title VARCHAR(255) NOT NULL,
-- ADD COLUMN article_content LONGTEXT NOT NULL,
-- ADD COLUMN article_image TEXT NOT NULL;
