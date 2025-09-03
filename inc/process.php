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
        $error = "User already exist";
    } else {
        //Insert data to base
        $sql = "INSERT INTO users(name, email, password)
            VALUES('$name', '$email', '$encrypt_password')";
        $query = mysqli_query($connection, $sql) or die("cant save data" . mysqli_error($connection));
        $success = "Registration successfull";
    }
}

if (isset($_POST["login"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $encrypt_password = md5($password);

    //Check if user already exist
    $sql_check2 = "SELECT * FROM users WHERE email = '$email'";
    $query_check2 = mysqli_query($connection, $sql_check2);

    if (mysqli_fetch_assoc($query_check2)) {
        //Check if user email and password exist
        $sql_check = "SELECT * FROM users WHERE email = '$email' AND password = '$encrypt_password'";
        $query_check = mysqli_query($connection, $sql_check);

        if (mysqli_fetch_assoc($query_check)) {
            //Login to dashboard
            $success = "Login successfull";
        } else {
            //User not found
            $error = "User password error";
        }
    } else {
        //User not found
        $error = "User email not found";
    }
}
