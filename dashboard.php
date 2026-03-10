<?php
session_start();

/* Protect page: if user not logged in */
if(!isset($_SESSION['user_id']))
{
    header("Location: index.php");
    exit();
}

/* Database connection */
$con = mysqli_connect('localhost','root','Prakash@123','miniproject');

if(!$con)
{
    die("Connection failed: " . mysqli_connect_error());
}

/* Get logged in user id */
$user_id = $_SESSION['user_id'];

/* Fetch user data */
$query = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($con,$query);

$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Welcome <?php echo $user['name']; ?> 👋</h2>

    <h3>Your Profile Information</h3>

    <p><strong>Name:</strong> <?php echo $user['name']; ?></p>

    <p><strong>Email:</strong> <?php echo $user['email']; ?></p>

    <p><strong>Age:</strong> <?php echo $user['age']; ?></p>

    <p>
        <strong>City:</strong>
        <?php echo $user['adress']; ?>
    </p>

    <br>

    <a href="logout.php">
        <button type="button">Logout</button>
    </a>
    <div class="login-link">
        if you want to delete account  <a href="deleteaccount.php">clickhere</a>
    </div>

</div>

</body>
</html>