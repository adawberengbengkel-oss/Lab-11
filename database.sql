CREATE DATABASE IF NOT EXISTS pbo_lab11 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pbo_lab11;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(25) NOT NULL UNIQUE,
    nama VARCHAR(120) NOT NULL,
    prodi VARCHAR(120) NOT NULL,
    ipk DECIMAL(3,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO mahasiswa (nim, nama, prodi, ipk) VALUES
('24.24.032999', 'Rabiatul Adawiyah', 'Pendidikan Teknologi Informasi', 3.75),
('24.24.032255', 'Rahmansyah', 'Pendidikan Teknologi Informasi', 3.80);
