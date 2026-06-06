<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../backend/config.php';

$result = $conn->query("
    SELECT id, name, subject, percentage 
    FROM student_attendance_summary
    WHERE percentage < 75
    ORDER BY subject, percentage ASC
");

if (!$result) {
    die("Query Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Low Attendance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        margin: 0;
        padding: 0;
        background: url('../frontend/images/bg.jpg') no-repeat center center fixed;
        background-size: cover;
    }

    .overlay {
        background: rgba(0,0,0,0.85);
        min-height: 100vh;
        padding: 30px;
        color: white;
    }

    table {
        background: rgba(255,255,255,0.1);
    }

    .search-box {
        margin-bottom: 20px;
    }

    .no-data {
        text-align: center;
        font-size: 18px;
        padding: 20px;
    }
    </style>
</head>

<body>

<div class="overlay">

<h2 class="mb-4">Low Attendance (All Subjects<75%)</h2>

<input type="text" id="search" class="form-control search-box" placeholder="Search student or subject...">

<table class="table table-bordered text-white text-center">
    
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Subject</th>
            <th>Percentage</th>
        </tr>
    </thead>

    <tbody>
    <?php if ($result->num_rows > 0) { ?>
        <?php while($row = $result->fetch_assoc()) { ?>
            <tr class="student-row table-danger">
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['subject']; ?></td>
                <td><?php echo round($row['percentage'],2); ?>%</td>
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="4" class="no-data">No low attendance students found</td>
        </tr>
    <?php } ?>
    </tbody>

</table>

</div>

<script>
document.getElementById("search").addEventListener("keyup", function() {

    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll(".student-row");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(value) ? "" : "none";
    });

});
</script>

</body>
</html>