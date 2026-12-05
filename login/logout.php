<?php 

require_once __DIR__ . '/../database/config.php';

if(isset($_SESSION['user_info'])) {
    $_SESSION['user_info'] = [];
    session_destroy();
    session_unset();

    echo "<script>
        alert('Logout realizado com sucesso');
        window.location.href = '/login/login.php';
    </script>";
    exit();
} else {
    echo "<script>
        alert('Você não possui uma seção ativa');
        window.location.href = '/login/login.php';
    </script>";
    exit();
}


?>