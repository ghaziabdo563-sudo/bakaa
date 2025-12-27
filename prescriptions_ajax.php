<?php
session_start();
require "includes/db.php";

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
header("Content-Type: application/json; charset=utf-8");

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'doctor'){
    echo json_encode(["success"=>false,"message"=>"غير مصرح"]);
    exit;
}

try {
    $stmt = $pdo->query("
        SELECT p.id, p.medicines, p.notes, p.created_at, u.name AS patient_name
        FROM prescriptions p
        JOIN users u ON u.id = p.patient_id
        ORDER BY p.id DESC
    ");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "count"   => count($rows),
        "data"    => $rows
    ]);

} catch(PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
