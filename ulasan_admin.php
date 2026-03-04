<?php
session_start();
require 'koneksi.php';

// Cek keamanan, pastikan admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// 1. LOGIKA UNTUK MENAMPILKAN / MENYEMBUNYIKAN ULASAN
if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $current_status = $_GET['status'];
    // Jika status saat ini 'Sembunyi', ubah jadi 'Tampil', dan sebaliknya
    $new_status = ($current_status == 'Tampil') ? 'Sembunyi' : 'Tampil';
    
    $conn->query("UPDATE ulasan SET status_tampil = '$new_status' WHERE id = '$id'");
    header("Location: ulasan_admin.php");
    exit;
}

// 2. LOGIKA UNTUK MENGHAPUS ULASAN
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM ulasan WHERE id = '$id'");
    header("Location: ulasan_admin.php");
    exit;
}

// 3. AMBIL SEMUA DATA ULASAN DARI DATABASE
$query = "SELECT * FROM ulasan ORDER BY tanggal DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Tamu - Homestay Bumiharjo</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Desain disamakan dengan halaman admin lainnya */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; min-height: 100vh; background-color: #F4F7F6; }

        .sidebar { width: 250px; background-color: #1C2E24; color: white; display: flex; flex-direction: column; }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h3 { color: #D4AF37; font-size: 16px; margin-top: 10px; }
        .sidebar-menu { list-style: none; padding: 20px 0; flex: 1; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 15px 25px; color: white; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background-color: #2D5238; border-left: 4px solid #D4AF37; }

        .main-content { flex: 1; padding: 40px; }
        .main-content h2 { color: #1C2E24; margin-bottom: 5px; font-size: 24px; }
        .subtitle { color: #666; font-size: 14px; margin-bottom: 25px; }
        
        .card { background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #EAEAEA; font-size: 14px; }
        th { background-color: #F8F9FA; color: #333; font-weight: 600; }
        tr:hover { background-color: #F8F9FA; }

        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .btn-action { color: white; text-decoration: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; display:inline-block; margin-right:5px; font-weight: 600;}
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
            <li><a href="data_kamar.php"><i class="fas fa-bed"></i> Data Kamar</a></li>
            <li><a href="pemesanan.php"><i class="fas fa-clipboard-list"></i> Pemesanan</a></li>
            <li><a href="ulasan_admin.php" class="active"><i class="fas fa-star"></i> Ulasan</a></li>
            <li><a href="pengaturan.php"><i class="fas fa-cog"></i> Pengaturan</a></li>
            <li style="margin-top: 50px;"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>Ulasan Tamu</h2>
        <p class="subtitle">Kelola ulasan dari tamu. Pilih ulasan terbaik untuk ditampilkan di Beranda.</p>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Tamu</th>
                        <th>Rating</th>
                        <th>Komentar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td><strong>" . htmlspecialchars($row['nama_tamu']) . "</strong><br><small>".date('d M Y', strtotime($row['tanggal']))."</small></td>";
                            
                            // Menampilkan bintang sesuai angka rating
                            echo "<td style='color:#D4AF37; font-size: 16px;'>" . str_repeat('★', $row['rating']) . "</td>";
                            
                            echo "<td>" . htmlspecialchars($row['komentar']) . "</td>";
                            
                            // Warna badge status: Hijau kalau Tampil, Abu-abu kalau Sembunyi
                            $badge_bg = ($row['status_tampil'] == 'Tampil') ? '#28a745' : '#6c757d';
                            echo "<td><span class='badge' style='background-color: $badge_bg; color: white;'>" . $row['status_tampil'] . "</span></td>";
                            
                            // Tombol Aksi
                            echo "<td>";
                            if($row['status_tampil'] == 'Sembunyi') {
                                echo "<a href='?toggle=" . $row['id'] . "&status=Sembunyi' class='btn-action' style='background-color:#28a745;'><i class='fas fa-eye'></i> Tampilkan</a>";
                            } else {
                                echo "<a href='?toggle=" . $row['id'] . "&status=Tampil' class='btn-action' style='background-color:#fd7e14;'><i class='fas fa-eye-slash'></i> Sembunyikan</a>";
                            }
                            
                            echo "<a href='?hapus=" . $row['id'] . "' onclick=\"return confirm('Yakin ingin menghapus ulasan ini?');\" class='btn-action' style='background-color:#dc3545;'><i class='fas fa-trash'></i></a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>Belum ada ulasan masuk.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>