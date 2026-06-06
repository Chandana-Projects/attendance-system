<?php include '../backend/config.php'; ?>

<h2>Classes</h2>

<?php
$res = $conn->query("SELECT DISTINCT class FROM students");

while($row = $res->fetch_assoc()) {
    echo $row['class']."<br>";
}
?>