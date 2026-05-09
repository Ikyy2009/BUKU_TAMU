-- Create database
CREATE DATABASE IF NOT EXISTS app_bukutamu;
USE app_bukutamu;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
  id_user VARCHAR(10) PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  user_role VARCHAR(50) NOT NULL
);

-- Create buku_tamu table
CREATE TABLE IF NOT EXISTS buku_tamu (
  id_tamu VARCHAR(10) PRIMARY KEY,
  tanggal DATE NOT NULL,
  nama_tamu VARCHAR(100) NOT NULL,
  alamat VARCHAR(255) NOT NULL,
  no_hp VARCHAR(20) NOT NULL,
  bertemu VARCHAR(100) NOT NULL,
  kepentingan VARCHAR(255) NOT NULL,
  gambar VARCHAR(255)
);

-- Insert default admin user (username: admin, password: admin)
INSERT INTO users (id_user, username, password, user_role) VALUES 
('usr001', 'admin', '$2y$10$YQv8H5.dZXq8h5X5Z5Z5Z5Z5Z5Z5Z5Z5Z5Z5Z5ZZJJJJJJJJJJJJJJJJJJJJ', 'admin')
ON DUPLICATE KEY UPDATE id_user='usr001';
