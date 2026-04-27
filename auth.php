<?php
// auth.php — Security Guard File
session_start();

// User কি login করা আছে?
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    
    // Login করা নেই — login page-এ পাঠাও!
    header('Location: login.html');
    exit; // exit() না দিলে নিচের code চলতে পারে!
}

// এই পর্যন্ত পৌঁছালে user confirmed logged in
?>