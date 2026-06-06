<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../backend/config.php';

if (!isset($_SESSION['teacher'])) {
    header("Location: ../frontend/index.html");
    exit();
}

$subject = $_SESSION['subject'];
$teacher = $_SESSION['teacher'];
$today   = date("Y-m-d");

/* SAVE ATTENDANCE */
if (isset($_POST['attendance'])) {

    /* CHECK ALL STUDENTS MARKED */
    $totalStudents = $conn->query("
        SELECT id FROM students
    ")->num_rows;

    if(count($_POST['attendance']) < $totalStudents){

        echo "<script>
            alert('Please take attendance of all students.');
            window.location='take_attendance.php';
        </script>";

        exit();
    }

    /* CHECK ALREADY MARKED TODAY */
    $check = $conn->query("
        SELECT id FROM attendance_records
        WHERE subject='$subject'
        AND attendance_date='$today'
        LIMIT 1
    ");

    if ($check && $check->num_rows > 0) {

        echo "<script>
            alert('Attendance already marked for today.');
            window.location='take_attendance.php';
        </script>";

        exit();
    }

    /* SAVE ATTENDANCE */
    foreach ($_POST['attendance'] as $student_id => $status) {

        /* INSERT DAILY RECORD */
        $conn->query("
            INSERT INTO attendance_records
            (student_id, subject, status, attendance_date, marked_by)
            VALUES
            ('$student_id','$subject','$status','$today','$teacher')
        ");

        /* UPDATE SUMMARY TABLE */
        if ($status == 'Present') {

            $conn->query("
                UPDATE student_attendance_summary
                SET
                    total_classes = total_classes + 1,
                    attended_classes = attended_classes + 1,
                    percentage = ((attended_classes + 1)/(total_classes + 1))*100
                WHERE id='$student_id'
                AND subject='$subject'
            ");

        } else {

            $conn->query("
                UPDATE student_attendance_summary
                SET
                    total_classes = total_classes + 1,
                    percentage = (attended_classes/(total_classes + 1))*100
                WHERE id='$student_id'
                AND subject='$subject'
            ");
        }
    }

    echo "<script>
        alert('Attendance Saved Successfully');
        window.location='take_attendance.php';
    </script>";

    exit();
}

/* FETCH STUDENTS */
$students = $conn->query("
    SELECT id,name,class
    FROM students
    ORDER BY name
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Take Attendance</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    padding:0;
    background:url('../frontend/images/bg.jpg') no-repeat center center fixed;
    background-size:cover;
    font-family:Arial, sans-serif;
}

.overlay{
    background:rgba(0,0,0,0.82);
    min-height:100vh;
    padding:20px;
    color:white;
}

h2{
    text-align:center;
    margin-bottom:25px;
    font-weight:bold;
}

table{
    background:white;
    border-radius:10px;
    overflow:hidden;
}

th{
    background:#0d6efd;
    color:white;
    padding:12px;
}

td{
    vertical-align:middle;
    padding:10px;
}

.status-btn{
    border:none;
    padding:10px 20px;
    border-radius:8px;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
    min-width:100px;
}

.present{
    background:#198754;
}

.absent{
    background:#dc3545;
}

.selected{
    outline:4px solid #000;
    transform:scale(1.05);
}

.status-btn:hover{
    opacity:0.9;
    transform:scale(1.05);
}

.save-btn{
    padding:12px 35px;
    font-size:18px;
    border-radius:10px;
}

.warning{
    text-align:center;
    color:yellow;
    font-size:18px;
    margin-bottom:15px;
}

</style>
</head>

<body>

<div class="overlay">

<h2>Take Attendance - <?php echo $subject; ?></h2>


<form method="POST" id="attendanceForm">

<table class="table table-bordered text-center">

<tr>
    <th>SRN</th>
    <th>Name</th>
    <th>Class</th>
    <th>Present</th>
    <th>Absent</th>
</tr>

<?php while($row = $students->fetch_assoc()) { ?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['name']; ?></td>

    <td><?php echo $row['class']; ?></td>

    <td>
        <button type="button"
            class="status-btn present"
            onclick="setAttendance('<?php echo $row['id']; ?>','Present',this)">
            Present
        </button>
    </td>

    <td>
        <button type="button"
            class="status-btn absent"
            onclick="setAttendance('<?php echo $row['id']; ?>','Absent',this)">
            Absent
        </button>
    </td>

    <input type="hidden"
        name="attendance[<?php echo $row['id']; ?>]"
        id="input_<?php echo $row['id']; ?>">

</tr>

<?php } ?>

</table>

<div class="text-center mt-4">

    <button type="submit" class="btn btn-success save-btn">
        Save Attendance
    </button>

</div>

</form>

</div>

<script>

function setAttendance(id,status,btn){

    document.getElementById("input_"+id).value = status;

    let row = btn.closest("tr");

    row.querySelectorAll(".status-btn").forEach(button=>{
        button.classList.remove("selected");
    });

    btn.classList.add("selected");
}

/* VALIDATE BEFORE SUBMIT */
document.getElementById("attendanceForm").addEventListener("submit", function(e){

    let hiddenInputs = document.querySelectorAll("input[type='hidden']");
    let allMarked = true;

    hiddenInputs.forEach(input => {

        if(input.value === ""){
            allMarked = false;
        }

    });

    if(!allMarked){

        e.preventDefault();

        alert("Please take attendance of all students.");

    }

});

</script>

</body>
</html>