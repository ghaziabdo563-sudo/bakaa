<?php
session_start();
require "includes/db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'patient') {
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
<title>لوحة المريض - المنصة الطبية</title>
<link rel="stylesheet" href="styles11.css">
<style>
body { font-family:"Cairo",sans-serif; background:#f4f8fb; margin:0; padding:0; }
.navbar { background:#fff; padding:14px 28px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #e3eaf0; }
.logo { font-weight:700; color:#0d6efd; font-size:20px; }
.nav-link { margin-left:16px; text-decoration:none; color:#2c3e50; font-weight:600; }
.nav-link:hover { color:#0d6efd; }
.btn { background:#0d6efd; color:#fff; padding:10px 18px; border-radius:6px; text-decoration:none; }
.container { width:90%; max-width:1100px; margin:30px auto; }
.card { padding:15px; border:1px solid #ccc; border-radius:10px; background:#fff; width:250px; text-align:center; margin:10px; box-shadow:0 0 8px rgba(0,0,0,0.05); }
.cards { display:flex; flex-wrap:wrap; justify-content:center; gap:15px; }
input, select, button { padding:8px; margin-top:6px; border-radius:6px; border:1px solid #ccc; }
button { background:#0d6efd; color:#fff; border:none; cursor:pointer; }
button:hover { background:#0056b3; }
.results { margin-top:25px; background:#fafafa; padding:15px; border-radius:10px; border:1px solid #ddd; min-height:50px; }
.result-item { margin-bottom:12px; padding:10px; border-bottom:1px solid #ddd; }
.result-item:last-child { border-bottom:none; }
.result-item span { font-weight:600; }
.no-results { text-align:center; color:#e74c3c; font-weight:bold; }
h2 { color:#0d6efd; text-align:center; margin-top:20px; }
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
    <a href="prescriptions.php">الوصفات الطبية</a>
</nav>

</header>

<div class="container">

<h2>الأطباء المتاحون</h2>
<div id="doctorList" class="cards"></div>

<h2>المعامل المتاحة</h2>
<div id="labList" class="cards"></div>

<h2>الصيدليات المتاحة</h2>
<div id="pharmList" class="cards"></div>

<h2>واجهة الاستعلامات</h2>
<div>
    <select id="queryType">
        <option value="appointment">المواعيد</option>
        <option value="result">نتائج الفحوصات</option>
        <option value="prescription">الوصفات الطبية</option>
    </select>
    <input type="text" id="searchInput" placeholder="اكتب هنا...">
    <button onclick="performSearch()">بحث</button>
</div>
<div class="results" id="resultsBox">لم يتم تنفيذ أي بحث بعد.</div>

</div>

<script>
// ======== تحميل الأطباء ========
async function loadDoctors() {
    const container = document.getElementById("doctorList");
    try {
        const res = await fetch('get_doctors.php');
        const doctors = await res.json();
        if(doctors.error) { container.innerHTML = doctors.error; return; }

        container.innerHTML = doctors.map(d => `
            <div class="card">
                <h3>${d.name}</h3>
                <p>التخصص: ${d.specialty}</p>
                <input type="datetime-local" id="date-doctor-${d.id}">
                <button onclick="bookDoctor(${d.id})">حجز</button>
            </div>
        `).join('');

    } catch(err) { console.error(err); container.innerHTML = "❌ حدث خطأ أثناء تحميل الأطباء."; }
}

async function bookDoctor(id){
    const date = document.getElementById(`date-doctor-${id}`).value;
    if(!date){ alert("❌ اختر التاريخ والوقت"); return; }

    try {
        const res = await fetch('book_appointment.php', {
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body:JSON.stringify({doctor_id:id,date})
        });
        const result = await res.json();
        alert(result.success ? "✅ تم الحجز بنجاح" : `❌ ${result.message}`);
    } catch(e){ console.error(e); alert("❌ حدث خطأ أثناء الحجز"); }
}

// ======== تحميل المعامل ========
async function loadLabs() {
    const container = document.getElementById("labList");
    try {
        const res = await fetch('labs_ajax.php');
        const labs = await res.json();
        container.innerHTML = labs.length ? labs.map(l => `
            <div class="card">
                <h3>${l.name}</h3>
                <p>الموقع: ${l.location}</p>
                <p>الهاتف: ${l.phone}</p>
                <input type="datetime-local" id="date-lab-${l.id}">
                <button onclick="bookLab(${l.id})">حجز</button>
            </div>
        `).join('') : "<p class='no-results'>لا توجد معامل متاحة.</p>";
    } catch(e){ console.error(e); container.innerHTML = "❌ حدث خطأ أثناء تحميل المعامل."; }
}

async function bookLab(id){
    const date = document.getElementById(`date-lab-${id}`).value;
    if(!date){ alert("❌ اختر التاريخ والوقت"); return; }

    try {
        const res = await fetch('book_lab.php', {
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body:JSON.stringify({lab_id:id,date})
        });
        const result = await res.json();
        alert(result.success ? "✅ تم الحجز بنجاح" : `❌ ${result.message}`);
    } catch(e){ console.error(e); alert("❌ حدث خطأ أثناء الحجز"); }
}

// ======== تحميل الصيدليات ========
async function loadPharmacies() {
    const container = document.getElementById("pharmList");
    try {
        const res = await fetch('pharmacies_ajax.php');
        const pharm = await res.json();
        container.innerHTML = pharm.length ? pharm.map(p => `
            <div class="card">
                <h3>${p.name}</h3>
                <p>الموقع: ${p.location}</p>
                <p>الهاتف: ${p.phone}</p>
                <input type="datetime-local" id="date-pharm-${p.id}">
                <button onclick="bookPharmacy(${p.id})">حجز</button>
            </div>
        `).join('') : "<p class='no-results'>لا توجد صيدليات متاحة.</p>";
    } catch(e){ console.error(e); container.innerHTML = "❌ حدث خطأ أثناء تحميل الصيدليات."; }
}

async function bookPharmacy(id){
    const date = document.getElementById(`date-pharm-${id}`).value;
    if(!date){ alert("❌ اختر التاريخ والوقت"); return; }

    try {
        const res = await fetch('book_pharmacy.php', {
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body:JSON.stringify({pharmacy_id:id,date})
        });
        const result = await res.json();
        alert(result.success ? "✅ تم الحجز بنجاح" : `❌ ${result.message}`);
    } catch(e){ console.error(e); alert("❌ حدث خطأ أثناء الحجز"); }
}

// ======== الاستعلامات ========
async function performSearch() {
    const type = document.getElementById("queryType").value;
    const keyword = document.getElementById("searchInput").value.trim();
    const box = document.getElementById("resultsBox");

    if(!keyword){ box.innerHTML = '<p class="no-results">❗ الرجاء إدخال كلمة بحث.</p>'; return; }
    box.innerHTML = '⏳ جاري البحث...';

    try {
        const res = await fetch(`query_ajax.php?type=${type}&keyword=${encodeURIComponent(keyword)}`);
        const data = await res.json();
        if(!data.length){ box.innerHTML = '<p class="no-results">❌ لا توجد نتائج مطابقة.</p>'; return; }

        box.innerHTML = data.map(item=>{
            if(type==="appointment")
                return `<div class="result-item">
                    <span>📅 التاريخ:</span> ${item.appointment_date}<br>
                    <span>الدكتور:</span> ${item.doctor_name}<br>
                    <span>التخصص:</span> ${item.specialty}<br>
                    <span>الحالة:</span> ${item.status}
                </div>`;
            if(type==="result")
                return `<div class="result-item">
                    <span>🧪 الفحص:</span> ${item.title}<br>
                    <span>المعمل:</span> ${item.lab_name}<br>
                    <span>ملاحظات:</span> ${item.notes}<br>
                    <span>تاريخ الإنشاء:</span> ${item.created_at}
                </div>`;
            if(type==="prescription")
                return `<div class="result-item">
                    <span>💊 الأدوية:</span> ${item.medicines}<br>
                    <span>الدكتور:</span> ${item.doctor_name}<br>
                    <span>ملاحظات:</span> ${item.notes}<br>
                    <span>تاريخ الإنشاء:</span> ${item.created_at}
                </div>`;
        }).join("");

    } catch(e){ console.error(e); box.innerHTML = '<p class="no-results">❌ حدث خطأ أثناء البحث.</p>'; }
}

// ======== تحميل البيانات عند فتح الصفحة ========
loadDoctors();
loadLabs();
loadPharmacies();
</script>

</body>
</html>
