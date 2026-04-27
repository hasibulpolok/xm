<?php

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        die ('Please enter correct email');
    }
$hashedPassword =password_hash($password,PASSWORD_DEFAULT);

    $userData = $name . "," . $email . "," . $hashedPassword . "\n";
    file_put_contents ('userdata.txt',$userData,FILE_APPEND);

    echo "successfull login <a href= 'login.html'>Login</a>";
}

?>
