<?php
include 'database.php';

if (isset($_POST['time_spent'])) {
    $time_spent = intval($_POST['time_spent']);
    $date = date('Y-m-d');
    
    $sql = "INSERT INTO timer_history (time_spent, date) VALUES ($time_spent, '$date')";
    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully";
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $conn->close();
} else {
    echo "No time_spent parameter provided.";
}
?>
