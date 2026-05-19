-- Database: daun_identifikasi
CREATE DATABASE IF NOT EXISTS daun_identifikasi;
USE daun_identifikasi;

-- Tabel threshold warna untuk klasifikasi
CREATE TABLE IF NOT EXISTS threshold (
    id INT PRIMARY KEY AUTO_INCREMENT,
    jenis_daun VARCHAR(50) NOT NULL,
    avg_r DOUBLE NOT NULL,
    avg_g DOUBLE NOT NULL,
    avg_b DOUBLE NOT NULL,
    avg_h DOUBLE NOT NULL,
    avg_s DOUBLE NOT NULL,
    avg_v DOUBLE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel riwayat upload
CREATE TABLE IF NOT EXISTS riwayat (
    id INT PRIMARY KEY AUTO_INCREMENT,
    filename VARCHAR(255) NOT NULL,
    avg_r DOUBLE,
    avg_g DOUBLE,
    avg_b DOUBLE,
    avg_h DOUBLE,
    avg_s DOUBLE,
    avg_v DOUBLE,
    hasil VARCHAR(50),
    confidence DOUBLE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert threshold default (bisa diupdate setelah analisis dataset)
INSERT INTO threshold (jenis_daun, avg_r, avg_g, avg_b, avg_h, avg_s, avg_v) VALUES
('katuk', 85, 130, 70, 100, 45, 51),
('kelor', 70, 165, 85, 110, 50, 65);