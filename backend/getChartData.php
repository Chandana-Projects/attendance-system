<?php
include 'config.php';

$present = $conn->query("SELECT * FROM attendance WHERE status='Present'")->num_rows;
$absent = $conn->query("SELECT * FROM attendance WHERE status='Absent'")->num_rows;

echo json_encode([
    "present" => $present,
    "absent" => $absent
]);
?>