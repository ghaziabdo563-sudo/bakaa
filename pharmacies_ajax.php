<?php
header("Content-Type: application/json; charset=UTF-8");
require "includes/db.php";

$stmt = $pdo->query("SELECT id, name, location, phone FROM pharmacies");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
