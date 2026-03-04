<?php
session_start();
require 'koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$pesan = "";

// Logika untuk Mengubah Password
if (isset($_POST['simpan_password'])) {
    $username = $_SESSION['username']; // Ambil username yang sedang login
    $password_baru = md5($_POST['password_baru']); // Enkripsi password baru dengan MD5 (sesuai sistem login kamu)

    $query = "UPDATE admin SET password = '$password_baru' WHERE username = '$username'";
    
    if ($conn->query($query) === TRUE) {
        $pesan = "<p style='color: #28a745; font-size: 14px; margin-bottom: 15px;'><i class='fas fa-check-circle'></i> Password berhasil diperbarui!</p>";
    } else {
        $pesan = "<p style='color: #dc3545; font-size: 14px; margin-bottom: 15px;'><i class='fas fa-times-circle'></i> Gagal memperbarui password.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Homestay Bumiharjo</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Gaya dasar sama dengan halaman admin lainnya */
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
        
        .card { background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); max-width: 500px; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 8px; }
        .input-group input { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; font-family: 'Poppins', sans-serif; }
        .btn-simpan { background-color: #37523F; color: white; border: none; padding: 12px 25px; border-radius: 4px; cursor: pointer; font-weight: 600; width: 100%; }
        .btn-simpan:hover { background-color: #2D5238; }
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
            <li><a href="ulasan_admin.php"><i class="fas fa-star"></i> Ulasan</a></li>
            
            <li><a href="pengaturan.php" class="active"><i class="fas fa-cog"></i> Pengaturan</a></li>
            
            <li style="margin-top: 50px;"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>Pengaturan Sistem</h2>
        <p class="subtitle">Kelola keamanan akun dan pengaturan homestay Anda.</p>

        <div class="card">
            <h3 style="margin-bottom: 20px; font-size: 16px; color: #1C2E24; border-bottom: 2px solid #F4F7F6; padding-bottom: 10px;">
                <i class="fas fa-lock" style="color: #D4AF37;"></i> Ubah Password Admin
            </h3>
            
            <?php echo $pesan; ?>

            <form method="POST" action="">
                <div class="input-group">
                    <label>Username Saat Ini</label>
                    <input type="text" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" disabled style="background-color: #e9ecef;">
                    <small style="color: #666; font-size: 11px;">Username tidak dapat diubah.</small>
                </div>
                
                <div class="input-group">
                    <label>Password Baru</label>
                    <input type="password" name="password_baru" placeholder="Masukkan password baru..." required>
                </div>

                <button type="submit" name="simpan_password" class="btn-simpan">SIMPAN PASSWORD BARU</button>
            </form>
        </div>
    </div>

</body>
</html>