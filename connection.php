<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('error_log', 'error.log');

$host = "localhost";
$user ="root";
$pass = "";
$db = "jorelpalengke_db";

$conn = mysqli_connect($host, $user, $pass, $db);
if(!$conn){
    die("Connection Failed:" . mysqli_connect_error());
} 
else {
    echo "Database Connected Successfully!";
}
?>


