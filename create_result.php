<?php
session_start();
require "includes/db.php";

$user = $_SESSION['user'] ?? null;
if(!$user || $user['role'] !== 'lab'){
    http_response_code(403);
    echo json_encode(['success'=>false]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$stmt = $pdo->prepare("INSERT INTO results (patient_id, lab_id, title, notes) VALUES (?, ?, ?, ?)");
$res = $stmt->execute([$data['patient'], $data['lab'], $data['title'], $data['notes']]);

echo json_encode(['success'=>$res]);
