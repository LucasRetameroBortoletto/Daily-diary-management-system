<?php 

require_once __DIR__ . '/../database/config.php';

$user_login = $_SESSION['user_info'] ?? null;

if(!isset($user_login)) {
    header('Location: /login/login.php');
    exit();
}


?>