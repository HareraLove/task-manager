<?php
$con = mysqli_connect("localhost","root","","sensorr");
if($con){
    //echo"<script>alert('Connection Done');</script>";

}else{
    echo"<script>alert('Connection Failed');</script>";
}
?>