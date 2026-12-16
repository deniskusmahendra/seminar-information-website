<?php

// Default = XAMPP (root, tanpa password). Bisa dioverride lewat environment variable.

// Mengambil konfigurasi database dari environment variable.
// Kalau tidak tersedia, gunakan nilai default untuk XAMPP.
$host     = getenv('DB_HOST') ?: 'localhost';
$port     = getenv('DB_PORT') ?: '3306';
$dbname   = getenv('DB_NAME') ?: 'sipena_db';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

// Override dari file yang tidak ikut Git
$localConfigFile = __DIR__ . '/database.local.php';
if (is_file($localConfigFile)) {
    $local = require $localConfigFile;
    $host     = $local['host']     ?? $host;
    $port     = $local['port']     ?? $port;
    $dbname   = $local['dbname']   ?? $dbname;
    $username = $local['username'] ?? $username;
    $password = $local['password'] ?? $password;
}

try {
    // Membuat koneksi ke database menggunakan PDO.
    // Informasi host, port, nama database, dan charset dimasukkan ke dalam DSN.
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            // Mengatur agar error database ditampilkan sebagai exception.
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            // Mengatur hasil query agar berbentuk array dengan nama kolom sebagai key.
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Menangkap error jika koneksi database gagal.
    die('Koneksi database gagal: ' . $e->getMessage());
}