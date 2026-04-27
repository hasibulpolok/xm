<?php
session_start();

// সব session data মুছে ফেলা
session_destroy();

// Login page-এ ফিরে যাওয়া
header('Location: login.html');
exit;
?>