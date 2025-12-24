-- File: database.sql

CREATE DATABASE IF NOT EXISTS db_konter;
USE db_konter;

-- Tabel Produk
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('pulsa', 'data', 'aksesoris') NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Transaksi
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    phone_number VARCHAR(20) DEFAULT NULL,
    items JSON NOT NULL, -- Menyimpan detail item pembelian dalam format JSON
    total_price DECIMAL(10, 2) NOT NULL,
    paid_amount DECIMAL(10, 2) NOT NULL,
    change_amount DECIMAL(10, 2) NOT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Data Dummy (Contoh Produk)
INSERT INTO products (name, category, price) VALUES 
('Pulsa 5.000', 'pulsa', 6000),
('Pulsa 10.000', 'pulsa', 11000),
('Pulsa 20.000', 'pulsa', 20500),
('Pulsa 50.000', 'pulsa', 50000),
('Data 3GB / Hari', 'data', 15000),
('Data 10GB / 30 Hari', 'data', 55000),
('Data Unlimited Harian', 'data', 25000),
('Kabel Data Type-C', 'aksesoris', 25000),
('Headset Bass', 'aksesoris', 45000),
('Softcase Anti Crack', 'aksesoris', 10000);