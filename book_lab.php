<?php
ob_start();
session_start();

header("Content-Type: application/json; charset=UTF-8");
require __DIR__ . "/includes/db.php";

$response = ["success" => false, "error" => "خطأ غير معروف"];

try {

    if (!isset($_SESSION['user'])) {
        throw new Exception("يجب تسجيل الدخول أولاً");
    }

    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data['lab_id']) || empty($data['date'])) {
        throw new Exception("البيانات غير مكتملة");
    }

    $stmt = $pdo->prepare("
        INSERT INTO appointments (patient_id, doctor_id, appointment_date, status)
        VALUES (?, NULL, ?, 'pending')
    ");

    $stmt->execute([
        $_SESSION['user']['id'],
        $data['date']
    ]);

    $response = ["success" => true];

} catch (Throwable $e) {
    $response = ["success" => false, "error" => $e->getMessage()];
}

ob_clean();
echo json_encode($response);
exit;
