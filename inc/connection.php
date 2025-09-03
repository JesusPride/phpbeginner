<?php
$host = "127.0.0.1";
$database = "phpbeginner";
$username = "root";
$password = "";
//Connecting to MySQL database
$connection = mysqli_connect(
    $host,
    $username,
    $password,
    $database
) or die("Database can not connect");

// if ($connection) {
//     echo "Database connected successfuly";
// }
