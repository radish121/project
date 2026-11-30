<?php
session_start();
$servername = "localhost";
$user = "root";
$password = "";
$dbname = "uthm_merchhub";
$conn = mysqli_connect($servername, $user, $password, $dbname);
if($conn->connect_error){
    die("Connection failed".$conn->connect_error);
}

$_SESSION = [];
session_unset();
session_destroy();
header("location: login.php");

?>