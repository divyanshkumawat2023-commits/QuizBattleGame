<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

$score = isset($_GET['score']) ? $_GET['score'] : 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz Result</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

<h1>🎉 Congratulations!</h1>

<div style="text-align:center;font-size:70px;">🏆</div>

<h2>Your Final Score</h2>

<h1 style="font-size:60px;color:#28a745;">
<?php echo $score; ?>
</h1>

<hr>

<a href="play_quiz.php">
<button>🎮 Play Again</button>
</a>

<br><br>

<a href="leaderboard.php">
<button>🏆 Leaderboard</button>
</a>

<br><br>

<a href="dashboard.php">
<button>🏠 Dashboard</button>
</a>

</div>

</body>
</html>