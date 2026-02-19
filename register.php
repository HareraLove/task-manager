<?php
include "connect.php";
if(isset($_POST['submit'])){
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $encry_pass = md5($password);

    $sql = "INSERT INTO users(fname,lname,email,password) 
    VALUES ('$fname','$lname','$email','$encry_pass')";

    if(mysqli_query($con,$sql)){
    echo"<script>alert('Registration Done');
    window.location='login.php';</script>";

    }else{
        echo "Error!!";
    }
}
mysqli_close($con);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <title>Smart Door APP</title>
</head>
<body>
    <div class="container">
        <div class="form-ui">
            <h1>Registration Form</h1>
            <p class="subtitle">Welcome to Smart DooR App</p>
            <form method="POST" action="#">
                <label>First Name</label>
                <input type="text" id="fname" name="fname">
                <label>Last Name</label>
                <input type="text" id="lname" name="lname">
                <label>Email Adress</label>
                <input type="email" id="email" name="email">
                <label>Password</label>
                <input type="password" id="password" name="password">
                <button type="submit" name="submit">Register</button>         
</form>
<div class="link"><a href="login.php">Login Here</a></div>
</div>
</div>
</body>
</html>