<?php
ob_start();
session_start();

header("Content-Type: application/json; charset=UTF-8");

require __DIR__ . "/includes/db.php";

$response = ["success" => false, "message" => "خطأ غير معروف"];

try {

    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'patient') {
        throw new Exception("غير مصرح لك بالحجز");
    }

    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data['doctor_id']) || empty($data['date'])) {
        throw new Exception("بيانات غير مكتملة");
    }

    $stmt = $pdo->prepare("
        INSERT INTO appointments (patient_id, doctor_id, appointment_date)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([
        $_SESSION['user']['id'],
        $data['doctor_id'],
        $data['date']
    ]);

    $response = ["success" => true];

} catch (Throwable $e) {
    $response = ["success" => false, "message" => $e->getMessage()];
}

ob_clean();
echo json_encode($response);
exit;
