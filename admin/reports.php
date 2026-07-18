<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

$totalPlayers = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$totalCategories = $conn->query("SELECT COUNT(*) AS total FROM categories")->fetch_assoc()['total'];
$totalQuestions = $conn->query("SELECT COUNT(*) AS total FROM questions")->fetch_assoc()['total'];
$totalQuizzes = $conn->query("SELECT COUNT(*) AS total FROM scores")->fetch_assoc()['total'];

$highestScore = $conn->query("SELECT MAX(score) AS highest FROM scores")->fetch_assoc()['highest'];

if($highestScore == NULL)
{
    $highestScore = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reports</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

<h1>📊 Reports Dashboard</h1>

<hr>

<p><strong>Total Players:</strong> <?php echo $totalPlayers; ?></p>

<p><strong>Total Categories:</strong> <?php echo $totalCategories; ?></p>

<p><strong>Total Questions:</strong> <?php echo $totalQuestions; ?></p>

<p><strong>Total Quizzes Played:</strong> <?php echo $totalQuizzes; ?></p>

<p><strong>Highest Score:</strong> <?php echo $highestScore; ?></p>

<br>

<a href="dashboard.php">
<button>⬅ Back to Dashboard</button>
</a>

</div>

</body>
</html>