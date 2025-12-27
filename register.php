<?php
session_start();
require __DIR__ . "/includes/db.php";

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // 1️⃣ التحقق هل البريد موجود
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $error = "❌ هذا البريد مستخدم مسبقًا";
    } else {
        // 2️⃣ إدخال المستخدم
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, role)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([$name, $email, $hashed, $role]);

        // 3️⃣ تسجيل الجلسة
        $_SESSION['user'] = [
            "name"  => $name,
            "email" => $email,
            "role"  => $role
        ];

        // 4️⃣ تحويل للصفحة الرئيسية
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>إنشاء حساب</title>
  <link rel="stylesheet" href="styles11.css">
</head>
<body class="centered">
<div class="page-bg">
<div class="form-container">
  <h2>إنشاء حساب جديد</h2>

  <?php if (!empty($error)): ?>
    <p style="color:red; margin-bottom:10px;"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form action="register.php" method="POST">
    <input type="text" name="name" placeholder="الاسم الكامل" required>
    <input type="email" name="email" placeholder="البريد الإلكتروني" required>
    <input type="password" name="password" placeholder="كلمة المرور" required>

    <select name="role" required>
      <option value="patient">مريض</option>
      <option value="doctor">طبيب</option>
      <option value="lab">معمل</option>
      <option value="pharmacy">صيدلية</option>
    </select>

    <button type="submit">تسجيل</button>
  </form>

  <p>لديك حساب؟ <a href="login.html">تسجيل الدخول</a></p>
</div>

</body>
</html>
