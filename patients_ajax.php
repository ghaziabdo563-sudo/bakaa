<?php
session_start();
require "includes/db.php";

header('Content-Type: application/json');

$user = $_SESSION['user'] ?? null;
if(!$user){
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("SELECT id, name FROM users WHERE role='patient' ORDER BY name ASC");
$stmt->execute();
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
