<?php
session_start();
include("../config/db.php");

$query = mysqli_query($conn,"
SELECT users.username, MAX(scores.score) AS best_score
FROM scores
JOIN users ON scores.user_id = users.id
GROUP BY users.id
ORDER BY best_score DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Leaderboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

<h2>🏆 Leaderboard</h2>

<table border="1" width="100%" cellpadding="10">

<tr>
<th>Rank</th>
<th>Player</th>
<th>Best Score</th>
</tr>

<?php
$rank=1;

while($row=mysqli_fetch_assoc($query))
{
?>

<tr>

<td><?php echo $rank++; ?></td>

<td><?php echo $row['username']; ?></td>

<td><?php echo $row['best_score']; ?></td>

</tr>

<?php
}
?>

</table>

<br>

<a href="dashboard.php">
<button>Back</button>
</a>

</div>

</body>
</html>