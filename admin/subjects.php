<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../backend/config.php'; 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Subjects</title>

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

    h2 {
        color: white;
        text-align: center;
        margin-bottom: 15px;
    }

    #search {
        display: block;
        margin: 0 auto 15px auto;
        padding: 8px;
        width: 300px;
        border-radius: 5px;
        border: none;
    }

    table {
        width: 80%;
        margin: auto;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    th, td {
        padding: 10px;
        text-align: center;
        border: 1px solid #ddd;
    }

    th {
        background: #17a2b8;
        color: white;
    }

    tr:hover {
        background: #f1f1f1;
    }
    </style>
</head>

<body>

<div class="overlay">

    <h2>Subjects List</h2>

    <input type="text" id="search" placeholder="Search subject..." onkeyup="filterTable()">

    <table id="subjectTable">
        <tr>
            <th>SUBJECT NAME</th>
            <th>CREDITS</th>
        </tr>

        <?php
        $res = $conn->query("SELECT * FROM subjects");

        while($row = $res->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['SUBJECT NAME']}</td>
                    <td>{$row['CREDITS']}</td>
                  </tr>";
        }
        ?>

    </table>

</div>

<script>
function filterTable() {
    let input = document.getElementById("search").value.toLowerCase();
    let rows = document.querySelectorAll("#subjectTable tr");

    rows.forEach((row, index) => {
        if (index === 0) return;
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(input) ? "" : "none";
    });
}
</script>

</body>
</html>