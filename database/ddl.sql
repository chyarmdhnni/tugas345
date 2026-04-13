-- Membuat database
CREATE DATABASE db_sayur;

-- Gunakan database
USE db_sayur;

-- Membuat tabel
CREATE TABLE sayur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_sayur VARCHAR(50) NOT NULL,
    warna VARCHAR(30),
    harga INT
);