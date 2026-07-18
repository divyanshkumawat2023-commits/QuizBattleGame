<?php
include("config/db.php");

$message = "";

if(isset($_POST['register']))
{
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(full_name, username, email, password)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $full_name, $username, $email, $password);

    if($stmt->execute())
    {
        $message = "Registration Successful!";
    }
    else
    {
        $message = "Error: Username or Email already exists!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | Quiz Battle Game</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Player Registration</h2>

<?php
if($message != "")
{
    echo "<p style='text-align:center; color:lightgreen;'>$message</p>";
}
?>

<form method="POST">

<input type="text" name="full_name" placeholder="Full Name" required>

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="register">Register</button>

</form>

<br>

<p style="text-align:center;">
Already have an account?
<a href="login.php">Login</a>
</p>

</div>

</body>
</html>