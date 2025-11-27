<?php
// includes/db_config.php

// Detail Koneksi Database
define('DB_SERVER', 'localhost');
define('DB_USER', 'root'); // Ganti jika user database Anda bukan 'root'
define('DB_PASS', '');     // Ganti jika ada password database
define('DB_NAME', 'ppdb_online'); // NAMA DATABASE

// Buat Koneksi
$conn = new mysqli(DB_SERVER, DB_USER, DB_PASS, DB_NAME);

// Cek Koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Mulai Session (Penting untuk Login)
if (session_status() == PHP_SESSION_NONE) {
    
}