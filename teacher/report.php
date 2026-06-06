<?php
session_start();
include '../backend/config.php';

// CHECK LOGIN
if (!isset($_SESSION['teacher'])) {
    header("Location: ../frontend/index.html");
    exit();
}

// GET SUBJECT FROM SESSION
$subject = $_SESSION['subject'] ?? '';
$studentData = null;
$error = "";

// ================= GET REPORT =================
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // DEBUG (you can remove later)
    echo "<h4 style='color:red;'>Subject from session: $subject</h4>";
    echo "<h4 style='color:red;'>Clicked Student ID: $id</h4>";

    // GET STUDENT NAME
    $student = $conn->query("SELECT name FROM students WHERE id='$id'")->fetch_assoc();

    // ✅ SUBJECT-WISE QUERY (FIXED)
   $data = null;

$result = $conn->query("
    SELECT subject, total_classes, attended_classes, percentage
    FROM student_attendance_summary
    WHERE id='$id'
");

while($row = $result->fetch_assoc()) {

    if (strtolower(trim($row['subject'])) == strtolower(trim($subject))) {
        $data = $row;
        break;
    }
}

    if ($data && $student) {

        $total = $data['total_classes'];
        $present = $data['attended_classes'];
        $absent = $total - $present;

        $studentData = [
            'name' => $student['name'],
            'subject' => $data['subject'],
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'percentage' => $data['percentage']
        ];

    } else {
        $error = "No attendance data found for this student in subject: $subject";
    }
}

// ================= STUDENT LIST =================
$students = $conn->query("
    SELECT DISTINCT s.id, s.name
    FROM students s
    JOIN student_attendance_summary sa ON s.id = sa.id
    WHERE TRIM(UPPER(sa.subject)) = TRIM(UPPER('$subject'))
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: url('../frontend/images/bg.jpg') no-repeat center center fixed;
    background-size: cover;
}
.overlay {
    background: rgba(0,0,0,0.8);
    min-height: 100vh;
    padding: 20px;
    color: white;
}
.report-box {
    background: white;
    color: black;
    padding: 20px;
    border: 2px solid black;
}
</style>
</head>

<body>

<div class="overlay">

<h2>Student Reports - <?php echo $subject; ?></h2>

<!-- SEARCH -->
<input type="text" id="search" class="form-control mb-3" placeholder="Search student...">

<!-- STUDENT LIST -->
<table class="table table-bordered text-white text-center">
<tr>
<th>Name</th>
<th>Action</th>
</tr>

<?php while($row = $students->fetch_assoc()) { ?>
<tr class="student-row">
<td><?php echo $row['name']; ?></td>
<td>
<a href="report.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">
View Report
</a>
</td>
</tr>
<?php } ?>
</table>

<!-- ERROR MESSAGE -->
<?php if ($error != "") { ?>
<div class="alert alert-danger mt-3">
    <?php echo $error; ?>
</div>
<?php } ?>

<!-- REPORT -->
<?php if ($studentData) { ?>

<hr>

<div id="report" class="report-box mt-4">
<h1 class="text-center">SAPTHAGIRI NPS UNIVERSITY</h1>
<h3 class="text-center">STUDENT ATTENDANCE REPORT</h3>
<hr>

<table class="table table-bordered">
<tr><th>Student Name</th><td><?php echo $studentData['name']; ?></td></tr>
<tr><th>Subject</th><td><?php echo $studentData['subject']; ?></td></tr>
<tr><th>Total Working Days</th><td><?php echo $studentData['total']; ?></td></tr>
<tr><th>Days Present</th><td><?php echo $studentData['present']; ?></td></tr>
<tr><th>Days Absent</th><td><?php echo $studentData['absent']; ?></td></tr>
<tr><th>Attendance %</th><td><?php echo round($studentData['percentage'],2); ?>%</td></tr>
<tr><th>Academic Year</th><td>2025 - 2026</td></tr>
<tr><th>Signature</th><td>____________________</td></tr>
</table>

</div>

<br>

<button onclick="printReport()" class="btn btn-success">
Download / Print Report
</button>
<?php } ?>

</div>

<!-- SEARCH SCRIPT -->
<script>
document.getElementById("search").addEventListener("keyup", function() {
    let val = this.value.toLowerCase();
    document.querySelectorAll(".student-row").forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(val) ? "" : "none";
    });
});
</script>

<!-- PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
function printReport() {
    let reportContent = document.getElementById("report").innerHTML;
    let newWindow = window.open('', '', 'width=900,height=1000');
    newWindow.document.write(`
        <html>
        <head>
            <title>Student Report</title>
            <style>
                body{
                    font-family: Arial, sans-serif;
                    padding:20px;
                }

                table{
                    width:100%;
                    border-collapse: collapse;
                }

                th, td{
                    border:1px solid black;
                    padding:8px;
                    text-align:left;
                }

                h2,h3{
                    text-align:center;
                }

                .low{
                    background:#ffcccc;
                }

                .high{
                    background:#ccffcc;
                }

                @page{
                    size:A4;
                    margin:15mm;
                }
            </style>
        </head>
        <body>
            ${reportContent}
        </body>
        </html>
    `);
    newWindow.document.close();
    newWindow.focus();
    newWindow.print();
}
</script>

</body>
</html>