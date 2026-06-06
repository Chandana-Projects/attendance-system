<?php include '../backend/config.php'; ?>

<h2>Sessions (Dates)</h2>

<?php
$res = $conn->query("SELECT DISTINCT date FROM attendance");

while($row = $res->fetch_assoc()) {
    echo $row['date']."<br>";
}
?>