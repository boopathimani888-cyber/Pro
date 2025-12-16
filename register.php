<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// check email
$check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($check) > 0) {
    echo "<script>alert('Email already exists');window.location='register.html';</script>";
    exit();
}

// insert user
mysqli_query($conn, "INSERT INTO users (name,email,password)
VALUES ('$name','$email','$password')");

echo "<script>alert('Registration Successful');window.location='login.html';</script>";
?>
