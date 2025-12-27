<?php
session_start();
require "includes/db.php";

header('Content-Type: application/json');

$user = $_SESSION['user'] ?? null;
if(!$user){
    echo json_encode(['error' => 'لم يتم تسجيل الدخول']);
    exit;
}

try {
    // عرض كل النتائج لجميع المرضى والمختبرات
    $stmt = $pdo->prepare("
        SELECT r.id, r.title, r.notes, r.created_at,
               u.name AS patient_name,
               l.name AS lab_name
        FROM results r
        LEFT JOIN users u ON u.id = r.patient_id
        LEFT JOIN labs l ON l.id = r.lab_id
        ORDER BY r.created_at DESC
    ");
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($results);

} catch(PDOException $e){
    echo json_encode(['error' => 'خطأ في الاستعلام: '.$e->getMessage()]);
}
