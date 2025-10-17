<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include_once "../config/database.php";

$db = (new Database())->getConnection();
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['nama_pemesan']) && !empty($data['tanggal'])) {
    $query = "INSERT INTO reservasi (nama_pemesan, nama_acara, tanggal, waktu_mulai, waktu_selesai, kontak, catatan) 
              VALUES (:nama_pemesan, :nama_acara, :tanggal, :waktu_mulai, :waktu_selesai, :kontak, :catatan)";
    $stmt = $db->prepare($query);

    $stmt->execute([
        ':nama_pemesan' => $data['nama_pemesan'],
        ':nama_acara' => $data['nama_acara'],
        ':tanggal' => $data['tanggal'],
        ':waktu_mulai' => $data['waktu_mulai'],
        ':waktu_selesai' => $data['waktu_selesai'],
        ':kontak' => $data['kontak'],
        ':catatan' => $data['catatan']
    ]);

    echo json_encode(["message" => "Reservasi berhasil disimpan."]);
} else {
    echo json_encode(["message" => "Data tidak lengkap."]);
}
?>
