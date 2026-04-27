<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $users = file('userdata.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $found = false;

    foreach ($users as $user) {

        [$savedName, $savedEmail, $savedHash] = explode(",", trim($user));

        if ($email == $savedEmail && password_verify($password, $savedHash)) {

            $found = true;

            $_SESSION['logged_in'] = true;
            $_SESSION['user_name'] = $savedName;
            $_SESSION['user_email'] = $savedEmail;

            header("Location: dashboard.php");
            exit;
        }
    }

    if (!$found) {
        echo "Invalid email or password";
    }
}
?>