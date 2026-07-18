<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT username, email FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$stmt2 = $conn->prepare("SELECT COUNT(*) AS total_quizzes, MAX(score) AS best_score FROM scores WHERE user_id=?");
$stmt2->bind_param("i",$user_id);
$stmt2->execute();
$stats = $stmt2->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

<h1>👤 My Profile</h1>

<hr>

<p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>

<p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>

<p><strong>Total Quizzes Played:</strong> <?php echo $stats['total_quizzes']; ?></p>

<p><strong>Best Score:</strong> <?