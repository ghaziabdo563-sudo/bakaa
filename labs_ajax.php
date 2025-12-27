<?php
require __DIR__ . "/includes/db.php"; // تأكد من المسار

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT id, name, location, phone FROM labs");
    $labs = $stmt->fetchAll();
    echo json_encode($labs);
} catch (Exception $e) {
    echo json_encode(["error" => "خطأ في تحميل البيانات: " . $e->getMessage()]);
}
