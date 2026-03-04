<?php
// koneksi.php
$host = "localhost";
$user = "root";     // Username bawaan XAMPP
$pass = "";         // Password bawaan XAMPP (kosong)
$db   = "db_homestay"; // Nama database yang tadi kita buat

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Mengecek koneksi (kalau error, sistem akan berhenti dan menampilkan pesan)
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>