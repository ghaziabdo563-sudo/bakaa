<?php
session_start();
require "includes/db.php";

$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<title>الصيدليات - المنصة الطبية</title>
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
      <a href="dashboard.php" class="btn">لوحة التحكم</a>
    <?php else: ?>
      <a href="login.php" class="btn">تسجيل الدخول</a>
    <?php endif; ?>
  </nav>
</header>

<h2 style="text-align:center;margin-top:15px">الصيدليات المتاحة</h2>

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

<div id="pharmList" class="doctor-container"></div>

<script>
async function loadPharmacies() {
    const container = document.getElementById("pharmList");

    try {
        const response = await fetch("pharmacies_ajax.php");
        const pharmacies = await response.json();

        if (pharmacies.length === 0) {
            container.innerHTML = "<p>لا توجد صيدليات متاحة حالياً</p>";
            return;
        }

        container.innerHTML = pharmacies.map(pharm => `
            <div class="doctor-card">
                <h3>${pharm.name}</h3>
                <p>📍 الموقع: ${pharm.location}</p>
                <p>📞 الهاتف: ${pharm.phone}</p>
                <input type="datetime-local" id="date-${pharm.id}">
                <button onclick="bookPharmacy(${pharm.id})">حجز</button>
            </div>
        `).join('');

    } catch {
        container.innerHTML = "حدث خطأ أثناء تحميل الصيدليات";
    }
}

async function bookPharmacy(id) {
    <?php if(!$user): ?>
        showMessage("❌ يجب تسجيل الدخول أولاً للحجز", false);
        return;
    <?php endif; ?>

    const date = document.getElementById(`date-${id}`).value;

    if (!date) {
        showMessage("❌ الرجاء اختيار تاريخ ووقت الحجز", false);
        return;
    }

    try {
        const response = await fetch("book_pharmacy.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ pharmacy_id: id, date })
        });

        const result = await response.json();

        if (result.success) {
            showMessage("✅ تم تأكيد حجز الصيدلية بنجاح، سيتم التواصل معك قريبًا", true);
            document.getElementById(`date-${id}`).value = "";
        } else {
            showMessage("❌ " + result.message, false);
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

loadPharmacies();
</script>
</body>
</html>
