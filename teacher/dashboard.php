<?php 
session_start();

if (!isset($_SESSION['teacher'])) {
    echo "Session not set";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>TEACHER DASHBOARD</title>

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
        padding: 20px;
    }

    .dashboard-title {
        text-align: center;
        color: white;
        font-size: 30px;
        font-weight: bold;
        margin-bottom: 30px;
    }

    .card {
        border-radius: 12px;
        padding: 30px;
        transition: 0.3s;
        cursor: pointer;
    }

    .card:hover {
        transform: scale(1.08);
    }

    a {
        text-decoration: none;
    }
    </style>
</head>

<body>

<div class="overlay">

    <div class="dashboard-title">
        TEACHER DASHBOARD <br>
        <small>Welcome <?php echo $_SESSION['teacher']; ?> (<?php echo $_SESSION['subject']; ?>)</small>
    </div>

    <div class="container">
        <div class="row g-4 justify-content-center">

            <!-- TAKE ATTENDANCE -->
            <div class="col-md-3">
                <a href="take_attendance.php">
                    <div class="card bg-primary text-white text-center">
                        <h5>Take Attendance</h5>
                    </div>
                </a>
            </div>

            <!-- REPORT -->
            <div class="col-md-3">
                <a href="report.php">
                    <div class="card bg-warning text-dark text-center">
                        <h5>Generate Report</h5>
                    </div>
                </a>
            </div>

            <!-- LOW ATTENDANCE -->
            <div class="col-md-3">
                <a href="low_attendance.php">
                    <div class="card bg-danger text-white text-center">
                        <h5>Low Attendance</h5>
                    </div>
                </a>
            </div>

            <!-- HIGH ATTENDANCE -->
            <div class="col-md-3">
                <a href="high_attendance.php">
                    <div class="card bg-success text-white text-center">
                        <h5>High Attendance</h5>
                    </div>
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>