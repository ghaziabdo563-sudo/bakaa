<?php
session_start();
require __DIR__ . "/includes/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        unset($user['password']); // حماية
        $_SESSION['user'] = $user;

        // تحويل تلقائي للصفحة الرئيسية
        header("Location: index.php");
        exit;

    } else {
        $error = "❌ البريد الإلكتروني أو كلمة المرور غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>تسجيل الدخول - المنصة الطبية</title>
  <link rel="stylesheet" href="styles11.css">
</head>
<body class="centered">
<div class="page-bg">
<div class="form-container">
  <h2>تسجيل الدخول</h2>

  <?php if (!empty($error)): ?>
    <p style="color:red; margin-bottom:10px;"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form action="login.php" method="POST">
    <input type="email" name="email" placeholder="البريد الإلكتروني" required>
    <input type="password" name="password" placeholder="كلمة المرور" required>
    <button type="submit">دخول</button>
  </form>

  <p>ليس لديك حساب؟ <a href="register.php">إنشاء حساب</a></p>
</div>

</body>
</html>
