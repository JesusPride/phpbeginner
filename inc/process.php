<?php
require "connection.php";
if (isset($_POST["register"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $encrypt_password = md5($password);

    //Check if user already exist
    $sql_check = "SELECT * FROM users WHERE email = '$email'";
    $query_check = mysqli_query($connection, $sql_check);
    if (mysqli_fetch_assoc($query_check)) {
        //Already exist
        echo "User already exist";
    } else {
        //Insert data to base
        $sql = "INSERT INTO users(name, email, password)
            VALUES('$name', '$email', '$encrypt_password')";
        $query = mysqli_query($connection, $sql) or die("cant save data" . mysqli_error($connection));
        echo "Data saved to database";
    };
}
