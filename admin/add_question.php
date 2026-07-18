<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

$message="";

if(isset($_POST['save']))
{
    $category=$_POST['category'];
    $question=$_POST['question'];
    $option1=$_POST['option1'];
    $option2=$_POST['option2'];
    $option3=$_POST['option3'];
    $option4=$_POST['option4'];
    $correct=$_POST['correct'];
    $difficulty=$_POST['difficulty'];

    $stmt=$conn->prepare("INSERT INTO questions(category_id,question,option1,option2,option3,option4,correct_option,difficulty)
    VALUES(?,?,?,?,?,?,?,?)");

    $stmt->bind_param("isssssss",
        $category,
        $question,
        $option1,
        $option2,
        $option3,
        $option4,
        $correct,
        $difficulty
    );

    if($stmt->execute())
    {
        $message="Question Added Successfully!";
    }
    else
    {
        $message="Failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Question</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container" style="width:700px;">

<h2>Add Question</h2>

<?php
if($message!="")
{
    echo "<p style='color:green;text-align:center;'>$message</p>";
}
?>

<form method="POST">

<select name="category" required style="width:100%;padding:12px;margin:10px 0;">

<option value="">Select Category</option>

<?php
$categories=$conn->query("SELECT * FROM categories");

while($cat=$categories->fetch_assoc())
{
?>

<option value="<?php echo $cat['id']; ?>">

<?php echo $cat['category_name']; ?>

</option>

<?php
}
?>

</select>

<input type="text" name="question" placeholder="Question" required>

<input type="text" name="option1" placeholder="Option A" required>

<input type="text" name="option2" placeholder="Option B" required>

<input type="text" name="option3" placeholder="Option C" required>

<input type="text" name="option4" placeholder="Option D" required>

<input type="text" name="correct" placeholder="Correct Answer" required>

<select name="difficulty" required>

<option value="Easy">Easy</option>

<option value="Medium">Medium</option>

<option value="Hard">Hard</option>

</select>

<button type="submit" name="save">

Save Question

</button>

</form>

<br>

<a href="dashboard.php">

<button>

Back

</button>

</a>

</div>

</body>
</html>