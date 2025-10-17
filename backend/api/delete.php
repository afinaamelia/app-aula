<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include_once "../config/database.php";
$db = (new Database())->getConnection();
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['id'])) {
    $stmt = $db->prepare("DELETE FROM reservasi WHERE id=:id");
    $stmt->execute([':id' => $data['id']]);
    echo json_encode(["message" => "Reservasi dihapus."]);
} else {
    echo json_encode(["message" => "ID tidak ditemukan."]);
}
?>
