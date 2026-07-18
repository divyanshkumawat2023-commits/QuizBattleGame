<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn,"
SELECT questions.*, categories.category_name
FROM questions
JOIN categories ON questions.category_id = categories.id
ORDER BY questions.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Questions</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
    padding:30px;
}

h2{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th,td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

th{
    background:#007bff;
    color:white;
}

tr:nth-child(even){
    background:#f2f2f2;
}

a{
    text-decoration:none;
    color:white;
    background:#28a745;
    padding:6px 10px;
    border-radius:5px;
}

.delete{
    background:#dc3545;
}

button{
    padding:10px 20px;
    cursor:pointer;
}

</style>

</head>

<body>

<a href="dashboard.php">
<button>← Back to Dashboard</button>
</a>

<h2>All Questions</h2>

<table>

<tr>

<th>ID</th>

<th>Category</th>

<th>Difficulty</th>

<th>Question</th>

<th>Option A</th>

<th>Option B</th>

<th>Option C</th>

<th>Option D</th>

<th>Correct</th>

<th>Actions</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td><?php echo $row['difficulty']; ?></td>

<td><?php echo $row['question']; ?></td>

<td><?php echo $row['option1']; ?></td>

<td><?php echo $row['option2']; ?></td>

<td><?php echo $row['option3']; ?></td>

<td><?php echo $row['option4']; ?></td>

<td><?php echo $row['correct_option']; ?></td>

<td>

<a href="edit_question.php?id=<?php echo $row['id']; ?>">Edit</a>

<a class="delete"
href="delete_question.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this question?');">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>