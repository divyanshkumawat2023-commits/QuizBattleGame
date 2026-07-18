<?php
session_start();
include("config/db.php");

$message = "";

if(isset($_POST['login']))
{
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Check Admin First
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows==1)
    {
        $admin = $result->fetch_assoc();

        if(password_verify($password,$admin['password']))
        {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: admin/dashboard.php");
            exit();
        }
    }

    // Check Player
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows==1)
    {
        $user = $result->fetch_assoc();

        if(password_verify($password,$user['password']))
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: player/dashboard.php");
            exit();
        }
    }

    $message = "Invalid Username or Password!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz Battle Game Login</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

<h1>🎯 Quiz Battle Game</h1>
<p>Admin & Player Login Portal</p>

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

<br>

<p style="text-align:center;">
Don't have an account?
<a href="register.php">Register</a>
</p>

</div>

</body>
</html>