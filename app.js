function login() {
  fetch("api/login.php", {
    method: "POST",
    headers: {"Content-Type": "application/json"},
    body: JSON.stringify({
      email: logEmail.value,
      password: logPass.value
    })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      window.location.href = "index.php";
    } else {
      alert("بيانات الدخول غير صحيحة");
    }
  });
}
function login() {
  fetch("api/login.php", {
    method: "POST",
    headers: {"Content-Type":"application/json"},
    body: JSON.stringify({
      email: logEmail.value,
      password: logPass.value
    })
  })
  .then(r => r.json())
  .then(d => {
    if (d.success) {
      // ✅ تحويل إلى الصفحة الرئيسية
      window.location.href = "index.php";
    } else {
      alert("بيانات الدخول غير صحيحة");
    }
  });
}
async function bookAppointment(doctorId, date) {
  const response = await fetch("book_appointment.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ doctor_id: doctorId, date: date })
  });
  const result = await response.json();
  if (result.success) {
      alert("تم حجز الموعد بنجاح!");
  } else {
      alert(result.message || "حدث خطأ");
  }
}
