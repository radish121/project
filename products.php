<?php
require_once 'head.php';

$servername = "localhost";
$user = "root";
$password = "";
$dbname = "uthm_merchhub";
$conn = mysqli_connect($servername, $user, $password, $dbname);
if($conn->connect_error){
    die("Connection failed".$conn->connect_error);
}

session_start();

if(!empty($_SESSION["user_id"])){
    $user_id = $_SESSION['user_id'];
}
?>

