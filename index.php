<?php
include "connect.php";

session_start();
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}
$sql = "SELECT * FROM users";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <title>Smart Door APP</title>
</head>
<body><center>
    <p>Welcome to our Smart Door APP Portal</p>
    <h2> Registered Users List</h2>
    <table border="1"><tr>
        <th>USER_ID </th>
        <th>First Name </th>
        <th>Last Name </th>
        <th>Email </th>
        <th>Time Created</th>
        <th>ACTION </th>
        </tr>
    <?php
    if(mysqli_num_rows($result) > 0){
        $count = 1;

        while ($row = mysqli_fetch_assoc($result)){
            echo "<tr>";
            echo"<td>".$count++."</td>"; 
            echo"<td>".$row['fname']."</td>";
            echo"<td>".$row['lname']."</td>"; 
            echo"<td>".$row['email']."</td>";
            echo"<td>".$row['Time_Created']."</td>";
            echo"<td>Delete</td>"; 
        }
    }
    else{
        echo "";
    }
    ?>
    </table>
    </center>
    <button><a href="logout.php">Logout Here</a></button>
    <button><a href="add.php">Add New User</a></button>
</body>
</html>