<?php
// Izinkan akses dari aplikasi React (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Konfigurasi Database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_mindguard"; // Sesuaikan dengan nama database Anda

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Koneksi database gagal"]));
}

// Ambil data JSON yang dikirim dari React
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['skor_total']) && isset($data['tingkat_burnout'])) {
    $skor = $data['skor_total'];
    $tingkat = $data['tingkat_burnout'];

    // Gunakan Prepared Statement untuk mencegah SQL Injection
    $stmt = $conn->prepare("INSERT INTO burnout_results (skor_total, tingkat_burnout) VALUES (?, ?)");
    $stmt->bind_param("is", $skor, $tingkat);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Hasil asesmen berhasil disimpan!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal menyimpan data"]);
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
}

$conn->close();
?>