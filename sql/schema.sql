-- Schema: Aplikasi Pengadaan Barang & Perlengkapan Rumah Tangga pada Koperasi Pegawai
-- Engine: MySQL 8.x
-- Charset: utf8mb4
DROP DATABASE IF EXISTS koperasi_pengadaan;
CREATE DATABASE koperasi_pengadaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE koperasi_pengadaan;

-- Tabel level (hak akses)
CREATE TABLE level (
  id_level INT AUTO_INCREMENT PRIMARY KEY,
  level_name VARCHAR(50) NOT NULL UNIQUE
);

INSERT INTO level(level_name) VALUES ('admin'), ('kasir'), ('manager');

-- Tabel identitas perusahaan
CREATE TABLE identitas (
  id_identitas INT AUTO_INCREMENT PRIMARY KEY,
  nama_identitas VARCHAR(100) NOT NULL,
  badan_hukum VARCHAR(100),
  npwp VARCHAR(30),
  email VARCHAR(100),
  url VARCHAR(150),
  alamat TEXT,
  telp VARCHAR(30),
  fax VARCHAR(30),
  rekening VARCHAR(100),
  foto VARCHAR(150)
);

-- Tabel pengguna / petugas / manager (disatukan)
CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama_user VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  id_level INT NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_level) REFERENCES level(id_level)
);

-- Tabel customer
CREATE TABLE customer (
  id_customer INT AUTO_INCREMENT PRIMARY KEY,
  nama_customer VARCHAR(100) NOT NULL,
  alamat TEXT,
  telp VARCHAR(30),
  fax VARCHAR(30),
  email VARCHAR(100)
);

-- Tabel item / produk
CREATE TABLE item (
  id_item INT AUTO_INCREMENT PRIMARY KEY,
  nama_item VARCHAR(120) NOT NULL,
  uom VARCHAR(20) NOT NULL,
  harga_beli DECIMAL(12,2) NOT NULL DEFAULT 0,
  harga_jual DECIMAL(12,2) NOT NULL DEFAULT 0,
  stok INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel sales (header penjualan)
CREATE TABLE sales (
  id_sales INT AUTO_INCREMENT PRIMARY KEY,
  tgl_sales DATE NOT NULL,
  id_customer INT NOT NULL,
  do_number VARCHAR(30),
  status ENUM('draft', 'posted', 'void') DEFAULT 'posted',
  total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  created_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_customer) REFERENCES customer(id_customer),
  FOREIGN KEY (created_by) REFERENCES users(id_user)
);

-- Tabel transaction (detail per barang)
CREATE TABLE transaction_detail (
  id_transaction INT AUTO_INCREMENT PRIMARY KEY,
  id_sales INT NOT NULL,
  id_item INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (id_sales) REFERENCES sales(id_sales) ON DELETE CASCADE,
  FOREIGN KEY (id_item) REFERENCES item(id_item)
);

-- Tabel transaction_temp (keranjang per sesi)
CREATE TABLE transaction_temp (
  id_transaction INT AUTO_INCREMENT PRIMARY KEY,
  id_item INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  session_id VARCHAR(64) NOT NULL,
  remark VARCHAR(150),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_item) REFERENCES item(id_item)
);

-- Seed: admin default (password: admin123 - ganti di produksi)
INSERT INTO users(nama_user, username, password_hash, id_level) VALUES
('Administrator', 'admin', CONCAT('$2y$10$', SUBSTRING(MD5(RAND()),1,22), 'placeholderplaceholderplace'), 1);

-- Note: ganti hash dengan perintah PHP password_hash('admin123', PASSWORD_BCRYPT)