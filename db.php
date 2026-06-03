<?php
$server = 'localhost'; 
$database = 'roybe'; 
$username = 'root'; 
$password = ''; 

$conn = mysqli_connect($server, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>