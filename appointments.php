<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'patient') {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>المواعيد - المنصة الطبية</title>
  <link rel="stylesheet" href="styles11.css" />
</head>
<body>

<header class="navbar">
  <h1 class="logo">المنصة الطبية</h1>
  <div class="page-bg">
  <nav>
  <a href="index.php" class="nav-link">الرئيسية</a>
  <a href="doctors.php" class="nav-link">الأطباء</a>
  <a href="labs.php" class="nav-link">المعامل</a>
  <a href="pharmacies.php" class="nav-link">الصيدليات</a>
  <a href="query.php" class="nav-link">الاستعلامات</a>
  <a href="prescriptions.php">الوصفات الطبية</a>

  <?php if(isset($_SESSION['user'])): ?>
    <a href="dashboard.php" class="btn">لوحة التحكم</a>
  <?php else: ?>
    <a href="login.php" class="btn">تسجيل الدخول</a>
  <?php endif; ?>
</nav>

</header>

<main style="padding:20px">
  <h1 style="text-align:center">مواعيدك</h1>
  <div id="appointmentsList" style="max-width:900px;margin:12px auto"></div>
</main>

<script src="app.js"></script>
</body>
</html>
