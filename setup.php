<?php
require 'koneksi.php';

// Create users table
$createUsersTable = "CREATE TABLE IF NOT EXISTS users (
  id_user VARCHAR(10) PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  user_role VARCHAR(50) NOT NULL
)";

// Create buku_tamu table
$createBukuTamuTable = "CREATE TABLE IF NOT EXISTS buku_tamu (
  id_tamu VARCHAR(10) PRIMARY KEY,
  tanggal DATE NOT NULL,
  nama_tamu VARCHAR(100) NOT NULL,
  alamat VARCHAR(255) NOT NULL,
  no_hp VARCHAR(20) NOT NULL,
  bertemu VARCHAR(100) NOT NULL,
  kepentingan VARCHAR(255) NOT NULL,
  gambar VARCHAR(255)
)";

// Execute table creation
if (mysqli_query($koneksi, $createUsersTable)) {
  echo "✓ Users table created successfully<br>";
} else {
  echo "✗ Error creating users table: " . mysqli_error($koneksi) . "<br>";
}

if (mysqli_query($koneksi, $createBukuTamuTable)) {
  echo "✓ Buku Tamu table created successfully<br>";
} else {
  echo "✗ Error creating buku_tamu table: " . mysqli_error($koneksi) . "<br>";
}

// Insert default admin user
$checkAdmin = mysqli_query($koneksi, "SELECT * FROM users WHERE username = 'admin'");
if (mysqli_num_rows($checkAdmin) == 0) {
  $adminPassword = password_hash('admin', PASSWORD_DEFAULT);
  $insertAdmin = "INSERT INTO users (id_user, username, password, user_role) VALUES ('usr001', 'admin', '$adminPassword', 'admin')";

  if (mysqli_query($koneksi, $insertAdmin)) {
    echo "✓ Default admin user created (username: admin, password: admin)<br>";
  } else {
    echo "✗ Error creating admin user: " . mysqli_error($koneksi) . "<br>";
  }
} else {
  echo "✓ Admin user already exists<br>";
}

echo "<br><a href='login.php'>Go to Login</a>";
