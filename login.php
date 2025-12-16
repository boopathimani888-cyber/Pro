<?php
session_start();
include "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if ($row = mysqli_fetch_assoc($result)) {
    if (password_verify($password, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        header("Location: chatbot.php");
    } else {
        echo "<script>alert('Incorrect Password');window.location='login.html';</script>";
    }
} else {
    echo "<script>alert('User not found');window.location='login.html';</script>";
}
?>
