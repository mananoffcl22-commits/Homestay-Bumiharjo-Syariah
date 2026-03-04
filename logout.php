<?php
session_start();
session_destroy(); // Menghapus semua memori login (sesi)
header("Location: login.php"); // Melempar admin kembali ke halaman login
exit; // Pastikan tidak ada kode lain yang dijalankan setelah logout
?>