<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

$result = mysqli_query($conn,"SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
<title>Play Quiz</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

<h1>🎮 Start Quiz</h1>

<form action="quiz.php" method="GET">

<label><strong>Select Category</strong></label>

<select name="category" required>

<option value="">-- Select Category --</option>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<option value="<?php echo $row['id']; ?>">

<?php echo $row['category_name']; ?>

</option>

<?php } ?>

</select>

<br><br>

<label><strong>Select Difficulty</strong></label>

<select name="difficulty" required>

<option value="Easy">Easy</option>

<option value="Medium">Medium</option>

<option value="Hard">Hard</option>

</select>

<br><br>

<button type="submit">
🎯 Start Quiz
</button>

</form>

<br>

<a href="dashboard.php">
<button>⬅ Back</button>
</a>

</div>

</body>
</html>