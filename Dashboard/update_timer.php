<?php
session_start();
require_once '../db.php';

if (isset($_POST['time_spent'])) {
    $user_id = $_SESSION['user_id'];
    $time_spent = intval($_POST['time_spent']);
    $date = date('Y-m-d');

    // Masukkan data ke tabel timer_history
    $stmt = $conn->prepare("INSERT INTO timer_history (user_id, time_spent, date) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $time_spent, $date);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo 'Timer data inserted successfully!';
    } else {
        echo 'Error inserting timer data: ' . $conn->error;
    }
    $stmt->close();
}
?>