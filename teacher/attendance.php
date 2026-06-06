<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "teacher") {
    header("Location: ../frontend/index.html");
    exit();
}
?>
<?php include '../backend/config.php'; ?>

<h2>Attendance</h2>
<input type="text" id="search" class="form-control mb-3" placeholder="Search student...">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
<table class="table table-bordered table-striped">
<tr>
<th>Name</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php
while($row = $res->fetch_assoc()) {
$color = ($row['status'] == "Present") ? "green" : "red";
$bg = ($row['status'] == "Absent") ? "#f8d7da" : "";
    echo "<tr>
        <td>{$row['first_name']}</td>
        <td style='color:$color'>{$row['status']}</td>
        <td>{$row['date']}</td>
    </tr>";
}
?>
</table>