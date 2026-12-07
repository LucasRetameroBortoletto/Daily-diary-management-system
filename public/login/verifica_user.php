<?php 

require_once __DIR__ . '/../../config/Database.php';

$user_login = $_SESSION['user_info'] ?? null;

if(!isset($user_login)) {
    header('Location: /login/login.php');
    exit();
}


?>