<?php
session_start();
require 'koneksi.php'; // Panggil koneksi database

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Mengambil data dari tabel kamar
$query = "SELECT * FROM kamar";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kamar - Homestay Bumiharjo</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Kita samakan gaya dasarnya dengan dashboard */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; min-height: 100vh; background-color: #F4F7F6; }

        /* Sidebar Kiri */
        .sidebar { width: 250px; background-color: #1C2E24; color: white; display: flex; flex-direction: column; }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h3 { color: #D4AF37; font-size: 16px; margin-top: 10px; }
        .sidebar-menu { list-style: none; padding: 20px 0; flex: 1; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 15px 25px; color: white; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background-color: #2D5238; border-left: 4px solid #D4AF37; }

        /* Konten Kanan */
        .main-content { flex: 1; padding: 40px; }
        .main-content h2 { color: #1C2E24; margin-bottom: 5px; font-size: 24px; }
        .subtitle { color: #666; font-size: 14px; margin-bottom: 25px; }
        
        /* Desain Tabel sesuai Figma */
        .card { background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #EAEAEA; font-size: 14px; }
        th { background-color: #F8F9FA; color: #333; font-weight: 600; }
        tr:hover { background-color: #F8F9FA; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-home fa-2x" style="color: #D4AF37;"></i>
            <h3>Homestay Bumiharjo<br>Syariah</h3>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a></li>
            <li><a href="data_kamar.php" class="active"><i class="fas fa-bed"></i> Data Kamar</a></li>
            <li><a href="pemesanan.php"><i class="fas fa-clipboard-list"></i> Pemesanan</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Pengaturan</a></li>
            <li style="margin-top: 50px;"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>Data Kamar</h2>
        <p class="subtitle">Kelola informasi kamar Homestay Bumiharjo Syariah.</p>

        <div class="card">
            <h3 style="margin-bottom: 20px; font-size: 16px; color: #1C2E24;">Daftar Informasi Kamar</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kamar</th>
                        <th>Total</th>
                        <th>Tersedia</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Looping data dari database menggunakan PHP
                    if ($result->num_rows > 0) {
                        $no = 1; // Variabel untuk nomor urut
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . $row['nama_kamar'] . "</td>";
                            echo "<td>" . $row['total_kamar'] . "</td>";
                            echo "<td>" . $row['kamar_tersedia'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        // Jika database kosong
                        echo "<tr><td colspan='4' style='text-align:center;'>Belum ada data kamar</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>