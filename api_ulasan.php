<?php
// api_ulasan.php
header("Content-Type: application/json");
require 'koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    // 1. Menerima ulasan baru dari form Hubungi Kami dan menyimpannya ke database
    $data = json_decode(file_get_contents("php://input"));
    
    $nama = $conn->real_escape_string($data->nama);
    $rating = (int)$data->rating;
    $komentar = $conn->real_escape_string($data->komentar);

    // Otomatis tersimpan dengan status 'Sembunyi' sesuai pengaturan database tadi
    $sql = "INSERT INTO ulasan (nama_tamu, rating, komentar) VALUES ('$nama', $rating, '$komentar')";
    
    if ($conn->query($sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }

} else {
    // 2. Mengambil ulasan untuk ditampilkan di Beranda (Hanya yang statusnya 'Tampil')
    // LIMIT 3 artinya kita hanya menampilkan maksimal 3 ulasan terbaru di beranda
    $sql = "SELECT * FROM ulasan WHERE status_tampil = 'Tampil' ORDER BY tanggal DESC LIMIT 3";
    $result = $conn->query($sql);
    $ulasan = array();
    
    while($row = $result->fetch_assoc()) {
        $ulasan[] = $row;
    }
    
    echo json_encode($ulasan);
}
?>