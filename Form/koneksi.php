<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pmr";

    $conn = mysqli_connect($host, $user, $pass, $db);

// Cek Koneksi
if ($conn) {
} else {
    // Jika gagal, muncul pesan error
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>