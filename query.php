<?php
session_start();
require "includes/db.php";

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'patient'){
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
<title>واجهة الاستعلامات - المنصة الطبية</title>
<link rel="stylesheet" href="styles11.css">
<style>
body { font-family: "Cairo", sans-serif; background: #f4f8fb; margin:0; padding:0; }
.navbar { background:#fff; padding:14px 28px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #e3eaf0; }
.logo { font-weight:700; color:#0d6efd; font-size:20px; }
.navbar a { margin-left:16px; text-decoration:none; color:#2c3e50; font-weight:600; }
.navbar a:hover { color:#0d6efd; }
.btn { background:#0d6efd; color:#fff; padding:10px 18px; border-radius:6px; text-decoration:none; }
.container { width:90%; max-width:900px; margin:30px auto; background:#fff; padding:20px; border-radius:12px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
h2 { text-align:center; margin-bottom:20px; color:#0d6efd; }
input { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; margin-bottom:10px; }
button { width:100%; padding:12px; background:#0d6efd; color:#fff; border:none; border-radius:6px; cursor:pointer; margin-top:10px; font-size:16px; }
button:hover { background:#0056b3; }
.results { margin-top:25px; }
.card { background:#fafafa; padding:15px; border-radius:10px; border:1px solid #ddd; margin-bottom:12px; }
.card span { font-weight:600; }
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
        <a href="results.php">النتائج</a>
        <a href="prescriptions.php">الوصفات الطبية</a>
        <a href="dashboard.php" class="btn">لوحة التحكم</a>
    </nav>
</header>

<div class="container">
    <h2>واجهة الاستعلامات</h2>

    <input type="text" id="searchInput" placeholder="اكتب كلمة البحث هنا...">
    <button onclick="performSearch()">بحث</button>

    <div class="results" id="resultsBox">لم يتم تنفيذ أي بحث بعد.</div>
</div>

<script>
async function performSearch() {
    const keyword = document.getElementById("searchInput").value.trim();
    const box = document.getElementById("resultsBox");

    if (!keyword) {
        box.innerHTML = "❗ الرجاء إدخال كلمة بحث.";
        return;
    }

    try {
        const response = await fetch(`query_ajax.php?keyword=${encodeURIComponent(keyword)}`);
        const results = await response.json();

        if(results.error){
            box.innerHTML = `❌ ${results.error}`;
            return;
        }

        if(!results.length){
            box.innerHTML = "❌ لا توجد نتائج مطابقة.";
            return;
        }

        box.innerHTML = results.map(r => {
            switch(r.type){
                case 'appointment':
                    return `<div class="card">📅 موعد: <span>${r.date}</span> - الحالة: <span>${r.status}</span></div>`;
                case 'result':
                    return `<div class="card">🧪 نتيجة: <span>${r.title}</span> - ${r.notes} - ${r.created_at}</div>`;
                case 'prescription':
                    return `<div class="card">💊 وصفة: <span>${r.medicines}</span> - ${r.notes} - ${r.created_at}</div>`;
                case 'query':
                    return `<div class="card">📝 استعلام: <span>${r.keyword}</span> - النوع: ${r.query_type} - ${r.created_at}</div>`;
            }
        }).join("");

    } catch(err) {
        console.error(err);
        box.innerHTML = "❌ حدث خطأ أثناء البحث.";
    }
}
</script>

</body>
</html>
