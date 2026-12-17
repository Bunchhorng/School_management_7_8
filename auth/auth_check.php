<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /php_7_8_workspace/school_management/auth/login.php");
    exit();
}


