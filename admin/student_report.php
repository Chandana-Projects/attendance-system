<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../backend/config.php';

/*
=====================================================
ADMIN STUDENT REPORT SYSTEM
SAVE THIS FILE AS:

admin/student_report.php

Dashboard card:
<a href="student_report.php">Student Reports</a>

=====================================================
*/

$showReport = false;
$student = null;
$attendance = null;

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $student = $conn->query("
        SELECT id, name, class
        FROM students
        WHERE id='$id'
    ")->fetch_assoc();

    $attendance = $conn->query("
        SELECT subject, total_classes, attended_classes, percentage
        FROM student_attendance_summary
        WHERE id='$id'
        ORDER BY subject
    ");

    if ($student) {
        $showReport = true;
    }
}

// ALL STUDENTS LIST
$list = $conn->query("
    SELECT id, name, class
    FROM students
    ORDER BY name
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Student Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    padding:0;
    background:url('../frontend/images/bg.jpg') no-repeat center center fixed;
    background-size:cover;
}

.overlay{
    background:rgba(0,0,0,0.82);
    min-height:100vh;
    padding:20px;
    color:white;
}

h2{
    text-align:center;
    font-weight:bold;
    margin-bottom:20px;
}

.search-box{
    max-width:400px;
    margin:auto;
    margin-bottom:20px;
}

.table-box{
    background:white;
    border-radius:12px;
    overflow:hidden;
}

.report-sheet{
    width:210mm;
    min-height:297mm;
    background:white;
    color:black;
    margin:30px auto;
    padding:25px;
    border:2px solid #222;
    border-radius:10px;
}

.report-title{
    text-align:center;
    font-size:26px;
    font-weight:bold;
}

.sub-title{
    text-align:center;
    margin-bottom:15px;
}

.low{
    background:#ffdddd !important;
    color:#a10000;
    font-weight:bold;
}

.high{
    background:#ddffdd !important;
}

.signature{
    margin-top:50px;
    text-align:right;
    font-weight:bold;
}

.download-btn{
    text-align:center;
    margin-top:20px;
}

@media print{
    .hide-print{
        display:none;
    }
}
</style>
</head>

<body>

<div class="overlay">

<h2>ADMIN STUDENT REPORTS</h2>

<!-- SEARCH -->
<div class="search-box">
<input type="text" id="search" class="form-control" placeholder="Search by SRN / Name / Class">
</div>

<!-- STUDENTS TABLE -->
<div class="table-box">
<table class="table table-bordered text-center mb-0" id="studentTable">
<tr class="table-dark">
    <th>SRN</th>
    <th>Name</th>
    <th>Class</th>
    <th>Action</th>
</tr>

<?php while($row = $list->fetch_assoc()) { ?>
<tr class="student-row">
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['class']; ?></td>
    <td>
        <a href="student_report.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">
            View Report
        </a>
    </td>
</tr>
<?php } ?>

</table>
</div>

<?php if($showReport){ ?>

<!-- REPORT -->
<div id="reportArea" class="report-sheet">
<div class="report-title">SAPTHAGIRI NPS UNIVERSITY</div>   
<div class="report-title">STUDENT ATTENDANCE REPORT</div>
<div class="sub-title">Academic Year / Period : June 2025 to March 2026</div>

<table class="table table-bordered">
<tr>
    <th width="35%">Student Name</th>
    <td><?php echo $student['name']; ?></td>
</tr>

<tr>
    <th>Roll No / Reg No</th>
    <td><?php echo $student['id']; ?></td>
</tr>

<tr>
    <th>Class / Course</th>
    <td><?php echo $student['class']; ?></td>
</tr>

<tr>
    <th>Academic Year</th>
    <td>2025 - 2026</td>
</tr>
</table>

<h5 class="mt-4 mb-2">Subject Wise Attendance</h5>

<table class="table table-bordered text-center">
<tr>
    <th>Subject</th>
    <th>Total Classes</th>
    <th>Days Present</th>
    <th>Days Absent</th>
    <th>Attendance %</th>
</tr>

<?php
while($a = $attendance->fetch_assoc()) {

    $absent = $a['total_classes'] - $a['attended_classes'];
    $rowClass = ($a['percentage'] < 75) ? "low" : "high";
?>
<tr class="<?php echo $rowClass; ?>">
    <td><?php echo $a['subject']; ?></td>
    <td><?php echo $a['total_classes']; ?></td>
    <td><?php echo $a['attended_classes']; ?></td>
    <td><?php echo $absent; ?></td>
    <td><?php echo round($a['percentage'],2); ?>%</td>
</tr>
<?php } ?>

</table>

<table class="table table-bordered">
<tr>
    <th width="35%">Leave Details</th>
    <td>Medical leave / Authorized leave if any</td>
</tr>

<tr>
    <th>Rule</th>
    <td>Most boards need 75% attendance to appear for exams</td>
</tr>
</table>

<div class="signature">
Class Teacher / Principal Signature
<br><br>
_____________________
</div>

</div>

<div class="download-btn hide-print">
<button onclick="printReport()" class="btn btn-success">
Download / Print Report
</button>
</div>

<?php } ?>

</div>

<!-- SEARCH -->
<script>
document.getElementById("search").addEventListener("keyup", function() {

    let value = this.value.toLowerCase();

    document.querySelectorAll(".student-row").forEach(row => {

        row.style.display =
        row.textContent.toLowerCase().includes(value)
        ? ""
        : "none";

    });

});
</script>

<!-- PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
function printReport() {

    let reportContent = document.getElementById("reportArea").innerHTML;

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
                    width:50%;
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