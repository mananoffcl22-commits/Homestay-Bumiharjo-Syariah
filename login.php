<?php
// Memulai sesi (session) untuk mengingat status login admin
session_start();
require 'koneksi.php'; // Memanggil file koneksi

$error = ""; // Variabel untuk menampung pesan error

// Jika tombol "MASUK" diklik
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    // Enkripsi password yang diinput menggunakan MD5 agar cocok dengan di database
    $password = md5($_POST['password']); 

    // Mencari data admin di database
    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($query);

    // Jika data ditemukan (baris > 0)
    if ($result->num_rows > 0) {
        $_SESSION['admin_logged_in'] = true; // Set status login
        $_SESSION['username'] = $username;
        
        // Arahkan ke halaman dashboard
        header("Location: dashboard.php"); 
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Homestay Bumiharjo</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* Desain disesuaikan dengan Frame 1 Figma kamu */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #DCE7DE; /* Warna background hijau muda */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background-color: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 300px;
            text-align: center;
        }
        .login-box h2 {
            color: #2D5238; /* Warna hijau gelap khas desainmu */
            font-size: 16px;
            margin-bottom: 5px;
        }
        .login-box p {
            font-size: 12px;
            color: #666;
            margin-bottom: 25px;
        }
        .input-group {
            margin-bottom: 15px;
            text-align: left;
        }
        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        .btn-login {
            width: 100%;
            padding: 10px;
            background-color: #37523F;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 10px;
        }
        .btn-login:hover {
            background-color: #2D5238;
        }
        .error-msg {
            color: red;
            font-size: 12px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h2 style="font-size: 24px; color: #D4AF37;">🏨</h2> 
        <h2>LOGIN ADMIN</h2>
        <p>Homestay Bumiharjo Syariah</p>

        <?php if($error != "") { echo "<p class='error-msg'>$error</p>"; } ?>

        <form method="POST" action="">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" name="login" class="btn-login">MASUK</button>
        </form>
    </div>

</body>
</html>