<?php
session_start();

$con = mysqli_connect('localhost','root','Prakash@123','miniproject');

if(!$con)
{
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_SESSION['user_id']))
{
    $user_id = $_SESSION['user_id'];

    $query = "DELETE FROM users WHERE id='$user_id'";
    mysqli_query($con,$query);

    session_destroy();

    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DeleteAccount</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Account Delete successful</h2>
        <a href="index.php">
        <button type="button">Login</button>
    </a>
        <div class="login-link">
        Don't have an account? <a href="register.php">Register</a>
        </div>
        
</body>
</html>