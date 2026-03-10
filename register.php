<?php
$con = mysqli_connect('localhost','root','Prakash@123','miniproject');

if(!$con)
{
    die("Connection failed: " . mysqli_connect_error());
}

$error = "";
$success = "";

if(isset($_POST['sb']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirmpassword'];
    $age = $_POST['age'];
    $address = trim($_POST['address']);

    // Validation
    if(empty($name) || empty($email) || empty($password) || empty($confirm_password) || empty($age) || empty($address))
    {
        $error = "All fields are required!";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $error = "Invalid email format!";
    }
    elseif($password !== $confirm_password)
    {
        $error = "Passwords do not match!";
    }
    else
    {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users(name,email,password,age,adress) 
                  VALUES('$name','$email','$hashed_password','$age','$address')";

        $execute = mysqli_query($con,$query);

        if($execute)
        {
            $success = "Registration successful!";
        }
        else
        {
            $error = "Something went wrong!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Authentication - Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Sign Up</h2>

    <?php if(!empty($error)) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <?php if(!empty($success)) { ?>
        <div class="success"><?php echo $success; ?></div>
    <?php } ?>

    <form method="POST">

        <div class="input-group">
            <input type="text" name="name" placeholder="Full Name">
        </div>

        <div class="input-group">
            <input type="email" name="email" placeholder="Email">
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Password">
        </div>

        <div class="input-group">
            <input type="password" name="confirmpassword" placeholder="Re-enter Password">
        </div>

        <div class="input-group">
            <input type="number" name="age" placeholder="Age">
        </div>

        <div class="input-group">
            <textarea name="address" placeholder="city"></textarea>
        </div>

        <button type="submit" name="sb">Register</button>

    </form>

    <div class="login-link">
        Already have an account? <a href="index.php">Login</a>
    </div>

</div>

</body>
</html>