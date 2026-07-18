<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['add']))
{
    $category = trim($_POST['category']);

    $check = $conn->prepare("SELECT * FROM categories WHERE category_name=?");
    $check->bind_param("s",$category);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0)
    {
        $message = "Category already exists!";
    }
    else
    {
        $stmt = $conn->prepare("INSERT INTO categories(category_name) VALUES(?)");
        $stmt->bind_param("s",$category);

        if($stmt->execute())
        {
            $message = "Category Added Successfully!";
        }
        else
        {
            $message = "Something went wrong!";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Category</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Add Category</h2>

<?php
if($message!="")
{
    echo "<p style='text-align:center;color:lightgreen;'>$message</p>";
}
?>

<form method="POST">

<input
type="text"
name="category"
placeholder="Enter Category Name"
required>

<button
type="submit"
name="add">
Add Category
</button>

</form>

<br>

<a href="dashboard.php">
<button>Back to Dashboard</button>
</a>

</div>

</body>
</html>