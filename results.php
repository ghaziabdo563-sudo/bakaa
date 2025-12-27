<?php
session_start();
require "includes/db.php";

// التأكد من تسجيل الدخول
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>نتائج الفحوصات - المنصة الطبية</title>
<link rel="stylesheet" href="styles11.css">
<style>
body { font-family:"Cairo", sans-serif; background:#f4f8fb; margin:0; padding:0; }
.navbar { background:#fff; padding:14px 28px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #e3eaf0; }
.logo { font-weight:700; color:#0d6efd; font-size:20px; }
.nav-link { margin-left:16px; text-decoration:none; color:#2c3e50; font-weight:600; }
.nav-link:hover { color:#0d6efd; }
.btn { background:#0d6efd; color:#fff; padding:10px 18px; border-radius:6px; text-decoration:none; }
.container { width:90%; max-width:900px; margin:30px auto; background:#fff; padding:20px; border-radius:12px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
.card { background:#fafafa; padding:15px; margin-bottom:20px; border-radius:10px; border:1px solid #ddd; }
h2 { text-align:center; margin-bottom:20px; color:#0d6efd; }
input, select, textarea, button { width:100%; padding:10px; margin-bottom:10px; border-radius:6px; border:1px solid #ccc; }
button { background:#0d6efd; color:#fff; border:none; cursor:pointer; }
button:hover { background:#0056b3; }
.app-list { list-style:none; padding:0; }
.app-list li { padding:8px; border-bottom:1px solid #eee; }
</style>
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
</nav>

</header>

<main class="container">
    <h2>نتائج الفحوصات</h2>

    <?php if($user['role'] === 'lab'): ?>
    <div class="card">
        <h3>رفع نتيجة جديدة</h3>
        <form id="resultForm" onsubmit="event.preventDefault(); uploadResult();">
            <label>اختر المريض</label>
            <select id="resultPatient" required></select>
            
            <label>اختر المعمل</label>
            <select id="resultLab" required></select>
            
            <input type="text" id="resultTitle" placeholder="عنوان النتيجة" required />
            <textarea id="resultNotes" placeholder="ملاحظات/قيمة النتيجة" required></textarea>
            <button type="submit">رفع النتيجة</button>
        </form>
    </div>
    <?php endif; ?>

    <div class="card">
        <h3>النتائج المحفوظة</h3>
        <ul id="resultsList" class="app-list"></ul>
    </div>
</main>

<script>
// تحميل المرضى
async function loadPatients() {
    try {
        const res = await fetch('patients_ajax.php');
        const patients = await res.json();
        document.getElementById('resultPatient').innerHTML = patients.map(p => `<option value="${p.id}">${p.name}</option>`).join('');
    } catch(err) {
        console.error(err);
        alert("❌ حدث خطأ أثناء تحميل المرضى");
    }
}

// تحميل المختبرات
async function loadLabs() {
    try {
        const res = await fetch('labs_ajax.php');
        const labs = await res.json();
        document.getElementById('resultLab').innerHTML = labs.map(l => `<option value="${l.id}">${l.name}</option>`).join('');
    } catch(err) {
        console.error(err);
        alert("❌ حدث خطأ أثناء تحميل المعامل");
    }
}

// تحميل النتائج
async function loadResults() {
    try {
        const res = await fetch('results_ajax.php');
        const results = await res.json();
        const list = document.getElementById('resultsList');
        list.innerHTML = results.length
            ? results.map(r => `<li><b>${r.patient_name}</b> - ${r.lab_name}: ${r.title} - ${r.notes} (${r.created_at})</li>`).join('')
            : '<li>لا توجد نتائج بعد.</li>';
    } catch(err) {
        console.error(err);
        document.getElementById('resultsList').innerHTML = '<li>❌ حدث خطأ أثناء تحميل النتائج</li>';
    }
}

// رفع نتيجة جديدة
async function uploadResult() {
    const patient = document.getElementById('resultPatient').value;
    const lab = document.getElementById('resultLab').value;
    const title = document.getElementById('resultTitle').value.trim();
    const notes = document.getElementById('resultNotes').value.trim();

    if(!patient || !lab || !title || !notes){
        alert("❌ الرجاء تعبئة كل الحقول");
        return;
    }

    try {
        const res = await fetch('create_result.php', {
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body: JSON.stringify({patient, lab, title, notes})
        });
        const data = await res.json();
        if(data.success){
            alert('✅ تم رفع النتيجة بنجاح');
            document.getElementById('resultForm').reset();
            loadResults();
        } else {
            alert(`❌ ${data.message || 'حدث خطأ أثناء الرفع'}`);
        }
    } catch(err) {
        console.error(err);
        alert("❌ حدث خطأ أثناء الرفع");
    }
}

// التحميل عند بدء الصفحة
<?php if($user['role'] === 'lab'): ?>
loadPatients();
loadLabs();
<?php endif; ?>
loadResults();
</script>

</body>
</html>
