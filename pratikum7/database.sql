CREATE DATABASE techstore
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE techstore;

CREATE TABLE produk (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_produk VARCHAR(150) NOT NULL,
    kategori VARCHAR(80) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    deskripsi TEXT,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi) VALUES
('Mechanical Keyboard K87', 'Keyboard', 350000.00, 12, 'Keyboard mechanical 87 keys'),
('Wireless Mouse M220', 'Mouse', 125000.00, 20, 'Mouse wireless untuk penggunaan harian'),
('Headset Gaming H5', 'Headset', 275000.00, 8, 'Headset dengan mikrofon'),
('Monitor IPS 24 Inch', 'Monitor', 1450000.00, 5, 'Monitor IPS resolusi Full HD'),
('Webcam HD 1080p', 'Webcam', 320000.00, 0, 'Webcam untuk meeting dan streaming');
