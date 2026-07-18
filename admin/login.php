<?php
session_start();
include("../config/db.php");

$message = "";

if(isset($_POST['login']))
{
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows==1)
    {
        $admin = $result->fetch_assoc();

        if(password_verify($password,$admin['password']))
        {
            $_SESSION['admin_id']=$admin['id'];
            $_SESSION['admin_username']=$admin['username'];

            header("Location: dashboard.php");
            exit();
        }
        else
        {
            $message="Wrong Password!";
        }
    }
    else
    {
        $message="Admin Not Found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Admin Login</h2>

<?php
if($message!="")
{
    echo "<p style='color:red;text-align:center;'>$message</p>";
}
?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

</div>

</body>
</html>