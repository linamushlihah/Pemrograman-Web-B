<?php
// Koneksi ke database MySQL (pengaturan bawaan XAMPP)
$host     = 'localhost';
$user     = 'root';
$password = '';          // XAMPP: password root kosong
$database = 'tutorial';

$connect = mysqli_connect($host, $user, $password, $database);

// Hentikan program jika koneksi gagal, supaya pesan errornya jelas
if (!$connect) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
