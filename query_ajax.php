<?php
session_start();
require "includes/db.php";

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');

$user = $_SESSION['user'] ?? null;
if(!$user || $user['role'] !== 'patient'){
    echo json_encode(["error" => "غير مصرح"]);
    exit;
}

$keyword = "%".($_GET['keyword'] ?? '')."%";
$results = [];

try {
    // مواعيد
    $stmt = $pdo->prepare("
        SELECT appointment_date AS date, status, appointment_date AS created_at, 'appointment' AS type
        FROM appointments
        WHERE patient_id=? AND appointment_date LIKE ?
        ORDER BY appointment_date DESC
    ");
    $stmt->execute([$user['id'], $keyword]);
    $results = array_merge($results, $stmt->fetchAll(PDO::FETCH_ASSOC));

    // نتائج
    $stmt = $pdo->prepare("
        SELECT title, notes, created_at, 'result' AS type
        FROM results
        WHERE patient_id=? AND title LIKE ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([$user['id'], $keyword]);
    $results = array_merge($results, $stmt->fetchAll(PDO::FETCH_ASSOC));

    // وصفات طبية
    $stmt = $pdo->prepare("
        SELECT medicines, notes, created_at, 'prescription' AS type
        FROM prescriptions
        WHERE patient_id=? AND medicines LIKE ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([$user['id'], $keyword]);
    $results = array_merge($results, $stmt->fetchAll(PDO::FETCH_ASSOC));

    // استعلامات
    $stmt = $pdo->prepare("
        SELECT keyword AS notes, query_type, created_at, 'query' AS type
        FROM queries
        WHERE user_id=? AND keyword LIKE ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([$user['id'], $keyword]);
    $results = array_merge($results, $stmt->fetchAll(PDO::FETCH_ASSOC));

    // ترتيب النتائج حسب التاريخ إذا كان موجودًا
    usort($results, function($a, $b){
        $dateA = isset($a['created_at']) ? strtotime($a['created_at']) : 0;
        $dateB = isset($b['created_at']) ? strtotime($b['created_at']) : 0;
        return $dateB - $dateA;
    });

    echo json_encode($results);

} catch(PDOException $e){
    echo json_encode(["error"=>$e->getMessage()]);
}
