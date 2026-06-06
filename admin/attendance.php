<?php include '../backend/config.php'; ?>

<h2>Attendance Report</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Student</th>
    <th>Attendance %</th>
</tr>

<?php
$data = [];

$res = $conn->query("
SELECT s.name, 
SUM(a.status='Present')/COUNT(*)*100 as percentage
FROM students s
JOIN attendance a ON s.id = a.student_id
GROUP BY s.id
");

while($row = $res->fetch_assoc()) {
    $data[] = $row;
    echo "<tr>
            <td>{$row['name']}</td>
            <td>".round($row['percentage'],2)."%</td>
          </tr>";
}
?>

</table>

<br>

<!-- GRAPH 1 -->
<canvas id="barChart"></canvas>

<!-- GRAPH 2 -->
<canvas id="pieChart"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
let names = <?php echo json_encode(array_column($data,'name')); ?>;
let values = <?php echo json_encode(array_map(fn($d)=>round($d['percentage'],2), $data)); ?>;

// BAR CHART
new Chart(document.getElementById("barChart"), {
    type: 'bar',
    data: {
        labels: names,
        datasets: [{
            label: 'Attendance %',
            data: values
        }]
    }
});

// PIE CHART
new Chart(document.getElementById("pieChart"), {
    type: 'pie',
    data: {
        labels: names,
        datasets: [{
            data: values
        }]
    }
});
</script>