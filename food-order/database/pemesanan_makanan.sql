-- Database: pemesanan_makanan
-- Aplikasi Pemesanan Makanan Online - DelishOrder

CREATE DATABASE IF NOT EXISTS pemesanan_makanan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pemesanan_makanan;

-- Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Kategori
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Menu Makanan
CREATE TABLE IF NOT EXISTS foods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT NOT NULL,
    nama_makanan VARCHAR(150) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel Keranjang
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel Item Keranjang
CREATE TABLE IF NOT EXISTS cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cart_id INT NOT NULL,
    food_id INT NOT NULL,
    qty INT NOT NULL DEFAULT 1,
    FOREIGN KEY (cart_id) REFERENCES cart(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_food (cart_id, food_id)
) ENGINE=InnoDB;

-- Tabel Pesanan
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_harga DECIMAL(12,2) NOT NULL,
    status ENUM('Menunggu', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan') NOT NULL DEFAULT 'Menunggu',
    alamat TEXT NOT NULL,
    metode_pembayaran VARCHAR(50) NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel Detail Pesanan
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    food_id INT NOT NULL,
    qty INT NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Data Admin (password: admin123)
INSERT INTO users (nama, email, password, role) VALUES
('Administrator', 'admin@delishorder.com', '$2y$12$ytNiH7GYRNrhITMseuhwNeWnnkTxKtTHeoqC.MnJfgXRtXNTGypKC', 'admin');

-- Data Kategori
INSERT INTO categories (nama_kategori) VALUES
('Makanan Utama'),
('Minuman'),
('Snack'),
('Dessert');

-- Data Menu Sample
INSERT INTO foods (kategori_id, nama_makanan, harga, deskripsi) VALUES
(1, 'Nasi Goreng Spesial', 25000, 'Nasi goreng dengan telur, ayam suwir, dan kerupuk'),
(1, 'Mie Ayam Bakso', 22000, 'Mie ayam hangat dengan bakso sapi dan pangsit goreng'),
(1, 'Ayam Geprek Level 5', 28000, 'Ayam geprek crispy dengan sambal pedas level 5'),
(1, 'Sate Ayam (10 tusuk)', 30000, 'Sate ayam bumbu kacang dengan lontong'),
(2, 'Es Teh Manis', 8000, 'Es teh manis segar'),
(2, 'Jus Alpukat', 15000, 'Jus alpukat creamy tanpa gula tambahan'),
(2, 'Kopi Susu Gula Aren', 18000, 'Kopi susu dengan gula aren asli'),
(3, 'Kentang Goreng', 15000, 'Kentang goreng crispy dengan saus sachet'),
(3, 'Pisang Goreng Crispy', 12000, 'Pisang goreng tepung renyah'),
(4, 'Es Krim Vanilla', 10000, 'Es krim vanilla lembut'),
(4, 'Pudding Coklat', 12000, 'Pudding coklat dengan vla vanilla');
