<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include_once "../config/database.php";
$db = (new Database())->getConnection();
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['id']) && !empty($data['status'])) {
    $stmt = $db->prepare("UPDATE reservasi SET status=:status WHERE id=:id");
    $stmt->execute([':status' => $data['status'], ':id' => $data['id']]);
    echo json_encode(["message" => "Status reservasi diperbarui."]);
} else {
    echo json_encode(["message" => "Data tidak lengkap."]);
}
?>
