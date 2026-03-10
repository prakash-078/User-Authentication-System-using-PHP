<?php
$con=mysqli_connect('localhost','root','Prakash@123','studentdb');
if(!$con)
    {
        die("Mysql connect Error".mysqli_connect.error());
    }
if(isset($_POST['sb']))
    {
        $name=$_POST['name'];
        $rollno=$_POST['rollno'];
        $course=$_POST['course'];
        $query="INSERT INTO student(name,rollno,course) VALUES ('$name','$rollno','$course')";
        $execute=mysqli_query($con,$query);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My website</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="POST">
      <div class="container">
        <h1>Student Details</h1>
         <div class="input-group">
            <input type="text" name="name" placeholder="Full Name">
        </div>
         <div class="input-group">
            <input type="number" name="rollno" placeholder="Roll Number">
        </div>
         <div class="input-group">
            <input type="text" name="course" placeholder="Course Name">
        </div>
        
        <button type="submit" name="sb">Submit</button>
      </div>
    </form>
</body>
</html>