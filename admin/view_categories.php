<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Categories</title>
<link rel="stylesheet" href="../assets/css/style.css">

<style>
table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

table,th,td{
border:1px solid white;
}

th,td{
padding:12px;
text-align:center;
}

th{
background:#2563eb;
}
</style>

</head>

<body>

<div class="container" style="width:700px;">

<h2>All Categories</h2>

<table>

<tr>
<th>ID</th>
<th>Category Name</th>
</tr>

<?php
while($row=$result->fetch_assoc())
{
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['category_name']; ?></td>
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