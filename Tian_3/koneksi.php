<?php
date_default_timezone_set('Asia/Jakarta');

$conn = new mysqli("localhost", "root", "", "annshotweb");

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Mengatur karakter agar teks dan simbol tersimpan dengan benar
$conn->set_charset("utf8mb4");