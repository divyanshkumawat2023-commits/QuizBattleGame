<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$result = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Start Quiz</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Start Quiz</h2>

<form action="quiz.php" method="GET">

<label>Select Category</label>

<select name="category" required>

<option value="">-- Select Category --</option>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>
<option value="<?php echo $row['id']; ?>">
<?php echo $row['category_name']; ?>
</option>
<?php
}
?>

</select>

<br><br>

<button type="submit">Start Quiz</button>

</form>

<br>

<a href="dashboard.php">
<button>Back</button>
</a>

</div>

</body>
</html>