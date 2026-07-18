<?php
session_start();

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h1>🛠 Admin Dashboard</h1>

<h3>Welcome,
<?php echo $_SESSION['admin_username']; ?>
</h3>

<br>

<a href="add_category.php">
<button>Add Category</button>
</a>

<br><br>

<a href="view_categories.php">
<button>View Categories</button>
</a>

<br><br>

<a href="add_question.php">
<button>Add Questions</button>
</a>

<br><br>

<a href="view_players.php">
<button>👥 Manage Players</button>
</a>

<br><br>

<a href="reports.php">
<button>📊 View Reports</button>
</a>

<br><br>

<a href="view_questions.php">
<button>View Questions</button>
</a>

<br><br>

<a href="../logout.php">
<button>Logout</button>
</a>

</div>

</body>
</html>