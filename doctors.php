<?php
session_start();
require __DIR__ . "/includes/db.php";

$user = $_SESSION['user'] ?? null;
if (!$user) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<title>الأطباء - المنصة الطبية</title>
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
</nav>

</header>

<h2 style="text-align:center;margin-top:15px">الأطباء المتوفرون</h2>

<!-- صندوق رسالة التأكيد -->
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

<div id="doctorList" class="doctor-container"></div>

<script>
async function loadDoctors() {
    const container = document.getElementById("doctorList");

    try {
        const response = await fetch("get_doctors.php");
        const doctors = await response.json();

        if (doctors.length === 0) {
            container.innerHTML = "<p>لا يوجد أطباء متوفرون حالياً</p>";
            return;
        }

        container.innerHTML = doctors.map(doc => `
            <div class="doctor-card">
                <h3>${doc.name}</h3>
                <p>🩺 التخصص: ${doc.specialty}</p>
                <input type="datetime-local" id="date-${doc.id}">
                <button onclick="bookDoctor(${doc.id})">حجز موعد</button>
            </div>
        `).join('');
    } catch {
        container.innerHTML = "حدث خطأ أثناء تحميل الأطباء";
    }
}

async function bookDoctor(id) {
    const date = document.getElementById(`date-${id}`).value;
    const box = document.getElementById("confirmBox");

    if (!date) {
        showMessage("❌ الرجاء اختيار تاريخ ووقت الحجز", false);
        return;
    }

    const response = await fetch("book_appointment.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ doctor_id: id, date })
    });

    const result = await response.json();

    if (result.success) {
        showMessage("✅ تم تأكيد الحجز بنجاح، سيتم التواصل معك قريبًا", true);
        document.getElementById(`date-${id}`).value = "";
    } else {
        showMessage("❌ " + result.message, false);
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

loadDoctors();
</script>

</body>
</html>
