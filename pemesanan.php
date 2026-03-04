<?php
session_start();
require 'koneksi.php';

// Cek keamanan
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// ==========================================
// 1. LOGIKA CREATE (Otomatis Kurangi Kamar)
// ==========================================
if (isset($_POST['simpan'])) {
    $nama_tamu   = $_POST['nama_tamu'];
    $tipe_kamar  = $_POST['tipe_kamar'];
    $check_in    = $_POST['check_in'];
    $check_out   = $_POST['check_out'];
    $jumlah      = $_POST['jumlah_orang'];
    $status      = "Dikonfirmasi"; 

    // CEK DULU: Apakah kamar masih tersedia?
    $cek_kamar = $conn->query("SELECT kamar_tersedia FROM kamar WHERE nama_kamar = '$tipe_kamar'");
    $data_kamar = $cek_kamar->fetch_assoc();

    if ($data_kamar['kamar_tersedia'] > 0) {
        // Jika ada, masukkan data pesanan
        $insert_sql = "INSERT INTO pemesanan (nama_tamu, tipe_kamar, check_in, check_out, jumlah_orang, status) 
                       VALUES ('$nama_tamu', '$tipe_kamar', '$check_in', '$check_out', '$jumlah', '$status')";
        
        if ($conn->query($insert_sql) === TRUE) {
            // SINKRONISASI: Kurangi 1 dari tabel kamar
            $conn->query("UPDATE kamar SET kamar_tersedia = kamar_tersedia - 1 WHERE nama_kamar = '$tipe_kamar'");
            header("Location: pemesanan.php");
            exit;
        }
    } else {
        // Jika kamar habis, munculkan peringatan
        echo "<script>alert('Maaf, kamar $tipe_kamar sedang penuh!'); window.location='pemesanan.php';</script>";
    }
}

// ==========================================
// 2. LOGIKA DELETE (Otomatis Kembalikan Kamar jika belum selesai)
// ==========================================
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    
    // Cari tahu dulu ini pesanan kamar apa dan statusnya apa
    $q_pesanan = $conn->query("SELECT tipe_kamar, status FROM pemesanan WHERE id = '$id_hapus'");
    if ($q_pesanan->num_rows > 0) {
        $data_pesanan = $q_pesanan->fetch_assoc();
        
        // Hapus pesanannya
        if ($conn->query("DELETE FROM pemesanan WHERE id = '$id_hapus'") === TRUE) {
            // SINKRONISASI: Jika statusnya tadinya 'Dikonfirmasi', kembalikan kamarnya
            if ($data_pesanan['status'] == 'Dikonfirmasi') {
                $conn->query("UPDATE kamar SET kamar_tersedia = kamar_tersedia + 1 WHERE nama_kamar = '" . $data_pesanan['tipe_kamar'] . "'");
            }
            header("Location: pemesanan.php");
            exit;
        }
    }
}

// ==========================================
// 3. LOGIKA UPDATE / SELESAI (Otomatis Kembalikan Kamar)
// ==========================================
if (isset($_GET['selesai'])) {
    $id_selesai = $_GET['selesai'];
    
    // Cari pesanan berdasarkan ID
    $q_pesanan = $conn->query("SELECT tipe_kamar, status FROM pemesanan WHERE id = '$id_selesai'");
    if ($q_pesanan->num_rows > 0) {
        $data_pesanan = $q_pesanan->fetch_assoc();
        
        // Cek agar tidak double-update
        if ($data_pesanan['status'] != 'Selesai') {
            // Ubah status jadi Selesai
            if ($conn->query("UPDATE pemesanan SET status = 'Selesai' WHERE id = '$id_selesai'") === TRUE) {
                // SINKRONISASI: Kembalikan 1 ke tabel kamar
                $conn->query("UPDATE kamar SET kamar_tersedia = kamar_tersedia + 1 WHERE nama_kamar = '" . $data_pesanan['tipe_kamar'] . "'");
                header("Location: pemesanan.php");
                exit;
            }
        }
    }
}

