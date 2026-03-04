<?php
session_start();
require 'koneksi.php';

// Cek keamanan
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// ==========================================
// MENGHITUNG STATISTIK UNTUK DASHBOARD
// ==========================================

// 1. Menghitung Total Tipe Kamar
$q_kamar = $conn->query("SELECT COUNT(*) as total FROM kamar");
$total_kamar = $q_kamar->fetch_assoc()['total'];

// 2. Menghitung Total Tamu Aktif (Dikonfirmasi)
$q_aktif = $conn->query("SELECT COUNT(*) as total FROM pemesanan WHERE status = 'Dikonfirmasi'");
$tamu_aktif = $q_aktif->fetch_assoc()['total'];

// 3. Menghitung Total Tamu Selesai
$q_selesai = $conn->query("SELECT COUNT(*) as total FROM pemesanan WHERE status = 'Selesai'");
$tamu_selesai = $q_selesai->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Homestay Bumiharjo</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; min-height: 100vh; background-color: #F4F7F6; }

        /* Sidebar */
        .sidebar { width: 250px; background-color: #1C2E24; color: white; display: flex; flex-direction: column; }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h3 { color: #D4AF37; font-size: 16px; margin-top: 10px; }
        .sidebar-menu { list-style: none; padding: 20px 0; flex: 1; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 15px 25px; color: white; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background-color: #2D5238; border-left: 4px solid #D4AF37; }

        /* Konten */
        .main-content { flex: 1; padding: 40px; }
        .main-content h2 { color: #1C2E24; margin-bottom: 5px; font-size: 24px; }
        .subtitle { color: #666; font-size: 14px; margin-bottom: 25px; }
        
        /* Desain Kotak Statistik */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background-color: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 20px; }
        .stat-icon { width: 60px; height: 60px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 24px; color: white; }
        .stat-info h4 { color: #666; font-size: 13px; font-weight: 400; margin-bottom: 5px; }
        .stat-info h2 { color: #1C2E24; font-size: 28px; }

        .bg-blue { background-color: #007bff; }
        .bg-orange { background-color: #fd7e14; }
        .bg-green { background-color: #28a745; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-home fa-2x" style="color: #D4AF37;"></i>
            <h3>Homestay Bumiharjo<br>Syariah</h3>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="active"><i class="fas fa-th-large"></i> Dashboard</a></li>
            <li><a href="data_kamar.php"><i class="fas fa-bed"></i> Data Kamar</a></li>
            <li><a href="pemesanan.php"><i class="fas fa-clipboard-list"></i> Pemesanan</a></li>

            <li><a href="ulasan_admin.php"><i class="fas fa-star"></i> Ulasan</a></li>
            <li><a href="pengaturan.php"><i class="fas fa-cog"></i> Pengaturan</a></li>

            <li style="margin-top: 50px;"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>Dashboard</h2>
        <p class="subtitle">Selamat datang, rangkuman data hari ini.</p>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon bg-blue"><i class="fas fa-bed"></i></div>
                <div class="stat-info">
                    <h4>Tipe Kamar</h4>
                    <h2><?php echo $total_kamar; ?></h2>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-orange"><i class="fas fa-clipboard-check"></i></div>
                <div class="stat-info">
                    <h4>Tamu Aktif (Dikonfirmasi)</h4>
                    <h2><?php echo $tamu_aktif; ?></h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-green"><i class="fas fa-check-double"></i></div>
                <div class="stat-info">
                    <h4>Pesanan Selesai</h4>
                    <h2><?php echo $tamu_selesai; ?></h2>
                </div>
            </div>
        </div>

    </div>

</body>
</html>