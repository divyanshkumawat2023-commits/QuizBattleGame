<?php
session_start();
include("../config/db.php");

if(!isset($_GET['id'])){
    die("Question ID not found.");
}

$id = $_GET['id'];

if(isset($_POST['update'])){

    $category_id = $_POST['category_id'];
    $question = $_POST['question'];
    $option1 = $_POST['option1'];
    $option2 = $_POST['option2'];
    $option3 = $_POST['option3'];
    $option4 = $_POST['option4'];
    $correct_option = $_POST['correct_option'];

    $sql = "UPDATE questions
            SET category_id=?,
                question=?,
                option1=?,
                option2=?,
                option3=?,
                option4=?,
                correct_option=?
            WHERE id=?";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issssssi",
        $category_id,
        $question,
        $option1,
        $option2,
        $option3,
        $option4,
        $correct_option,
        $id
    );

    mysqli_stmt_execute($stmt);

    header("Location:view_questions.php");
    exit();
}

$query = mysqli_query($conn,"SELECT * FROM questions WHERE id=$id");
$row = mysqli_fetch_assoc($query);

$categories = mysqli_query($conn,"SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Question</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
padding:30px;
}

form{
background:white;
padding:20px;
width:500px;
margin:auto;
}

input,select{
width:100%;
padding:10px;
margin:8px 0;
}

button{
padding:10px;
width:100%;
background:#007bff;
color:white;
border:none;
cursor:pointer;
}

</style>

</head>

<body>

<h2 align="center">Edit Question</h2>

<form method="POST">

<select name="category_id">

<?php while($cat=mysqli_fetch_assoc($categories)){ ?>

<option
value="<?php echo $cat['id'];?>"
<?php if($cat['id']==$row['category_id']) echo "selected";?>>

<?php echo $cat['category_name'];?>

</option>

<?php } ?>

</select>

<input type="text" name="question" value="<?php echo $row['question'];?>">

<input type="text" name="option1" value="<?php echo $row['option1'];?>">

<input type="text" name="option2" value="<?php echo $row['option2'];?>">

<input type="text" name="option3" value="<?php echo $row['option3'];?>">

<input type="text" name="option4" value="<?php echo $row['option4'];?>">

<input type="text" name="correct_option" value="<?php echo $row['correct_option'];?>">

<button type="submit" name="update">
Update Question
</button>

</form>

</body>
</html>