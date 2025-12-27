<?php
session_start();
require "includes/db.php";

$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<title>المعامل - المنصة الطبية</title>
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
    <a href="dashboard.php" class="btn">لوحة التحكم</a>
    <a href="prescriptions.php">الوصفات الطبية</a>

    <?php if($user): ?>
     
      <a href="login.php" class="btn">تسجيل الدخول</a>
    <?php endif; ?>
  </nav>
</header>

<h2 style="text-align:center;margin-top:15px">المعامل المتاحة</h2>

<div id="confirmBox" style="
    display:none;
    max-width:500px;
    margin:15px auto;
    padding:15px;
    background:#e7fff0;
    border:1px solid #2ecc71;
    border-radius:8px;
    text-align:center;
    color:#155724;
    font-weight:bold;">
</div>

<div id="labList" class="doctor-container"></div>

<script>
async function loadLabs() {
    const container = document.getElementById("labList");

    try {
        const response = await fetch("labs_ajax.php");
        const labs = await response.json();

        if (labs.length === 0) {
            container.innerHTML = "<p>لا توجد معامل متاحة حالياً</p>";
            return;
        }

        container.innerHTML = labs.map(lab => `
            <div class="doctor-card">
                <h3>${lab.name}</h3>
                <p>📍 الموقع: ${lab.location}</p>
                <p>📞 الهاتف: ${lab.phone}</p>
                <input type="date" id="date-${lab.id}">
                <button onclick="bookLab(${lab.id})">حجز موعد</button>
            </div>
        `).join('');

    } catch {
        container.innerHTML = "حدث خطأ أثناء تحميل المعامل";
    }
}

async function bookLab(id) {
    <?php if(!$user): ?>
        showMessage("❌ يجب تسجيل الدخول أولاً للحجز", false);
        return;
    <?php endif; ?>

    const date = document.getElementById(`date-${id}`).value;

    if (!date) {
        showMessage("❌ الرجاء اختيار تاريخ الحجز", false);
        return;
    }

    try {
        const response = await fetch("book_lab.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ lab_id: id, date })
        });

        const result = await response.json();

        if (result.success) {
            showMessage("✅ تم تأكيد حجز المعمل بنجاح، سيتم التواصل معك قريبًا", true);
            document.getElementById(`date-${id}`).value = "";
        } else {
            showMessage("❌ " + result.error, false);
        }

    } catch (e) {
        showMessage("❌ فشل الاتصال بالخادم", false);
    }
}

function showMessage(text, success) {
    const box = document.getElementById("confirmBox");
    box.style.display = "block";
    box.style.background = success ? "#e7fff0" : "#ffe8e8";
    box.style.border = success ? "1px solid #2ecc71" : "1px solid #e74c3c";
    box.style.color = success ? "#155724" : "#721c24";
    box.innerHTML = text;
}

loadLabs();
</script>

</body>
</html>
