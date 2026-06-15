<?php
$host = "localhost";
$user = "root";       
$pass = "";           
$db   = "native_bite"; 

// Membuat koneksi ke database
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek apakah koneksi berhasil
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>