<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include_once "../config/database.php";
$db = (new Database())->getConnection();

$stmt = $db->prepare("SELECT * FROM reservasi ORDER BY tanggal DESC");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($data);
?>
