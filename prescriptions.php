<?php
session_start();
require "includes/db.php";

// السماح فقط للأطباء
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'doctor') {
    die("غير مصرح بالدخول");
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الوصفات الطبية</title>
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
    <a href="results.php">النتائج</a>
    <a href="dashboard.php" class="btn">لوحة التحكم</a>
  </nav>
</header>

<main class="container">
<h2 style="text-align:center">الوصفات الطبية</h2>

<div class="card">
<h3>إنشاء أو تعديل وصفة</h3>

<form id="presForm">
  <input type="hidden" id="presId">
  <select id="presPatient" required></select>
  <input id="presMeds" placeholder="الأدوية" required>
  <textarea id="presNotes" placeholder="ملاحظات الطبيب"></textarea>
  <button type="submit">حفظ الوصفة</button>
  <button type="button" id="cancelEdit" style="display:none;">إلغاء التعديل</button>
</form>

<h3>قائمة الوصفات</h3>
<ul id="presList"></ul>
</div>
</main>

<script>
// تحميل المرضى
async function loadPatients() {
    const res = await fetch('patients_ajax.php?refresh=' + new Date().getTime());
    const data = await res.json();
    document.getElementById('presPatient').innerHTML =
        data.map(p => `<option value="${p.id}">${p.name}</option>`).join('');
}

// تحميل الوصفات
async function loadPrescriptions() {
    const list = document.getElementById('presList');
    list.innerHTML = '<li>⏳ جاري تحميل الوصفات...</li>';

    try {
        const res = await fetch('prescriptions_ajax.php?ts=' + Date.now(), { cache: "no-store" });
        const data = await res.json();

        if(!data.success){
            list.innerHTML = `<li>❌ ${data.message}</li>`;
            return;
        }

        if(data.data.length === 0){
            list.innerHTML = '<li>لا توجد وصفات بعد</li>';
            return;
        }

        list.innerHTML = '';
        data.data.forEach(p => {
            const li = document.createElement('li');
            li.innerHTML = `<b>${p.patient_name}</b> : ${p.medicines} — ${p.notes} 
            <button onclick="editPrescription(${p.id}, '${p.patient_name}', '${encodeURIComponent(p.medicines)}', '${encodeURIComponent(p.notes)}')">✏️ تعديل</button>
            <button onclick="deletePrescription(${p.id})">🗑️ حذف</button>`;
            list.appendChild(li);
        });

    } catch(e) {
        list.innerHTML = '<li>❌ فشل تحميل الوصفات</li>';
        console.error(e);
    }
}

// حفظ وصفة جديدة
async function createPrescription(event) {
    event.preventDefault();

    const id      = document.getElementById('presId').value;
    const patient = document.getElementById('presPatient').value;
    const meds    = document.getElementById('presMeds').value;
    const notes   = document.getElementById('presNotes').value;

    const url = id ? 'update_prescription.php' : 'create_prescription.php';
    const bodyData = id ? {id, patient, meds, notes} : {patient, meds, notes};

    try {
        const res = await fetch(url, {
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body: JSON.stringify(bodyData)
        });

        const data = await res.json();

        if(data.success){
            alert('✅ تم حفظ الوصفة بنجاح');
            document.getElementById('presForm').reset();
            document.getElementById('presId').value = '';
            document.getElementById('cancelEdit').style.display = 'none';
            loadPrescriptions(); 
        } else {
            alert('❌ ' + data.message);
        }

    } catch(e) {
        alert('❌ حدث خطأ أثناء الحفظ');
        console.error(e);
    }
}

// التعديل
function editPrescription(id, patient_name, meds, notes) {
    document.getElementById('presId').value = id;
    const select = document.getElementById('presPatient');
    select.value = Array.from(select.options).find(o => o.text === patient_name).value;
    document.getElementById('presMeds').value = decodeURIComponent(meds);
    document.getElementById('presNotes').value = decodeURIComponent(notes);
    document.getElementById('cancelEdit').style.display = 'inline-block';
}

// إلغاء التعديل
document.getElementById('cancelEdit').addEventListener('click', () => {
    document.getElementById('presForm').reset();
    document.getElementById('presId').value = '';
    document.getElementById('cancelEdit').style.display = 'none';
});

// الحذف
async function deletePrescription(id) {
    if(!confirm('هل أنت متأكد من حذف هذه الوصفة؟')) return;

    try {
        const res = await fetch('delete_prescription.php', {
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body: JSON.stringify({id})
        });
        const data = await res.json();

        if(data.success){
            alert('✅ تم حذف الوصفة');
            loadPrescriptions();
        } else {
            alert('❌ ' + data.message);
        }
    } catch(e){
        alert('❌ حدث خطأ أثناء الحذف');
        console.error(e);
    }
}

document.getElementById('presForm').addEventListener('submit', createPrescription);
loadPatients();
loadPrescriptions();
</script>

</body>
</html>
