<?php
header('Content-Type: application/json');
require __DIR__ . "/includes/db.php";

$stmt = $pdo->prepare("
    SELECT d.id, u.name, d.specialty
    FROM doctors d
    JOIN users u ON d.user_id = u.id
    WHERE d.is_available = 1
");
$stmt->execute();

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
