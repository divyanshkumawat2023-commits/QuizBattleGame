<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT id, username, email FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Players</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

<h1>👥 Registered Players</h1>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Username</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['username']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td>

<a href="delete_player.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this player?');">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<a href="dashboard.php">
<button>⬅ Back</button>
</a>

</div>

</body>
</html>