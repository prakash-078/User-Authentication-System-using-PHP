<?php
session_start();

$error='';
$success='';

if(isset($_POST['login']))
{   
    $email=trim($_POST['email']);
    $password=$_POST['password'];

    if(empty($email) || empty($password))
    {
        $error="All fields are Required";
    }
    else
    {
        $con=mysqli_connect('localhost','root','Prakash@123','miniproject');

        $query="SELECT * from users WHERE email='$email'";
        $result=mysqli_query($con,$query);

        if(mysqli_num_rows($result)==1)
        {
            $user=mysqli_fetch_assoc($result);

            if(password_verify($password,$user['password']))
            {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                header("Location: dashboard.php");
                exit();
            }
            else
            {
                $error="Invalid Password";
            }
        }
        else
        {
            $error="User does not exist";
        }
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Login Page</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container">
         <h2>Login</h2>
         <?php if(!empty($error)) { ?>
    <div class="error">
        <?php echo $error; ?>
    </div>
<?php } ?>

<?php if(!empty($success)) { ?>
    <div class="success">
        <?php echo $success; ?>
    </div>
<?php } ?>
        <form method="POST"> 
        <div class="input-group">
            <input type="email" name="email" placeholder="Email">
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Password">
        </div>
        <button type="submit" name="login">Login</button>
        <div class="login-link">
        Don't have an account? <a href="register.php">Register</a>
    </div>
        </form> 
        </div>
    </body>
</html>