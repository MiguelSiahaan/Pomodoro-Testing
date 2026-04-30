<?php
session_start();
require_once '../db.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT SUM(time_spent) AS total_time_spent FROM timer_history WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$total_time_spent = $row['total_time_spent'] ? $row['total_time_spent'] : 0;

echo json_encode(['total_time_spent' => $total_time_spent]);
?>
