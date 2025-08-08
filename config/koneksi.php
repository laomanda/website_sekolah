<?php 

$host = "localhost";
$username = "root";
$password = "";
$database = "sekolah";

$con = mysqli_connect($host, $username, $password, $database);

if($con === false) {
    die("Error" . mysqli_connect_error());
}
?>