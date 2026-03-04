<?php
// api_kamar.php
header("Content-Type: application/json"); // Wajib agar JS tahu ini data JSON
header("Access-Control-Allow-Origin: *"); 

require 'koneksi.php'; // Pastikan file koneksi.php ada dan benar

$sql = "SELECT * FROM kamar";
$result = $conn->query($sql);
$data = array();

if ($result) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data); // Mengirim data ke JavaScript
?>