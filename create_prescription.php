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

$data = json_decode(file_get_contents("php://input"), true);

if(empty($data['patient']) || empty($data['meds'])){
    echo json_encode(["success"=>false,"message"=>"بيانات ناقصة"]);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO prescriptions (doctor_id, patient_id, medicines, notes) VALUES (?,?,?,?)");
    $stmt->execute([
        $_SESSION['user']['id'],
        $data['patient'],
        $data['meds'],
        $data['notes'] ?? ''
    ]);

    echo json_encode(["success"=>true]);

} catch(PDOException $e) {
    echo json_encode(["success"=>false,"message"=>$e->getMessage()]);
}
