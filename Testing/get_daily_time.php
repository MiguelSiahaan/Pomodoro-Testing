<?php
include 'database.php';

$date = date('Y-m-d');
$sql = "SELECT SUM(time_spent) AS total_time FROM timer_history WHERE date = '$date'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo $row['total_time'] ?: 0;
} else {
    echo 0;
}

$conn->close();
?>
