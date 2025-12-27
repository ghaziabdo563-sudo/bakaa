<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

session_start();
require "includes/db.php";


if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'patient') {
    echo json_encode(["success" => false, "message" => "غير مسموح"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['doctor_id']) || empty($data['date'])) {
    echo json_encode(["success" => false, "message" => "❌ البيانات غير مكتملة"]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO appointments (patient_id, doctor_id, appointment_date)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([
        $_SESSION['user']['id'],
        $data['doctor_id'],
        $data['date']
    ]);

    echo json_encode(["success" => true]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "❌ خطأ في قاعدة البيانات: " . $e->getMessage()]);
}
