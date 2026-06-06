<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';
?>
<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $role = $_POST['role'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $password = $_POST['password'] ?? '';
    $date = $_POST['date'] ?? '';

    $_SESSION['date'] = $date;

    /* ================= ADMIN LOGIN ================= */
    if ($role == "admin") {

        $res = $conn->query("SELECT * FROM admin WHERE email='$email'");

        if ($res && $res->num_rows > 0) {

            $row = $res->fetch_assoc();

            if ($password == $row['password']) {
                header("Location: ../admin/dashboard.php");
                exit();
            } else {
                echo "Wrong Admin Password";
            }

        } else {
            echo "Admin Not Found";
        }
    }

    /* ================= TEACHER LOGIN ================= */
    else if ($role == "teacher") {

        $res = $conn->query("SELECT * FROM teachers WHERE subject='$subject'");

        if ($res && $res->num_rows > 0) {

            $row = $res->fetch_assoc();

            if ($password == $row['PASSWORD']) {

                $_SESSION['teacher'] = $row['NAME'];
                $_SESSION['subject'] = $row['SUBJECT'];

                header("Location: ../teacher/dashboard.php");
                exit();

            } else {
                echo "Wrong Password";
            }

        } else {
            echo "Subject Not Found";
        }
    }

} else {
    echo "Invalid Request";
}
?>