// ==========================================
// 4. LOGIKA READ
// ==========================================
$query = "SELECT * FROM pemesanan ORDER BY check_in DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan - Homestay Bumiharjo</title>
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
        
        /* Desain Card & Form */
        .card { background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .input-group { display: flex; flex-direction: column; }
        .input-group label { font-size: 13px; font-weight: 600; color: #333; margin-bottom: 5px; }
        .input-group input, .input-group select { padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-family: 'Poppins', sans-serif; }
        .btn-simpan { background-color: #37523F; color: white; border: none; padding: 10px 25px; border-radius: 4px; cursor: pointer; font-weight: 600; }
        .btn-simpan:hover { background-color: #2D5238; }

        /* Tabel */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #EAEAEA; font-size: 14px; }
        th { background-color: #F8F9FA; color: #333; font-weight: 600; }
        
        /* Desain Badge Status */
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-konfirmasi { background-color: #DCE7DE; color: #1C2E24; }
        .badge-selesai { background-color: #28a745; color: white; } /* Warna hijau jika sudah selesai */

        /* Tombol Aksi */
        .btn-delete { color: #dc3545; text-decoration: none; font-weight: 600; font-size: 13px; margin-left: 10px; }
        .btn-delete:hover { color: #a71d2a; }
        .btn-selesai { color: #28a745; text-decoration: none; font-weight: 600; font-size: 13px; }
        .btn-selesai:hover { color: #1e7e34; }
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
            <li><a href="pemesanan.php" class="active"><i class="fas fa-clipboard-list"></i> Pemesanan</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Pengaturan</a></li>
            <li style="margin-top: 50px;"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>Pemesanan</h2>
        <p class="subtitle">Kelola informasi tamu dan pemesanan kamar Homestay.</p>

        <div class="card">
            <h3 style="margin-bottom: 20px; font-size: 16px; color: #1C2E24;">Form Tambah Tamu</h3>
            <form method="POST" action="">
                <div class="form-grid">
                    <div class="input-group">
                        <label>Nama Tamu</label>
                        <input type="text" name="nama_tamu" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div class="input-group">
                        <label>Tipe Kamar</label>
                        <select name="tipe_kamar" required>
                            <option value="" disabled selected>-- Pilih Tipe Kamar --</option>
                            <option value="Keluarga Pemandangan Taman">Keluarga Pemandangan Taman</option>
                            <option value="Deluxe Garden View">Deluxe Garden View</option>
                            <option value="Standar Garden View">Standar Garden View</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label>Tanggal Check-In</label>
                        <input type="date" name="check_in" required>
                    </div>
                    <div class="input-group">
                        <label>Tanggal Check-Out</label>
                        <input type="date" name="check_out" required>
                    </div>
                    <div class="input-group">
                        <label>Jumlah Orang</label>
                        <input type="number" name="jumlah_orang" min="1" max="10" value="2" required>
                    </div>
                </div>
                <button type="submit" name="simpan" class="btn-simpan"><i class="fas fa-save"></i> Simpan Pemesanan</button>
            </form>
        </div>

        <div class="card">
            <h3 style="margin-bottom: 20px; font-size: 16px; color: #1C2E24;">Daftar Tamu Menginap</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tamu</th>
                        <th>Tipe Kamar</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        $no = 1;
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td><strong>" . $row['nama_tamu'] . "</strong><br><small>".$row['jumlah_orang']." Orang</small></td>";
                            echo "<td>" . $row['tipe_kamar'] . "</td>";
                            echo "<td>" . date('d M Y', strtotime($row['check_in'])) . "</td>";
                            echo "<td>" . date('d M Y', strtotime($row['check_out'])) . "</td>";
                            
                            // Logika Warna Badge Status
                            $badge_class = ($row['status'] == 'Selesai') ? 'badge-selesai' : 'badge-konfirmasi';
                            echo "<td><span class='badge $badge_class'>" . $row['status'] . "</span></td>";
                            
                            echo "<td>";
                            // Tampilkan tombol "Selesai" HANYA jika status belum Selesai
                            if ($row['status'] != 'Selesai') {
                                echo "<a href='pemesanan.php?selesai=" . $row['id'] . "' class='btn-selesai' title='Tandai Selesai'>
                                        <i class='fas fa-check'></i> Selesai
                                      </a>";
                            }
                            // Tombol Hapus tetap ada
                            echo "<a href='pemesanan.php?hapus=" . $row['id'] . "' onclick=\"return confirm('Yakin ingin menghapus pesanan ini?');\" class='btn-delete' title='Hapus Data'>
                                    <i class='fas fa-trash-alt'></i> Hapus
                                  </a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align:center;'>Belum ada data pemesanan tamu</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>