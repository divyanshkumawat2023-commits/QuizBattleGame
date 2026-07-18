<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "quiz_battle_game";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>