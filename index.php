<?php
session_start();
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>المنصة الطبية - الرئيسية</title>
  <link rel="stylesheet" href="styles11.css">
</head>
<body>

<header class="navbar">
  <h1 class="logo">المنصة الطبية</h1>
 
  <nav>
    <a href="index.php">الرئيسية</a>
    <a href="doctors.php">الأطباء</a>
    <a href="labs.php">المعامل</a>
    <a href="pharmacies.php">الصيدليات</a>
    <a href="query.php">الاستعلامات</a>
    <a href="results.php">النتائج</a> <!-- هذا هو رابط صفحة النتائج -->
    <a href="prescriptions.php">الوصفات الطبية</a>


  <?php if(isset($_SESSION['user'])): ?>
    
    <a href="login.php" class="btn">تسجيل الدخول</a>
  <?php endif; ?>
</nav>

    <?php if ($user): ?>
        <a href="dashboard.php" class="btn">لوحة التحكم</a>
        <a href="logout.php" class="btn outline">خروج</a>
    <?php else: ?>
        <a href="login.html" class="btn">تسجيل الدخول</a>
    <?php endif; ?>
  </nav>
</header>

<main>
  <section class="hero">
    <div class="hero-inner">
      <h2>أطباؤك وفحوصاتك وأدويتك في مكان واحد</h2>

      <div class="hero-actions">
        <?php if (!$user): ?>
          <a href="register.php" class="btn hero-btn">إنشاء حساب</a>
        <?php endif; ?>
        <a href="doctors.php" class="btn outline">عرض الأطباء</a>
      </div>
    </div>
  </section>

  <section class="services">
    <div class="service-card">
      <h3>الأطباء</h3>
      <p>ابحث عن طبيب واحجز موعدًا بسرعة.</p>
    </div>
    <div class="service-card">
      <h3>المعامل</h3>
      <p>اطلب فحوصاتك ورفع النتائج محلياً.</p>
    </div>
    <div class="service-card">
      <h3>الصيدليات</h3>
      <p>سجل طلب دواء واحصل على معلومات الصيدليات القريبة.</p>
    </div>
  </section>
</main>

<footer>
  <p>© 2025 المنصة الطبية — مشروع تخرج</p>
</footer>

</body>
</html>
