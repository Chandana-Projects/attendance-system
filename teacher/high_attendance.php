<?php
session_start();
include '../backend/config.php';

if (!isset($_SESSION['teacher'])) {
    header("Location: ../frontend/index.html");
    exit();
}

$subject = $_SESSION['subject'];

// FETCH HIGH ATTENDANCE
$result = $conn->query("
    SELECT name, percentage 
    FROM student_attendance_summary
    WHERE subject='$subject' AND percentage >= 75
    ORDER BY percentage DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>High Attendance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        margin: 0;
        padding: 0;
        background: url('../frontend/images/bg.jpg') no-repeat center center fixed;
        background-size: cover;
    }

    .overlay {
        background: rgba(0,0,0,0.8);
        min-height: 100vh;
        padding: 20px;
        color: white;
    }

    .search-box {
        margin-bottom: 20px;
    }

    table {
        background: rgba(255,255,255,0.1);
    }
    </style>
</head>

<body>

<div class="overlay">

    <h2>High Attendance - <?php echo $subject; ?></h2>

    <!-- 🔍 SEARCH BAR -->
    <input type="text" id="search" class="form-control search-box" placeholder="Search student...">

    <table class="table table-bordered text-white text-center">
        <tr>
            <th>Student Name</th>
            <th>Percentage</th>
        </tr>

        <?php if ($result && $result->num_rows > 0) { ?>
            <?php while($row = $result->fetch_assoc()) { ?>
                <tr class="student-row table-success">
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo round($row['percentage'],2); ?>%</td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="2">No high attendance students</td>
            </tr>
        <?php } ?>

    </table>

</div>

<!-- 🔍 SEARCH SCRIPT -->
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