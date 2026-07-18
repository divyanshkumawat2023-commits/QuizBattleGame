<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Player Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h1>🎮 Player Dashboard</h1>

<h2>Welcome, <?php echo $_SESSION['username']; ?></h2>

<p>Select an option below.</p>

<br>

<a href="start_quiz.php">
    <button>🎯 Start Quiz</button>
</a>

<br><br>

<a href="leaderboard.php">
    <button>🏆 Leaderboard</button>
</a>

<br><br>

<a href="profile.php">
    <button>👤 Profile</button>
</a>

<br><br>

<a href="../logout.php">
    <button>🚪 Logout</button>
</a>

</div>

</body>
</html>