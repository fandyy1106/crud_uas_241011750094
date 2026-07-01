CREATE DATABASE IF NOT EXISTS db_uas_241011750094;
USE db_uas_241011750094;

DROP TABLE IF EXISTS campaigns;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE campaigns (
    id_campaign VARCHAR(20) PRIMARY KEY,
    gambar VARCHAR(255) NULL,
    nama_produk VARCHAR(100) NOT NULL,
    platform VARCHAR(100) NOT NULL,
    durasi VARCHAR(50) NOT NULL,
    biaya DECIMAL(15,2) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

INSERT INTO users (username, password, remember_token, created_at, updated_at) VALUES
('admin', '$2y$12$BA.45oSgidxnKOagF0tuz.VBnK.V94i8G2B7i.9zuNlYMjSNtMua.', NULL, NOW(), NOW());

INSERT INTO campaigns (id_campaign, gambar, nama_produk, platform, durasi, biaya, created_at, updated_at) VALUES
('CMP001', 'campaigns/kopisenja.png', 'Kopi Senja Premium', 'Instagram', '30 Hari', 1500000, NOW(), NOW()),
('CMP002', 'campaigns/skincare.png', 'Skincare GlowUp', 'TikTok', '14 Hari', 2000000, NOW(), NOW()),
('CMP003', 'campaigns/sepatuurban.png', 'Sepatu UrbanStep', 'YouTube', '21 Hari', 3500000, NOW(), NOW()),
('CMP004', 'campaigns/freshpop.png', 'Minuman FreshPop', 'Facebook', '10 Hari', 850000, NOW(), NOW()),
('CMP005', 'campaigns/kursusdesain.png', 'Kursus Desain Pro', 'Google Ads', '30 Hari', 4000000, NOW(), NOW());
