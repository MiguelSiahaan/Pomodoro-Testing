<?php
include 'database.php';

$sql = "SELECT SUM(time_spent) as total_time FROM timer_history";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$total_time = $row['total_time'];

echo $total_time;

$conn->close();
?>
