<?php
session_start();
require_once '../db.php';

$user_id = $_SESSION['user_id'];
$date = date('Y-m-d');

$stmt = $conn->prepare("SELECT SUM(time_spent) AS total_time_spent FROM timer_history WHERE user_id = ? AND date = ?");
$stmt->bind_param("is", $user_id, $date);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$total_time_spent = $row['total_time_spent'] ? $row['total_time_spent'] : 0;

echo json_encode(['total_time_spent' => $total_time_spent]);
?>
