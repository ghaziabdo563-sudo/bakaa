<?php
require "db.php";
$patient = $_POST['patient_id'];
$doctor  = $_POST['doctor_id'];
$date    = $_POST['date'];

$conn->query("INSERT INTO appointments(patient_id,doctor_id,appointment_date)
VALUES('$patient','$doctor','$date')");
