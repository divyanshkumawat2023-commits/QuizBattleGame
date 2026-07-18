<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['category']) || !isset($_GET['difficulty']))
{
    die("Category or Difficulty not selected.");
}

$category_id = intval($_GET['category']);
$difficulty = $_GET['difficulty'];

if(isset($_POST['submit']))
{
    $score = 0;

    $stmt = $conn->prepare("SELECT * FROM questions WHERE category_id=? AND difficulty=?");
    $stmt->bind_param("is",$category_id,$difficulty);
    $stmt->execute();
    $questions = $stmt->get_result();

    while($q = $questions->fetch_assoc())
    {
        $qid = $q['id'];

        if(isset($_POST['answer'][$qid]))
        {
            if($_POST['answer'][$qid] == $q['correct_option'])
            {
                $score++;
            }
        }
    }

    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO scores(user_id,score) VALUES(?,?)");
    $stmt->bind_param("ii",$user_id,$score);
    $stmt->execute();

    header("Location: result.php?score=".$score);
    exit();
}

$stmt = $conn->prepare("SELECT * FROM questions WHERE category_id=? AND difficulty=?");
$stmt->bind_param("is",$category_id,$difficulty);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>

<title>Quiz</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container">

<h1>Quiz</h1>

<p style="text-align:center;">
<strong>Difficulty:</strong> <?php echo htmlspecialchars($difficulty); ?>
</p>

<div class="timer">
⏱ Time Left:
<span id="timer">60</span> sec
</div>

<br>

<form method="POST">

<?php

$number = 1;

while($row = $result->fetch_assoc())
{
?>

<div class="quiz-card">

<h3><?php echo $number.". ".$row['question']; ?></h3>

<label class="quiz-option">
<input type="radio"
name="answer[<?php echo $row['id'];?>]"
value="<?php echo $row['option1'];?>">
<?php echo $row['option1'];?>
</label>

<br>

<label class="quiz-option">
<input type="radio"
name="answer[<?php echo $row['id'];?>]"
value="<?php echo $row['option2'];?>">
<?php echo $row['option2']; ?>
</label>

<br>

<label class="quiz-option">
<input type="radio"
name="answer[<?php echo $row['id'];?>]"
value="<?php echo $row['option3'];?>">
<?php echo $row['option3']; ?>
</label>

<br>

<label class="quiz-option">
<input type="radio"
name="answer[<?php echo $row['id'];?>]"
value="<?php echo $row['option4'];?>">
<?php echo $row['option4']; ?>
</label>

</div>

<hr>

<?php
$number++;
}
?>

<button type="submit" name="submit">
Submit Quiz
</button>

</form>

</div>

<script>
let time = 60;

const timer = setInterval(function () {

    document.getElementById("timer").innerHTML = time;

    if (time <= 0) {
        clearInterval(timer);

        alert("⏰ Time is over! Quiz Submitted.");

        document.querySelector("button[name='submit']").click();
    }

    time--;

}, 1000);
</script>

</body>
</html>