<?php
session_start();
require "includes/db.php";

header("Content-Type: application/json; charset=utf-8");

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'doctor'){
    echo json_encode(["success"=>false,"message"=>"غير مصرح"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
if(empty($data['id']) || empty($data['patient']) || empty($data['meds'])){
    echo json_encode(["success"=>false,"message"=>"بيانات ناقصة"]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        UPDATE prescriptions 
        SET patient_id = ?, medicines = ?, notes = ?
        WHERE id = ?
    ");
    $stmt->execute([$data['patient'], $data['meds'], $data['notes'], $data['id']]);
    echo json_encode(["success"=>true]);
} catch(PDOException $e){
    echo json_encode(["success"=>false,"message"=>$e->getMessage()]);
}
