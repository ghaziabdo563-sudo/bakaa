<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit;
}

$to = $_GET['to'] ?? 'dashboard.php';
header("Location: $to");
exit;
