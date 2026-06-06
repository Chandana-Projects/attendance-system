<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../backend/config.php'; 
?>

<!DOCTYPE html>
<html>
<head>
    <title>ADMIN DASHBOARD</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        margin: 0;
        padding: 0;
        background: url('../frontend/images/bg.jpg') no-repeat center center fixed;
        background-size: cover;
    }

    .overlay {
        background: rgba(0,0,0,0.7);
        min-height: 100vh;
        padding: 10px;
    }

    .dashboard-title {
        text-align: center;
        color: white;
        font-size: 28px;
        font-weight: bold;
        margin: 5px 0 10px 0;
    }

    .card {
        border-radius: 12px;
        padding: 10px;
        transition: 0.3s;
    }

    .card:hover {
        transform: scale(1.05);
    }

    a {
        text-decoration: none;
    }
    </style>
</head>

<body>

<div class="overlay">

    <!-- HEADING -->
    <div class="dashboard-title">
        ADMIN DASHBOARD
    </div>

    <div class="container mt-3">
        <div class="row g-4">

            <!-- STUDENTS -->
            <div class="col-md-4">
                <a href="students.php">
                    <div class="card bg-primary text-white text-center">
                        <h5>Students</h5>
                        <h3><?php echo $conn->query("SELECT * FROM students")->num_rows; ?></h3>
                    </div>
                </a>
            </div>

            <!-- TEACHERS -->
            <div class="col-md-4">
                <a href="teachers.php">
                    <div class="card bg-success text-white text-center">
                        <h5>Teachers</h5>
                        <h3><?php echo $conn->query("SELECT * FROM teachers")->num_rows; ?></h3>
                    </div>
                </a>
            </div>

            <!-- SUBJECTS -->
            <div class="col-md-4">
                <a href="subjects.php">
                    <div class="card bg-info text-white text-center">
                        <h5>Subjects</h5>
                        <h3>12</h3>
                    </div>
                </a>
            </div>

           <!-- STUDENT REPORT -->
<div class="col-md-4">
    <a href="student_report.php">
        <div class="card bg-warning text-dark text-center">
            <h5>Student Reports</h5>
            <h3><?php echo $conn->query("SELECT * FROM students")->num_rows; ?></h3>
        </div>
    </a>
</div>

            <!-- LOW ATTENDANCE -->
            <div class="col-md-4">
                <a href="low.php">
                    <div class="card bg-danger text-white text-center">
                        <h5>Low Attendance</h5>
                        <h3>
                        <?php
                        $low = $conn->query("
                            SELECT id 
                            FROM student_attendance_summary
                            WHERE percentage < 50
                        ");
                        echo $low ? $low->num_rows : 0;
                        ?>
                        </h3>
                    </div>
                </a>
            </div>

            <!-- HIGH ATTENDANCE -->
            <div class="col-md-4">
                <a href="high.php">
                    <div class="card bg-success text-white text-center">
                        <h5>High Attendance</h5>
                        <h3>
                        <?php
                        $high = $conn->query("
                            SELECT id 
                            FROM student_attendance_summary
                            WHERE percentage >= 75
                        ");
                        echo $high ? $high->num_rows : 0;
                        ?>
                        </h3>
                    </div>
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>